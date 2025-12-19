<?php
require_once 'config.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

// Get database connection
$conn = getDbConnection();

// Get and sanitize form data
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate inputs
if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Please enter both email and password";
    header('Location: login.php');
    exit();
}

// Prepare SQL statement to get user
$stmt = $conn->prepare("SELECT user_id, first_name, last_name, email, password, is_active FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists
if ($result->num_rows === 0) {
    $_SESSION['error'] = "Invalid email or password";
    $stmt->close();
    $conn->close();
    header('Location: login.php');
    exit();
}

// Get user data
$user = $result->fetch_assoc();

// Check if account is active
if (!$user['is_active']) {
    $_SESSION['error'] = "Your account has been deactivated. Please contact support.";
    $stmt->close();
    $conn->close();
    header('Location: login.php');
    exit();
}

// Verify password
if (password_verify($password, $user['password'])) {
    // Password is correct - create session
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
    $_SESSION['logged_in'] = true;
    
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    // Redirect to home page
    header('Location: index.php');
} else {
    // Password is incorrect
    $_SESSION['error'] = "Invalid email or password";
    header('Location: login.php');
}

// Close connections
$stmt->close();
$conn->close();
?>