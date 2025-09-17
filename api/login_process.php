<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once __DIR__ ."/../db_connection.php"; // Your PDO connection

// Initialize response
$response = [
  'success' => false,
  'message' => 'Something went wrong.'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');

  $errors = [];

  // Validate email
  if (empty($email)) {
    $errors['email'] = 'Email address is required';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address';
  }

  // Validate password
  if (empty($password)) {
    $errors['password'] = 'Password is required';
  }

  if (!empty($errors)) {
    // Return first error
    $firstError = array_key_first($errors);
    $response = [
      'success' => false,
      'field' => $firstError,
      'message' => $errors[$firstError]
    ];
  } else {
    try {
      $stmt = $pdo->prepare("SELECT id, first_name, last_name, password FROM users WHERE email = ?");
      $stmt->execute([$email]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['first_name'] . " " . $user['last_name'];

        $response = [
          'success' => true,
          'message' => 'Login successful! Redirecting...',
          'redirect' => 'home.php'
        ];
      } else {
        $response = [
          'success' => false,
          'field' => 'email',
          'message' => 'Invalid email or password'
        ];
      }
    } catch (PDOException $e) {
      error_log("Login error: " . $e->getMessage());
      $response = [
        'success' => false,
        'message' => 'Database error. Please try again later.'
      ];
    }
  }
}

// Always return JSON for AJAX
header('Content-Type: application/json');
echo json_encode($response);
exit;
