<?php
require_once __DIR__ . '/../repositories/OrderRepository.php';

class OrdersController {
  public static function myOrders(PDO $pdo): void {
    $u = Auth::requireUser($pdo);
    $repo = new OrderRepository($pdo);
    $orders = $repo->listForUser((int)$u['user_id']);
    Response::json(['items' => $orders]);
  }
}
