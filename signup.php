<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurant-Sign-Up</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=1350&q=80')
        no-repeat center center/cover;
      padding: 20px;
    }

    .signup-box {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      padding: 35px 40px;
      width: 400px;
      border-radius: 20px;
      color: #fff;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
      animation: fadeIn 1.2s ease-in-out;
      overflow-y: auto;
      max-height: 90vh;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .signup-box h2 {
      text-align: center;
      margin-bottom: 10px;
      font-size: 26px;
      letter-spacing: 1px;
    }

    .signup-box p {
      text-align: center;
      font-size: 14px;
      color: #f0f0f0;
      margin-bottom: 25px;
    }

    .input-group {
      margin-bottom: 15px;
    }

    .input-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 5px;
    }

    .input-group input, .input-group select {
      width: 100%;
      padding: 10px 12px;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      background: rgba(255, 255, 255, 0.8);
      color: #333;
      transition: 0.3s;
    }

    .input-group input:focus,
    .input-group select:focus {
      background: #fff;
      box-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
    }

    .input-group input.error {
      border: 2px solid #ff6b6b;
    }

    .error-message {
      color: #ff6b6b;
      font-size: 12px;
      margin-top: 5px;
      display: block;
    }

    .success-message {
      background: rgba(46, 213, 115, 0.2);
      color: #2ed573;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
      text-align: center;
    }

    .signup-btn {
      width: 100%;
      background: #ff6347;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 10px;
    }

    .signup-btn:hover {
      background: #e63b10;
      transform: scale(1.05);
    }

    .signup-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: scale(1);
    }

    .bottom-text {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .bottom-text a {
      color: #ffd700;
      text-decoration: none;
      font-weight: 500;
    }

    .bottom-text a:hover {
      text-decoration: underline;
    }

    ::-webkit-scrollbar {
      width: 6px;
    }
    ::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.5);
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <div class="signup-box">
    <h2>🥗 Dine and Delight</h2>
    <p>Create your account to start ordering your favorite meals</p>
    
    <?php
    session_start();
    if (isset($_SESSION['error'])) {
      echo '<div class="error-message" style="background: rgba(255, 107, 107, 0.2); padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;">' . htmlspecialchars($_SESSION['error']) . '</div>';
      unset($_SESSION['error']);
    }
    $formData = $_SESSION['form_data'] ?? [];
    unset($_SESSION['form_data']);
    ?>
    
    <form id="signupForm" action="connect.php" method="post">
      <div class="input-group">
        <label for="fname">First Name *</label>
        <input type="text" id="fname" name="firstName" placeholder="Enter first name" value="<?php echo htmlspecialchars($formData['firstName'] ?? ''); ?>">
        <span class="error-message" id="fnameError"></span>
      </div>

      <div class="input-group">
        <label for="mname">Middle Name</label>
        <input type="text" id="mname" name="middleName" placeholder="Enter middle name" value="<?php echo htmlspecialchars($formData['middleName'] ?? ''); ?>">
      </div>

      <div class="input-group">
        <label for="lname">Last Name *</label>
        <input type="text" id="lname" name="lastName" placeholder="Enter last name" value="<?php echo htmlspecialchars($formData['lastName'] ?? ''); ?>">
        <span class="error-message" id="lnameError"></span>
      </div>

      <div class="input-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="Email" placeholder="Enter email address" value="<?php echo htmlspecialchars($formData['Email'] ?? ''); ?>">
        <span class="error-message" id="emailError"></span>
      </div>

      <div class="input-group">
        <label for="address">Address *</label>
        <input type="text" id="address" name="Address" placeholder="Enter your address" value="<?php echo htmlspecialchars($formData['Address'] ?? ''); ?>">
        <span class="error-message" id="addressError"></span>
      </div>

      <div class="input-group">
        <label for="password">Password *</label>
        <input type="password" id="password" name="Password" placeholder="Create password (min 8 characters)">
        <span class="error-message" id="passwordError"></span>
      </div>

      <div class="input-group">
        <label for="confirm-password">Confirm Password *</label>
        <input type="password" id="confirm-password" name="Password1" placeholder="Re-enter password">
        <span class="error-message" id="confirmPasswordError"></span>
      </div>

      <div class="input-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="number" placeholder="Enter phone number" value="<?php echo htmlspecialchars($formData['number'] ?? ''); ?>">
        <span class="error-message" id="phoneError"></span>
      </div>

      <div class="input-group">
        <label for="gender">Gender</label>
        <select id="gender" name="Gender">
          <option value="">Select gender</option>
          <option value="Male" <?php echo (isset($formData['Gender']) && $formData['Gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
          <option value="Female" <?php echo (isset($formData['Gender']) && $formData['Gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
          <option value="Other" <?php echo (isset($formData['Gender']) && $formData['Gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
        </select>
      </div>

      <div class="input-group">
        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="DOB" value="<?php echo htmlspecialchars($formData['DOB'] ?? ''); ?>">
        <span class="error-message" id="dobError"></span>
      </div>

      <button type="submit" class="signup-btn">Sign Up</button>

      <div class="bottom-text">
        <p>Already have an account? <a href="./login.php">Login here</a></p>
      </div>
    </form>
  </div>

  <script>
    document.getElementById('signupForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Clear previous errors
      document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
      document.querySelectorAll('input').forEach(el => el.classList.remove('error'));
      
      let isValid = true;
      
      // First Name validation
      const fname = document.getElementById('fname');
      if (fname.value.trim() === '') {
        showError('fname', 'fnameError', 'First name is required');
        isValid = false;
      } else if (!/^[a-zA-Z\s]+$/.test(fname.value.trim())) {
        showError('fname', 'fnameError', 'First name should contain only letters');
        isValid = false;
      }
      
      // Last Name validation
      const lname = document.getElementById('lname');
      if (lname.value.trim() === '') {
        showError('lname', 'lnameError', 'Last name is required');
        isValid = false;
      } else if (!/^[a-zA-Z\s]+$/.test(lname.value.trim())) {
        showError('lname', 'lnameError', 'Last name should contain only letters');
        isValid = false;
      }
      
      // Email validation
      const email = document.getElementById('email');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (email.value.trim() === '') {
        showError('email', 'emailError', 'Email is required');
        isValid = false;
      } else if (!emailRegex.test(email.value.trim())) {
        showError('email', 'emailError', 'Please enter a valid email address');
        isValid = false;
      }
      
      // Address validation
      const address = document.getElementById('address');
      if (address.value.trim() === '') {
        showError('address', 'addressError', 'Address is required');
        isValid = false;
      }
      
      // Password validation
      const password = document.getElementById('password');
      if (password.value === '') {
        showError('password', 'passwordError', 'Password is required');
        isValid = false;
      } else if (password.value.length < 8) {
        showError('password', 'passwordError', 'Password must be at least 8 characters');
        isValid = false;
      } else if (!/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(password.value)) {
        showError('password', 'passwordError', 'Password must contain uppercase, lowercase, and number');
        isValid = false;
      }
      
      // Confirm Password validation
      const confirmPassword = document.getElementById('confirm-password');
      if (confirmPassword.value === '') {
        showError('confirm-password', 'confirmPasswordError', 'Please confirm your password');
        isValid = false;
      } else if (password.value !== confirmPassword.value) {
        showError('confirm-password', 'confirmPasswordError', 'Passwords do not match');
        isValid = false;
      }
      
      // Phone validation (optional)
      const phone = document.getElementById('phone');
      if (phone.value.trim() !== '' && !/^\d{10,15}$/.test(phone.value.trim())) {
        showError('phone', 'phoneError', 'Phone number should be 10-15 digits');
        isValid = false;
      }
      
      // Date of Birth validation (optional)
      const dob = document.getElementById('dob');
      if (dob.value !== '') {
        const today = new Date();
        const birthDate = new Date(dob.value);
        const age = today.getFullYear() - birthDate.getFullYear();
        
        if (age < 13) {
          showError('dob', 'dobError', 'You must be at least 13 years old');
          isValid = false;
        } else if (age > 120) {
          showError('dob', 'dobError', 'Please enter a valid date of birth');
          isValid = false;
        }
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
    document.getElementById('fname').addEventListener('blur', function() {
      if (this.value.trim() !== '' && !/^[a-zA-Z\s]+$/.test(this.value.trim())) {
        showError('fname', 'fnameError', 'First name should contain only letters');
      } else {
        this.classList.remove('error');
        document.getElementById('fnameError').textContent = '';
      }
    });
    
    document.getElementById('email').addEventListener('blur', function() {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (this.value.trim() !== '' && !emailRegex.test(this.value.trim())) {
        showError('email', 'emailError', 'Please enter a valid email address');
      } else {
        this.classList.remove('error');
        document.getElementById('emailError').textContent = '';
      }
    });
    
    document.getElementById('confirm-password').addEventListener('input', function() {
      const password = document.getElementById('password').value;
      if (this.value !== '' && this.value !== password) {
        showError('confirm-password', 'confirmPasswordError', 'Passwords do not match');
      } else {
        this.classList.remove('error');
        document.getElementById('confirmPasswordError').textContent = '';
      }
    });
  </script>
</body>
</html>