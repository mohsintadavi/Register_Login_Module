<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/env_loader.php';

if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

$client = new Google_Client();
$client->setClientId(getenv('GOOGLE_CLIENT_ID'));
$client->setClientSecret(getenv('GOOGLE_CLIENT_SECRET'));
$client->setRedirectUri(getenv('GOOGLE_REDIRECT_URI'));
$client->addScope('email');
$client->addScope('profile');
?>