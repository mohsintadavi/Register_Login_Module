<?php
session_start();

// Get the requested URI
$requestUri = $_SERVER['REQUEST_URI'];

// Normalize (ignore query string like ?id=123)
$path = basename(parse_url($requestUri, PHP_URL_PATH));

// Decide which page to load
switch ($path) {
  case 'register.php':
    require __DIR__ . '/register.php';
    break;

  case 'login.php':
  default:
    require __DIR__ . '/login.php';
    break;
}
