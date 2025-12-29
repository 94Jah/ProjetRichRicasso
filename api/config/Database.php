<?php
class Database {
  private static ?PDO $pdo = null;

  public static function getConnection(): PDO {
    if (self::$pdo) return self::$pdo;

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    try {
      self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      ]);
      return self::$pdo;
    } catch (PDOException $e) {
      Response::error('DB connection failed: ' . $e->getMessage(), 500);
    }
  }
}
