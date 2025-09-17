<?php
ob_start();

require_once __DIR__ .'/../config/google_auth_config.php';
require_once __DIR__ .'/../db_connection.php';

if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// Check if code is present
if (!isset($_GET['code'])) {
  exit("No code received from Google. Please try again.");
}

// Get access token
$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
  exit('OAuth error: ' . htmlspecialchars($token['error_description']));
}

$client->setAccessToken($token);
$oauth = new Google_Service_Oauth2($client);

try {
  $google_user = $oauth->userinfo->get();
} catch (Exception $e) {
  exit('Failed to fetch Google user info: ' . $e->getMessage());
}

$email = $google_user->email ?? null;
$name = $google_user->name ?? null;

if (!$email) {
  exit('Google account did not return a valid email.');
}

// Check if user exists in DB
$sql = "SELECT * FROM users WHERE email = :email AND is_active = :is_active";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  ':email' => $email,
  ':is_active' => 1
]);

$user_attr = $stmt->fetch(PDO::FETCH_ASSOC);

// Validate user existence
if (!$user_attr || empty($user_attr['id'])) {
  exit('Your Google account is not registered or its disabled. Please resigseter first or contact admin.');
}

// ✅ Store user info in session
$_SESSION['user_id'] = $user_attr['id'];
$_SESSION['user_email'] = $user_attr['email'];
$_SESSION['user_name'] = $user_attr['first_name'] . " " . $user_attr['last_name']; // adjust field names

// Redirect after login
header('Location: ../home.php');
ob_end_flush();
exit;
