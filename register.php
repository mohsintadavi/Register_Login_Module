<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      font-family: 'Arial', sans-serif;
    }

    .registration-container {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      padding: 40px;
      margin: 50px auto;
      max-width: 500px;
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

    .gender-options {
      display: flex;
      gap: 20px;
      margin-top: 8px;
    }

    .form-check {
      display: flex;
      align-items: center;
    }

    .form-check-input:checked {
      background-color: #667eea;
      border-color: #667eea;
    }

    .btn-register {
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
    }

    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
      background: linear-gradient(135deg, #5a6fd8, #6a4c93);
    }

    .login-link {
      text-align: center;
      margin-top: 20px;
      color: #666;
    }

    .login-link a {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    .login-link a:hover {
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

    @media (max-width: 768px) {
      .registration-container {
        margin: 20px;
        padding: 30px 20px;
      }

      .gender-options {
        flex-direction: column;
        gap: 10px;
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
    <div class="registration-container">
      <h2 class="form-title">
        <i class="fas fa-user-plus"></i> Register
      </h2>

      <div id="successMessage" class="success-message">
        Registration successful! Welcome aboard!
      </div>

      <form id="registrationForm" method="POST" novalidate>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="firstName" class="form-label">
                <i class="fas fa-user"></i> First Name
              </label>
              <input type="text" class="form-control" id="firstName" name="firstName" maxlength="30" required>
              <div class="error-message" id="firstNameError"></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="lastName" class="form-label">
                <i class="fas fa-user"></i> Last Name
              </label>
              <input type="text" class="form-control" id="lastName" name="lastName" maxlength="30" required>
              <div class="error-message" id="lastNameError"></div>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="dob" class="form-label">
            <i class="fas fa-calendar-alt"></i> Date of Birth
          </label>
          <input type="date" class="form-control" id="dob" name="dob" required>
          <div class="error-message" id="dobError"></div>
        </div>

        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-venus-mars"></i> Gender
          </label>
          <div class="gender-options">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="male" value="male" required>
              &nbsp;<label class="form-check-label" for="male">Male</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="female" value="female" required>
              &nbsp;<label class="form-check-label" for="female">Female</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="other" value="other" required>
              &nbsp;<label class="form-check-label" for="other">Other</label>
            </div>
          </div>
          <div class="error-message" id="genderError"></div>
        </div>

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
            <i class="fas fa-eye password-toggle" id="passwordToggle"></i>
          </div>
          <div class="error-message" id="passwordError"></div>
        </div>

        <div class="form-group">
          <label for="confirmPassword" class="form-label">
            <i class="fas fa-lock"></i> Confirm Password
          </label>
          <div class="password-container">
            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
            <i class="fas fa-eye password-toggle" id="confirmPasswordToggle"></i>
          </div>
          <div class="error-message" id="confirmPasswordError"></div>
        </div>

        <button type="submit" class="btn btn-register" id="registerBtn">
          <i class="fas fa-user-plus"></i> Register
        </button>
      </form>

      <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

  <script>
    $(document).ready(function () {
      // Password toggle functionality
      $('.password-toggle').click(function () {
        const input = $(this).siblings('input');
        const type = input.attr('type') === 'password' ? 'text' : 'password';
        input.attr('type', type);
        $(this).toggleClass('fa-eye fa-eye-slash');
      });

      // Real-time validation
      $('#firstName').on('input blur', function () {
        validateFirstName();
      });

      $('#lastName').on('input blur', function () {
        validateLastName();
      });

      $('#dob').on('change blur', function () {
        validateDOB();
      });

      $('input[name="gender"]').on('change', function () {
        validateGender();
      });

      $('#email').on('input blur', function () {
        validateEmail();
      });

      $('#password').on('input blur', function () {
        validatePassword();
      });

      $('#confirmPassword').on('input blur', function () {
        validateConfirmPassword();
      });

      // Form submission
      $('#registrationForm').on('submit', function (e) {
        e.preventDefault();

        if (validateForm()) {
          submitForm();
        }
      });

      function validateFirstName() {
        const firstName = $('#firstName').val().trim();
        const $input = $('#firstName');
        const $error = $('#firstNameError');

        if (firstName === '') {
          showError($input, $error, 'First name is required');
          return false;
        } else if (firstName.length < 2) {
          showError($input, $error, 'First name must be at least 2 characters');
          return false;
        } else if (!/^[a-zA-Z\s]+$/.test(firstName)) {
          showError($input, $error, 'First name can only contain letters and spaces');
          return false;
        } else {
          showSuccess($input, $error);
          return true;
        }
      }

      function validateLastName() {
        const lastName = $('#lastName').val().trim();
        const $input = $('#lastName');
        const $error = $('#lastNameError');

        if (lastName === '') {
          showError($input, $error, 'Last name is required');
          return false;
        } else if (lastName.length < 2) {
          showError($input, $error, 'Last name must be at least 2 characters');
          return false;
        } else if (!/^[a-zA-Z\s]+$/.test(lastName)) {
          showError($input, $error, 'Last name can only contain letters and spaces');
          return false;
        } else {
          showSuccess($input, $error);
          return true;
        }
      }

      function validateDOB() {
        const dob = $('#dob').val();
        const $input = $('#dob');
        const $error = $('#dobError');

        if (dob === '') {
          showError($input, $error, 'Date of birth is required');
          return false;
        } else {
          const today = new Date();
          const birthDate = new Date(dob);
          const age = today.getFullYear() - birthDate.getFullYear();
          const monthDiff = today.getMonth() - birthDate.getMonth();

          if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
          }

          if (birthDate > today) {
            showError($input, $error, 'Date of birth cannot be in the future');
            return false;
          } else if (age < 13) {
            showError($input, $error, 'You must be at least 13 years old');
            return false;
          } else if (age > 120) {
            showError($input, $error, 'Please enter a valid date of birth');
            return false;
          } else {
            showSuccess($input, $error);
            return true;
          }
        }
      }

      function validateGender() {
        const gender = $('input[name="gender"]:checked').val();
        const $error = $('#genderError');

        if (!gender) {
          $error.text('Please select a gender').show();
          return false;
        } else {
          $error.hide();
          return true;
        }
      }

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
        } else if (password.length < 8) {
          showError($input, $error, 'Password must be at least 8 characters long');
          return false;
        } else if (!/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/.test(password)) {
          showError($input, $error, 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character');
          return false;
        } else {
          showSuccess($input, $error);
          return true;
        }
      }

      function validateConfirmPassword() {
        const password = $('#password').val();
        const confirmPassword = $('#confirmPassword').val();
        const $input = $('#confirmPassword');
        const $error = $('#confirmPasswordError');

        if (confirmPassword === '') {
          showError($input, $error, 'Please confirm your password');
          return false;
        } else if (password !== confirmPassword) {
          showError($input, $error, 'Passwords do not match');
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
        const isFirstNameValid = validateFirstName();
        const isLastNameValid = validateLastName();
        const isDOBValid = validateDOB();
        const isGenderValid = validateGender();
        const isEmailValid = validateEmail();
        const isPasswordValid = validatePassword();
        const isConfirmPasswordValid = validateConfirmPassword();

        return isFirstNameValid && isLastNameValid && isDOBValid && isGenderValid &&
          isEmailValid && isPasswordValid && isConfirmPasswordValid;
      }

      function submitForm() {
        const $btn = $('#registerBtn');
        const originalText = $btn.html();

        $btn.html('<i class="fas fa-spinner fa-spin"></i> Registering...').prop('disabled', true);

        const formData = {
          firstName: $('#firstName').val().trim(),
          lastName: $('#lastName').val().trim(),
          dob: $('#dob').val(),
          gender: $('input[name="gender"]:checked').val(),
          email: $('#email').val().trim(),
          password: $('#password').val(),
          confirmPassword: $('#confirmPassword').val()
        };

        $.ajax({
          url: 'api/register_process.php',
          type: 'POST',
          data: formData,
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              $('#successMessage').show();
              $('#registrationForm')[0].reset();
              $('.form-control').removeClass('is-valid is-invalid');

              setTimeout(function () {
                window.location.href = 'login.php';
              }, 2000);
            } else {
              if (response.field && response.message) {
                const $input = $('#' + response.field);
                const $error = $('#' + response.field + 'Error');
                showError($input, $error, response.message);
              } else {
                alert(response.message || 'Registration failed. Please try again.');
              }
            }
          },
          error: function () {
            alert('Network error. Please try again.');
          },
          complete: function () {
            $btn.html(originalText).prop('disabled', false);
          }
        });
      }
    });
  </script>

</body>

</html>