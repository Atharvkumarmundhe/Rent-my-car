<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../includes/db_connect.php';

// 1. Sanitize and validate inputs
$username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$passwordRaw = $_POST['password']; // Password is hashed, so no need to sanitize
$title = trim(filter_input(INPUT_POST, 'title', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$first = trim(filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$last = trim(filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$gender = trim(filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$address1 = trim(filter_input(INPUT_POST, 'address1', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$address2 = trim(filter_input(INPUT_POST, 'address2', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$address3 = trim(filter_input(INPUT_POST, 'address3', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$postcode = trim(filter_input(INPUT_POST, 'postcode', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$phone = trim(filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$desc = htmlspecialchars(trim($_POST['description'] ?? ''));

// 2. Validate required fields
if (
    empty($username) || empty($passwordRaw) || empty($title) || empty($first) ||
    empty($last) || empty($gender) || empty($address1) || empty($postcode) ||
    empty($email) || empty($phone)
) {
    header("Location: ../views/register.php?error=All required fields must be filled.");
    exit();
}

// 3. Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../views/register.php?error=Invalid email format.");
    exit();
}

// 4. Validate UK phone number
if (!preg_match('/^(?:\+44|0)\d{10}$/', $phone)) {
    header("Location: ../views/register.php?error=Invalid UK phone number.");
    exit();
}

// 5. Check if username already exists
$checkUser = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
$checkUser->bind_param("s", $username);
$checkUser->execute();
$checkUser->store_result();

if ($checkUser->num_rows > 0) {
    header("Location: ../views/register.php?error=Username already taken.");
    exit();
}

// 6. Check if email already exists
$checkEmail = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
$checkEmail->bind_param("s", $email);
$checkEmail->execute();
$checkEmail->store_result();

if ($checkEmail->num_rows > 0) {
    header("Location: ../views/register.php?error=Email already registered.");
    exit();
}

// 7. Hash password
$hashedPassword = password_hash($passwordRaw, PASSWORD_DEFAULT);

// 8. Insert new user
$stmt = $conn->prepare("INSERT INTO users (username, PASSWORD, title, first_name, last_name, gender, address1, address2, address3, postcode, email, telephone, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssssssss", $username, $hashedPassword, $title, $first, $last, $gender, $address1, $address2, $address3, $postcode, $email, $phone, $desc);

if ($stmt->execute()) {
    header("Location: ../views/login.php?success=Registered successfully.");
    exit();
} else {
    header("Location: ../views/register.php?error=Registration failed. Please try again.");
    exit();
}
?>
