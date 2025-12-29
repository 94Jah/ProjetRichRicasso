<?php
require_once __DIR__ . '/../repositories/ProductRepository.php';
require_once __DIR__ . '/../repositories/OrderRepository.php';

class CheckoutController {
  public static function config(PDO $pdo): void {
    Response::json([
      'stripe_public_key' => STRIPE_PUBLIC_KEY,
    ]);
  }

  public static function createSession(PDO $pdo): void {
    $body = json_decode(file_get_contents('php://input'), true) ?: [];
    $itemsReq = $body['items'] ?? [];
    if (!is_array($itemsReq) || count($itemsReq) === 0) Response::error('Cart is empty', 422);

    // optional auth (guest allowed)
    $userId = null;
    $u = Auth::userOrNull($pdo);
    if ($u) $userId = (int)$u['user_id'];

    // Build line items from DB (trust server prices)
    $prodRepo = new ProductRepository($pdo);
    $lineItems = [];
    $orderItems = [];

    foreach ($itemsReq as $it) {
      $pid = (int)($it['product_id'] ?? 0);
      $sizeId = (int)($it['size_id'] ?? 0);
      $qty = max(1, (int)($it['quantity'] ?? 1));

      $data = $prodRepo->find($pid);
      if (!$data) Response::error('Invalid product in cart', 422, ['product_id' => $pid]);

      // validate inventory for selected size
      $sizeRow = null;
      foreach (($data['sizes'] ?? []) as $s) {
        if ((int)$s['id'] === $sizeId) { $sizeRow = $s; break; }
      }
      if (!$sizeRow) Response::error('Invalid size for product', 422, ['product_id' => $pid, 'size_id' => $sizeId]);
      if ((int)$sizeRow['quantity'] < $qty) {
        Response::error('Not enough stock for selected size', 409, [
          'product_id' => $pid,
          'size_id' => $sizeId,
          'available' => (int)$sizeRow['quantity'],
        ]);
      }

      $p = $data['product'];
      $unit = (float)$p['price'];
      $lineTotal = $unit * $qty;

      $orderItems[] = [
        'product_id' => $pid,
        'size_id' => $sizeId,
        'quantity' => $qty,
        'unit_price' => $unit,
        'line_total' => $lineTotal
      ];

      $lineItems[] = [
        'price_data' => [
          'currency' => 'cad',
          'product_data' => ['name' => $p['name']],
          'unit_amount' => (int)round($unit * 100),
        ],
        'quantity' => $qty,
      ];
    }

    if (!class_exists('Stripe\\StripeClient')) {
      Response::error('Stripe SDK not installed. Run "composer install" in the project root.', 500);
    }

    $stripe = new Stripe\StripeClient(STRIPE_SECRET_KEY);

    $base = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
      . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . api_base_path();

    $success = $base . '/public/app/#/success?session_id={CHECKOUT_SESSION_ID}';
    $cancel  = $base . '/public/app/#/cart?canceled=1';

    $front = 'http://localhost:5173';




    $session = $stripe->checkout->sessions->create([
      'mode' => 'payment',
      'line_items' => $lineItems,
      'success_url' => $front . '/#/success?session_id={CHECKOUT_SESSION_ID}',
      'cancel_url' => $front .  '/#/cart',
    ]);

    $orderRepo = new OrderRepository($pdo);
    $orderId = $orderRepo->createPending($userId, $orderItems, $session->id, 'cad');

    Response::json(['checkout_url' => $session->url, 'order_id' => $orderId]);
  }

  public static function confirm(PDO $pdo): void {
    $sessionId = $_GET['session_id'] ?? '';
    if (!$sessionId) Response::error('Missing session_id', 422);

    if (!class_exists('Stripe\\StripeClient')) {
      Response::error('Stripe SDK not installed. Run "composer install" in the project root.', 500);
    }

    $stripe = new Stripe\StripeClient(STRIPE_SECRET_KEY);
    $session = $stripe->checkout->sessions->retrieve($sessionId, []);
    if (($session->payment_status ?? '') !== 'paid') {
      Response::error('Payment not completed', 409, ['payment_status' => $session->payment_status ?? null]);
    }

    $orderRepo = new OrderRepository($pdo);
    $orderRepo->markPaidBySession($sessionId);

    Response::json(['status' => 'paid']);
  }
}
