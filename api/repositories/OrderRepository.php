<?php
class OrderRepository {
  public function __construct(private PDO $pdo) {}

  public function createPending(?int $userId, array $items, string $stripeSessionId, string $currency = 'cad'): int {
    $total = 0.0;
    foreach ($items as $it) $total += (float)$it['line_total'];

    $stmt = $this->pdo->prepare('INSERT INTO orders (user_id, total_amount, currency, status, stripe_session_id) VALUES (?, ?, ?, "pending", ?)');
    $stmt->execute([$userId, $total, $currency, $stripeSessionId]);
    $orderId = (int)$this->pdo->lastInsertId();

    $itemStmt = $this->pdo->prepare('
      INSERT INTO order_items (order_id, product_id, size_id, quantity, unit_price, line_total)
      VALUES (?, ?, ?, ?, ?, ?)
    ');
    foreach ($items as $it) {
      $itemStmt->execute([
        $orderId,
        (int)$it['product_id'],
        (int)$it['size_id'],
        (int)$it['quantity'],
        (float)$it['unit_price'],
        (float)$it['line_total'],
      ]);
    }
    return $orderId;
  }

  public function markPaidBySession(string $stripeSessionId): void {
    $stmt = $this->pdo->prepare('UPDATE orders SET status="paid" WHERE stripe_session_id = ?');
    $stmt->execute([$stripeSessionId]);
  }

  public function listForUser(int $userId): array {
    $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
  }
}
