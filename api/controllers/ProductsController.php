<?php
require_once __DIR__ . '/../repositories/ProductRepository.php';

class ProductsController {
  public static function list(PDO $pdo): void {
    $repo = new ProductRepository($pdo);

    $filters = [
      'type' => $_GET['type'] ?? '',
      'color' => $_GET['color'] ?? '',
      'min_price' => $_GET['min_price'] ?? '',
      'max_price' => $_GET['max_price'] ?? '',
      'size_id' => $_GET['size_id'] ?? '',
    ];

    // normalize min/max (prevent negatives)
    foreach (['min_price','max_price'] as $k) {
      if ($filters[$k] !== '' && is_numeric($filters[$k])) {
        $filters[$k] = max(0, (float)$filters[$k]);
      }
    }

    $data = $repo->list($filters);
    Response::json([
      'public_base_url' => public_base_url(),
      'items' => $data
    ]);
  }

  public static function featured(PDO $pdo): void {
    $repo = new ProductRepository($pdo);
    $limit = isset($_GET['limit']) ? max(1, min(10, (int)$_GET['limit'])) : 3;
    Response::json([
      'public_base_url' => public_base_url(),
      'items' => $repo->featured($limit)
    ]);
  }

  public static function show(PDO $pdo, int $id): void {
    $repo = new ProductRepository($pdo);
    $data = $repo->find($id);
    if (!$data) Response::error('Product not found', 404);

    // add base url for images (frontend convenience)
    $data['public_base_url'] = public_base_url();
    Response::json($data);
  }
}
