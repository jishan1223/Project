<?php
session_start();
require_once 'config.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signup.php');
    exit();
}

// Get database connection
$conn = getDbConnection();

// Collect and sanitize form data
$firstName  = trim($_POST['firstName'] ?? '');
$middleName = trim($_POST['middleName'] ?? '');
$lastName   = trim($_POST['lastName'] ?? '');
$email      = trim($_POST['Email'] ?? '');
$address    = trim($_POST['Address'] ?? '');
$password   = $_POST['Password'] ?? '';
$password1  = $_POST['Password1'] ?? '';
$phone      = trim($_POST['number'] ?? '');
$gender     = $_POST['Gender'] ?? null;
$dob        = $_POST['DOB'] ?? null;

// Server-side validation
$errors = [];

// Validate required fields
if (empty($firstName)) {
    $errors[] = "First name is required";
} elseif (!preg_match('/^[a-zA-Z\s]+$/', $firstName)) {
    $errors[] = "First name should contain only letters";
}

if (empty($lastName)) {
    $errors[] = "Last name is required";
} elseif (!preg_match('/^[a-zA-Z\s]+$/', $lastName)) {
    $errors[] = "Last name should contain only letters";
}

if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if (empty($address)) {
    $errors[] = "Address is required";
}

if (empty($password)) {
    $errors[] = "Password is required";
} elseif (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters";
} elseif (!preg_match('/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
    $errors[] = "Password must contain uppercase, lowercase, and number";
}

if ($password !== $password1) {
    $errors[] = "Passwords do not match";
}

// Validate phone if provided
if (!empty($phone) && !preg_match('/^\d{10,15}$/', $phone)) {
    $errors[] = "Phone number should be 10-15 digits";
}

// Check if email already exists
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $errors[] = "Email already registered";
}
$stmt->close();

// If there are errors, redirect back with error message
if (!empty($errors)) {
    $_SESSION['error'] = implode(', ', $errors);
    $_SESSION['form_data'] = $_POST; // Preserve form data
    header('Location: signup.php');
    exit();
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Prepare SQL statement
$stmt = $conn->prepare(
    "INSERT INTO users 
    (first_name, middle_name, last_name, email, address, password, phone, gender, date_of_birth)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

// Set null for empty optional fields
$phone = empty($phone) ? null : $phone;
$gender = empty($gender) ? null : $gender;
$dob = empty($dob) ? null : $dob;

// Bind parameters
$stmt->bind_param(
    "sssssssss",
    $firstName,
    $middleName,
    $lastName,
    $email,
    $address,
    $hashedPassword,
    $phone,
    $gender,
    $dob
);

// Execute the statement
if ($stmt->execute()) {
    // Registration successful
    unset($_SESSION['form_data']);
    $_SESSION['success'] = "Registration successful! Please login.";
    header('Location: login.php');
} else {
    // Registration failed
    $_SESSION['error'] = "Registration failed. Please try again.";
    header('Location: signup.php');
}

// Close connections
$stmt->close();
$conn->close();
?>