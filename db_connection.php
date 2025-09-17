<?php
// db.php
require_once __DIR__ . '/config/env_loader.php';

try {
  $host = getenv('DB_HOST');
  $dbname = getenv('DB_NAME');
  $username = getenv('DB_USER');
  $password = getenv('DB_PASS');

  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
  error_log("Database connection error: " . $e->getMessage());
  die(json_encode([
    'success' => false,
    'message' => 'Database connection failed. Please try again later.'
  ]));
}
