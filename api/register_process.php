<?php
// register_process.php
header('Content-Type: application/json');

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['success' => false, 'message' => 'Invalid request method']);
  exit;
}

// Include DB connection
require_once __DIR__ ."/../db_connection.php";

try {
  // Get POST data
  $firstName = trim($_POST['firstName'] ?? '');
  $lastName = trim($_POST['lastName'] ?? '');
  $dob = $_POST['dob'] ?? '';
  $gender = $_POST['gender'] ?? '';
  $email = trim($_POST['email'] ?? '');
  $userPassword = $_POST['password'] ?? '';
  $confirmPassword = $_POST['confirmPassword'] ?? '';

  // Server-side validation
  $errors = [];

  // Validate first name
  if (empty($firstName)) {
    $errors[] = ['field' => 'firstName', 'message' => 'First name is required'];
  } elseif (strlen($firstName) > 30) {
    $errors[] = ['field' => 'firstName', 'message' => 'First name cannot exceed 30 characters'];
  } elseif (!preg_match('/^[a-zA-Z\s]+$/', $firstName)) {
    $errors[] = ['field' => 'firstName', 'message' => 'First name can only contain letters and spaces'];
  }

  // Validate last name
  if (empty($lastName)) {
    $errors[] = ['field' => 'lastName', 'message' => 'Last name is required'];
  } elseif (strlen($lastName) > 30) {
    $errors[] = ['field' => 'lastName', 'message' => 'Last name cannot exceed 30 characters'];
  } elseif (!preg_match('/^[a-zA-Z\s]+$/', $lastName)) {
    $errors[] = ['field' => 'lastName', 'message' => 'Last name can only contain letters and spaces'];
  }

  // Validate date of birth
  if (empty($dob)) {
    $errors[] = ['field' => 'dob', 'message' => 'Date of birth is required'];
  } else {
    $dobDate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($dobDate)->y;

    if ($dobDate > $today) {
      $errors[] = ['field' => 'dob', 'message' => 'Date of birth cannot be in the future'];
    } elseif ($age < 13) {
      $errors[] = ['field' => 'dob', 'message' => 'You must be at least 13 years old'];
    } elseif ($age > 120) {
      $errors[] = ['field' => 'dob', 'message' => 'Please enter a valid date of birth'];
    }
  }

  // Validate gender
  if (empty($gender) || !in_array($gender, ['male', 'female', 'other'])) {
    $errors[] = ['field' => 'gender', 'message' => 'Please select a valid gender'];
  }

  // Validate email
  if (empty($email)) {
    $errors[] = ['field' => 'email', 'message' => 'Email address is required'];
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = ['field' => 'email', 'message' => 'Please enter a valid email address'];
  } else {
    // Check for duplicate email
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
      $errors[] = ['field' => 'email', 'message' => 'This email address is already registered'];
    }
  }

  // Validate password
  if (empty($userPassword)) {
    $errors[] = ['field' => 'password', 'message' => 'Password is required'];
  } elseif (strlen($userPassword) < 8) {
    $errors[] = ['field' => 'password', 'message' => 'Password must be at least 8 characters long'];
  } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $userPassword)) {
    $errors[] = ['field' => 'password', 'message' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character'];
  }

  // Validate confirm password
  if (empty($confirmPassword)) {
    $errors[] = ['field' => 'confirmPassword', 'message' => 'Please confirm your password'];
  } elseif ($userPassword !== $confirmPassword) {
    $errors[] = ['field' => 'confirmPassword', 'message' => 'Passwords do not match'];
  }

  // If there are validation errors, return the first one
  if (!empty($errors)) {
    echo json_encode(['success' => false] + $errors[0]);
    exit;
  }

  // Hash password using PHP's password_hash function
  $hashedPassword = password_hash($userPassword, PASSWORD_DEFAULT);

  // Insert user into database
  $stmt = $pdo->prepare("
        INSERT INTO users (first_name, last_name, dob, gender, email, password, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

  $result = $stmt->execute([
    $firstName,
    $lastName,
    $dob,
    $gender,
    $email,
    $hashedPassword
  ]);

  if ($result) {
    echo json_encode([
      'success' => true,
      'message' => 'Registration successful! Welcome aboard!'
    ]);
  } else {
    echo json_encode([
      'success' => false,
      'message' => 'Registration failed. Please try again.'
    ]);
  }

} catch (Exception $e) {
  error_log("Registration error: " . $e->getMessage());

  echo json_encode([
    'success' => false,
    'message' => 'An unexpected error occurred. Please try again.'
  ]);
}
?>