<?php
session_start();
require '../includes/db_connect.php';

$username = $_POST['username'];
$password_input = $_POST['password'];

$stmt = $conn->prepare("SELECT user_id, PASSWORD, first_name FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($user_id, $hashed_password, $first_name);

if ($stmt->fetch() && password_verify($password_input, $hashed_password)) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['first_name'] = $first_name;
    header("Location: ../views/welcome.php");
} else {
    header("Location: ../views/login.php?error=Invalid login credentials.");
}
?>
