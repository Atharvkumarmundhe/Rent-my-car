<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: views/welcome.php");
} else {
    header("Location: views/login.php");
}
?>
