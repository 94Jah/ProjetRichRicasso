<?php
class ProductRepository {
  public function __construct(private PDO $pdo) {}

  public function list(array $filters = []): array {
    $sql = 'SELECT p.* FROM products p WHERE 1=1';
    $params = [];

    if (!empty($filters['type'])) { $sql .= ' AND p.type = ?'; $params[] = $filters['type']; }
    if (!empty($filters['color'])) { $sql .= ' AND p.color_hex = ?'; $params[] = $filters['color']; }
    if ($filters['min_price'] !== '' && $filters['min_price'] !== null) { $sql .= ' AND p.price >= ?'; $params[] = $filters['min_price']; }
    if ($filters['max_price'] !== '' && $filters['max_price'] !== null) { $sql .= ' AND p.price <= ?'; $params[] = $filters['max_price']; }

    if (!empty($filters['size_id'])) {
      $sql .= ' AND EXISTS (
        SELECT 1 FROM product_size_inventory psi
        WHERE psi.product_id = p.id AND psi.size_id = ? AND psi.quantity > 0
      )';
      $params[] = $filters['size_id'];
    }

    $sql .= ' ORDER BY p.created_at DESC';
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // attach primary image + min stock info
    $out = [];
    foreach ($rows as $r) {
      $img = $this->primaryImage((int)$r['id']);
      $r['primary_image'] = $img;
      $r['public_image_url'] = $img ? public_base_url() . $img : null;
      $out[] = $r;
    }
    return $out;
  }

  public function find(int $id): ?array {
    $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if (!$p) return null;

    $imagesStmt = $this->pdo->prepare('SELECT url FROM product_images WHERE product_id = ? ORDER BY id');
    $imagesStmt->execute([$id]);
    $images = array_column($imagesStmt->fetchAll(), 'url');
    $imagesFull = array_map(fn($u) => public_base_url() . $u, $images);

    $sizesStmt = $this->pdo->prepare('
      SELECT s.id, s.label, psi.quantity
      FROM product_size_inventory psi
      JOIN sizes s ON s.id = psi.size_id
      WHERE psi.product_id = ?
      ORDER BY s.sort_order ASC, s.label ASC
    ');
    $sizesStmt->execute([$id]);
    $sizes = $sizesStmt->fetchAll();

    return [
      'product' => $p,
      'images' => $images,
      'images_full' => $imagesFull,
      'sizes' => $sizes,
    ];
  }

  public function featured(int $limit = 3): array {
    // newest products with images
    $stmt = $this->pdo->prepare('SELECT * FROM products ORDER BY created_at DESC LIMIT ' . (int)$limit);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    foreach ($rows as &$r) {
      $img = $this->primaryImage((int)$r['id']);
      $r['primary_image'] = $img;
      $r['public_image_url'] = $img ? public_base_url() . $img : null;
    }
    return $rows;
  }

  private function primaryImage(int $productId): ?string {
    $stmt = $this->pdo->prepare('SELECT url FROM product_images WHERE product_id = ? ORDER BY id LIMIT 1');
    $stmt->execute([$productId]);
    $row = $stmt->fetch();
    return $row ? $row['url'] : null;
  }
}
