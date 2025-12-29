<?php
require_once __DIR__ . '/../repositories/UserRepository.php';

class AuthController {
  public static function register(PDO $pdo): void {
    $body = json_decode(file_get_contents('php://input'), true) ?: [];
    $name = trim($body['name'] ?? '');
    $email = trim($body['email'] ?? '');
    $password = (string)($body['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') Response::error('Missing fields', 422);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) Response::error('Invalid email', 422);
    if (strlen($password) < 6) Response::error('Password must be at least 6 chars', 422);

    $repo = new UserRepository($pdo);
    if ($repo->findByEmail($email)) Response::error('Email already registered', 409);

    $userId = $repo->create($name, $email, $password);
    $token = Auth::issueToken($pdo, $userId);

    Response::json(['token' => $token, 'user' => ['id' => $userId, 'name' => $name, 'email' => $email]]);
  }

  public static function login(PDO $pdo): void {
    $body = json_decode(file_get_contents('php://input'), true) ?: [];
    $email = trim($body['email'] ?? '');
    $password = (string)($body['password'] ?? '');

    if ($email === '' || $password === '') Response::error('Missing fields', 422);

    $repo = new UserRepository($pdo);
    $u = $repo->findByEmail($email);
    if (!$u || !password_verify($password, $u['password_hash'])) Response::error('Invalid credentials', 401);

    $token = Auth::issueToken($pdo, (int)$u['id']);
    Response::json([
      'token' => $token,
      'user' => ['id' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email']]
    ]);
  }

  public static function me(PDO $pdo): void {
    $u = Auth::requireUser($pdo);
    Response::json(['user' => $u]);
  }
}
