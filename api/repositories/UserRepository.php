<?php
class UserRepository {
  public function __construct(private PDO $pdo) {}

  public function create(string $name, string $email, string $password): int {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $this->pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $hash]);
    return (int)$this->pdo->lastInsertId();
  }

  public function findByEmail(string $email): ?array {
    $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    return $u ?: null;
  }
}
