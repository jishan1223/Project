<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurant-Login</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=1350&q=80')
        no-repeat center center/cover;
      overflow: hidden;
      padding: 20px;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      padding: 28px 25px;
      width: 300px;
      border-radius: 15px;
      text-align: center;
      color: #fff;
      box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
      animation: fadeIn 1.2s ease-in-out;
      position: relative;
      top: 25px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-box h2 {
      margin-bottom: 8px;
      font-size: 24px;
      letter-spacing: 0.5px;
    }

    .login-box p {
      font-size: 12px;
      color: #f0f0f0;
      margin-bottom: 18px;
    }

    .input-group {
      margin-bottom: 12px;
      text-align: left;
    }

    .input-group label {
      display: block;
      font-size: 13px;
      margin-bottom: 4px;
      color: #fff;
    }

    .input-group input {
      width: 100%;
      padding: 9px 10px;
      border: none;
      border-radius: 7px;
      font-size: 13.5px;
      outline: none;
      background: rgba(255, 255, 255, 0.85);
      color: #333;
      transition: 0.3s;
    }

    .input-group input:focus {
      background: #fff;
      box-shadow: 0 0 6px rgba(255, 255, 255, 0.6);
    }

    .input-group input.error {
      border: 2px solid #ff6b6b;
    }

    .error-message {
      color: #ff6b6b;
      font-size: 11px;
      margin-top: 3px;
      display: block;
      text-align: left;
    }

    .general-error {
      background: rgba(255, 107, 107, 0.2);
      color: #ff6b6b;
      padding: 8px;
      border-radius: 7px;
      margin-bottom: 12px;
      font-size: 12px;
    }

    .login-btn {
      width: 100%;
      background: #ff6347;
      color: #fff;
      border: none;
      padding: 9px;
      border-radius: 7px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 5px;
    }

    .login-btn:hover {
      background: #e63b10;
      transform: scale(1.05);
    }

    .login-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: scale(1);
    }

    .bottom-text {
      margin-top: 13px;
      font-size: 12.5px;
    }

    .bottom-text a {
      color: #ffd700;
      text-decoration: none;
      font-weight: 500;
    }

    .bottom-text a:hover {
      text-decoration: underline;
    }

    @media (max-width: 400px) {
      .login-box {
        width: 90%;
        padding: 22px 18px;
        top: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>🍕 Welcome to Dine and Delight</h2>
    <p>Login to continue your delicious journey</p>
    
    <?php
    session_start();
    if (isset($_SESSION['error'])) {
      echo '<div class="general-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
      unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
      echo '<div class="success-message" style="background: rgba(46, 213, 115, 0.2); color: #2ed573; padding: 8px; border-radius: 7px; margin-bottom: 12px; font-size: 12px;">' . htmlspecialchars($_SESSION['success']) . '</div>';
      unset($_SESSION['success']);
    }
    ?>
    
    <form id="loginForm" action="authenticate.php" method="post">
      <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email">
        <span class="error-message" id="emailError"></span>
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password">
        <span class="error-message" id="passwordError"></span>
      </div>
      <button type="submit" class="login-btn">Login</button>
      <div class="bottom-text">
        <p>Don't have an account? <a href="./signup.php">Sign Up</a></p>
      </div>
    </form>
  </div>

  <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Clear previous errors
      document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
      document.querySelectorAll('input').forEach(el => el.classList.remove('error'));
      
      let isValid = true;
      
      // Email validation
      const email = document.getElementById('email');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (email.value.trim() === '') {
        showError('email', 'emailError', 'Email is required');
        isValid = false;
      } else if (!emailRegex.test(email.value.trim())) {
        showError('email', 'emailError', 'Please enter a valid email');
        isValid = false;
      }
      
      // Password validation
      const password = document.getElementById('password');
      if (password.value === '') {
        showError('password', 'passwordError', 'Password is required');
        isValid = false;
      }
      
      if (isValid) {
        this.submit();
      }
    });
    
    function showError(inputId, errorId, message) {
      document.getElementById(inputId).classList.add('error');
      document.getElementById(errorId).textContent = message;
    }
    
    // Real-time validation
    document.getElementById('email').addEventListener('blur', function() {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (this.value.trim() !== '' && !emailRegex.test(this.value.trim())) {
        showError('email', 'emailError', 'Please enter a valid email');
      } else {
        this.classList.remove('error');
        document.getElementById('emailError').textContent = '';
      }
    });
  </script>
</body>
</html>