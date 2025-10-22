<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - RentMyCar.io</title>
  <link rel="stylesheet" href="../views/login.css">
</head>
<body>
  <div class="form-wrapper">
    <div class="form-container">
      <h1 class="title">RentMyCar.io</h1>
      <h2>Login</h2>
      <form action="../controllers/login_process.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
      <a class="switch-link" href="register.php">Don't have an account? Register here</a>
    </div>
  </div>
</body>
</html>
