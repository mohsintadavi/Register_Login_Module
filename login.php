<?php

// Optional: prevent logged-in users from seeing login page
session_start();
if (!empty($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}

require_once __DIR__ . '/config/google_auth_config.php';

$authUrl = $client->createAuthUrl();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
            display: flex;
            align-items: center;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-title {
            text-align: center;
            color: #333;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: white;
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #667eea;
            z-index: 10;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-size: 18px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            background: linear-gradient(135deg, #5a6fd8, #6a4c93);
        }

        /* Google Sign-in Button Styles */
        .google-signin-container {
            margin: 20px 0;
            position: relative;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #ddd, transparent);
        }

        .divider span {
            background: rgba(255, 255, 255, 0.95);
            padding: 0 20px;
            color: #666;
            font-weight: 500;
            font-size: 14px;
        }

        .btn-google {
            width: 100%;
            background: #fff;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: 600;
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-google:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: #4285f4;
            color: #333;
            text-decoration: none;
        }

        .btn-google::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(66, 133, 244, 0.1), transparent);
            transition: left 0.5s;
        }

        .btn-google:hover::before {
            left: 100%;
        }

        .google-icon {
            width: 20px;
            height: 20px;
            background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIyLjU2IDEyLjI1QzIyLjU2IDExLjQ3IDIyLjQ5IDEwLjcyIDIyLjM2IDEwSDE0VjE0LjI1SDEzLjU2QzEzLjEzIDE1Ljk3IDEyLjE4IDE3LjQ5IDEwLjg0IDE4LjU0VjIxLjgySDEzLjI5QzE1LjQ5IDE5LjgyIDE2Ljc2IDE2LjMzIDE2Ljc2IDEyLjI1SDIyLjU2WiIgZmlsbD0iIzQyODVGNCIvPgo8cGF0aCBkPSJNMTAgMjJDMTIuNDMgMjIgMTQuNDMgMjEuMTYgMTYgMTkuODJMMTMuNTUgMTYuNTRDMTIuNjUgMTcuMzMgMTEuNDYgMTcuOCAxMCAxNy44QzguNjUgMTcuOCA3LjUgMTcuMzMgNi41OCAxNi41NEM1LjU4IDE1LjY3IDQuOTUgMTQuNDMgNC43MSAxMy4xMkgxLjY2VjE2LjYyQzIuOTcgMTkuMjQgNi4yNyAyMS4yMSAxMCAyMkwxMCAyMloiIGZpbGw9IiMzNEE4NTMiLz4KPHA8cGF0aCBkPSJNNCAxNi42MkMzLjQxIDE1LjQ5IDMuMTUgMTQuMzMgMy4xNSAxM0MzLjE1IDEyLjMzIDMuMjcgMTEuNjcgMy40NSAxMUgxLjI5QzAuODEgMTEuNzUgMC41IDEyLjgzIDAuNSAxNC4wN0MwLjUgMTUuMjEgMC44MSAxNi4yMyAxLjI5IDE3LjA2TDQuIDEzLjEyWiIgZmlsbD0iI0ZCQkMwNCIvPgo8cGF0aCBkPSJNMTAgMi41QzExLjU2IDIuNSAxMi45NCAzLjA5IDE0IDQuMThMMTcgMS4xOEMxNS4yMyAwLjQxIDEzLjE4IDEuNUgxMCAxMFY3LjVDNi42IDcuNSAzLjY0IDEwLjQ2IDMuNjQgMTRDMy42NCAxNy41NCA2LjYgMjAuNSAxMCAyMC41QzEzLjQgMjAuNSAxNi4zNiAxNy41NCAxNi4zNiAxNEMxNi4zNiAxMy4zMyAxNi4yNiAxMi42OCAxNi4wNiAxMi4wNkgxMFY3LjVIMTBaIiBmaWxsPSIjRUE0MzM1Ii8+Cjwvc3ZnPgo=') no-repeat center;
            background-size: contain;
            flex-shrink: 0;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: #764ba2;
        }

        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            display: none;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .is-valid {
            border-color: #28a745 !important;
        }

        .floating-shapes {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 10%;
            right: 20%;
            animation-delay: 4s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .login-container {
                margin: 20px;
                padding: 30px 20px;
            }

            .form-title {
                font-size: 2rem;
            }
        }

        /* Alternative Google button styles */
        .btn-google-alt {
            background: linear-gradient(135deg, #4285f4, #34a853);
            color: white;
            border: none;
        }

        .btn-google-alt:hover {
            background: linear-gradient(135deg, #3367d6, #2d8f44);
            color: white;
            border-color: transparent;
        }

        /* Loading state for Google button */
        .btn-google.loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .btn-google.loading::after {
            content: '';
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            border: 2px solid #4285f4;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: translateY(-50%) rotate(0deg);
            }

            100% {
                transform: translateY(-50%) rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="login-container">
                    <h2 class="form-title">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </h2>

                    <div id="successMessage" class="success-message">
                        Login successful! Redirecting to dashboard...
                    </div>

                    <!-- Google Sign-in Button -->
                    <div class="google-signin-container">
                        <a href="#" class="btn-google d-flex align-items-center" id="googleSignIn">
                            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google"
                                class="me-2" style="width:20px; height:20px;">
                            <span>Continue with Google</span>
                        </a>
                    </div>


                    <div class="divider">
                        <span>or sign in with email</span>
                    </div>

                    <form id="loginForm" method="POST" novalidate>
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="error-message" id="emailError"></div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <div class="password-container">
                                <input type="password" class="form-control" id="password" name="password" required>
                                <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                            </div>
                            <div class="error-message" id="passwordError"></div>
                        </div>

                        <button type="submit" class="btn btn-login" id="loginBtn">
                            <i class="fas fa-sign-in-alt"></i> Sign In
                        </button>
                    </form>

                    <div class="register-link">
                        Don't have an account? <a href="register.php">Create one here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            // Password toggle functionality
            $('#togglePassword').click(function () {
                const $passwordField = $('#password');
                const type = $passwordField.attr('type') === 'password' ? 'text' : 'password';
                $passwordField.attr('type', type);
                $(this).toggleClass('fa-eye fa-eye-slash');
            });

            // Google Sign-in functionality
            $('#googleSignIn').click(function (e) {
                e.preventDefault();
                $(this).addClass('loading');

                // Add your Google OAuth URL here
                // For demonstration, this would redirect to your Google OAuth endpoint
                setTimeout(() => {
                    // Replace this with your actual Google OAuth URL
                    window.location.href = '<?= $authUrl ?>';
                }, 200);
            });

            // Real-time validation
            $('#email').on('input blur', function () {
                validateEmail();
            });

            $('#password').on('input blur', function () {
                validatePassword();
            });

            // Form submission
            $('#loginForm').on('submit', function (e) {
                e.preventDefault();

                if (validateForm()) {
                    submitForm();
                }
            });

            function validateEmail() {
                const email = $('#email').val().trim();
                const $input = $('#email');
                const $error = $('#emailError');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (email === '') {
                    showError($input, $error, 'Email address is required');
                    return false;
                } else if (!emailRegex.test(email)) {
                    showError($input, $error, 'Please enter a valid email address');
                    return false;
                } else {
                    showSuccess($input, $error);
                    return true;
                }
            }

            function validatePassword() {
                const password = $('#password').val();
                const $input = $('#password');
                const $error = $('#passwordError');

                if (password === '') {
                    showError($input, $error, 'Password is required');
                    return false;
                } else {
                    showSuccess($input, $error);
                    return true;
                }
            }

            function showError($input, $error, message) {
                $input.removeClass('is-valid').addClass('is-invalid');
                $error.text(message).show();
            }

            function showSuccess($input, $error) {
                $input.removeClass('is-invalid').addClass('is-valid');
                $error.hide();
            }

            function validateForm() {
                const isEmailValid = validateEmail();
                const isPasswordValid = validatePassword();
                return isEmailValid && isPasswordValid;
            }

            function submitForm() {
                const $btn = $('#loginBtn');
                const originalText = $btn.html();

                $btn.html('<i class="fas fa-spinner fa-spin"></i> Signing In...').prop('disabled', true);

                const formData = {
                    email: $('#email').val().trim(),
                    password: $('#password').val()
                };

                $.ajax({
                    url: "api/login_process.php",
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#successMessage').show();
                            $('.alert-danger').hide();
                            $('.form-control').removeClass('is-valid is-invalid');

                            setTimeout(function () {
                                window.location.href = response.redirect || 'home.php';
                            }, 1500);
                        } else {
                            if (response.field && response.message) {
                                const $input = $('#' + response.field);
                                const $error = $('#' + response.field + 'Error');
                                showError($input, $error, response.message);
                            } else {
                                alert(response.message || 'Login failed. Please try again.');
                            }
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Login error:', error);
                        alert('Network error. Please try again.');
                    },
                    complete: function () {
                        $btn.html(originalText).prop('disabled', false);
                    }
                });
            }

            // Auto-focus on email field
            $('#email').focus();

            // Clear error messages when user starts typing
            $('.form-control').on('input', function () {
                $(this).removeClass('is-invalid');
                $(this).siblings('.error-message').hide();
            });
        });
    </script>
</body>

</html>