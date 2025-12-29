<?php
class Auth {
  public static function bearerToken(): ?string {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!$h) return null;
    if (preg_match('/Bearer\s+(.*)$/i', $h, $m)) return trim($m[1]);
    return null;
  }


  public static function userOrNull(PDO $pdo): ?array {
    $token = self::bearerToken();
    if (!$token) return null;

    $hash = hash('sha256', $token);
    $stmt = $pdo->prepare('
      SELECT ut.user_id, u.name, u.email
      FROM user_tokens ut
      JOIN users u ON u.id = ut.user_id
      WHERE ut.token_hash = ? AND ut.expires_at > NOW()
      LIMIT 1
    ');
    $stmt->execute([$hash]);
    $u = $stmt->fetch();
    return $u ?: null;
  }
  public static function requireUser(PDO $pdo): array {
    $token = self::bearerToken();
    if (!$token) Response::error('Missing token', 401);

    // Tokens are stored hashed
    $hash = hash('sha256', $token);
    $stmt = $pdo->prepare('
      SELECT ut.user_id, u.name, u.email
      FROM user_tokens ut
      JOIN users u ON u.id = ut.user_id
      WHERE ut.token_hash = ? AND ut.expires_at > NOW()
      LIMIT 1
    ');
    $stmt->execute([$hash]);
    $u = $stmt->fetch();
    if (!$u) Response::error('Invalid/expired token', 401);
    return $u;
  }

  public static function issueToken(PDO $pdo, int $userId): string {
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);

    // 7 days
    $stmt = $pdo->prepare('INSERT INTO user_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 7 DAY))');
    $stmt->execute([$userId, $hash]);
    return $token;
  }
}
