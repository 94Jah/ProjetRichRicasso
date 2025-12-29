<?php
require_once __DIR__ . '/utils/Response.php';
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/controllers/ProductsController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CheckoutController.php';
require_once __DIR__ . '/controllers/OrdersController.php';

$pdo = Database::getConnection();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';

$apiPos = strpos($path, '/api');
if ($apiPos !== false) $path = substr($path, $apiPos + 4);
if ($path === '') $path = '/';

try {
  // Health
  if ($path === '/' && $method === 'GET') Response::json(['ok' => true]);

  // Products
  if ($path === '/products' && $method === 'GET') ProductsController::list($pdo);
  if ($path === '/products/featured' && $method === 'GET') ProductsController::featured($pdo);
  if (preg_match('#^/products/(\d+)$#', $path, $m) && $method === 'GET') ProductsController::show($pdo, (int)$m[1]);

  // Auth
  if ($path === '/auth/register' && $method === 'POST') AuthController::register($pdo);
  if ($path === '/auth/login' && $method === 'POST') AuthController::login($pdo);
  if ($path === '/auth/me' && $method === 'GET') AuthController::me($pdo);

  // Stripe
  if ($path === '/stripe/config' && $method === 'GET') CheckoutController::config($pdo);
  if ($path === '/checkout/session' && $method === 'POST') CheckoutController::createSession($pdo);
  if ($path === '/checkout/confirm' && $method === 'GET') CheckoutController::confirm($pdo);

  // Orders
  if ($path === '/orders/me' && $method === 'GET') OrdersController::myOrders($pdo);

  Response::error('Not found', 404, ['path' => $path, 'method' => $method]);
} catch (Throwable $e) {
  Response::error('Server error: ' . $e->getMessage(), 500);
}
