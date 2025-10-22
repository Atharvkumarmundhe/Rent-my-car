<?php include('../includes/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - RentMyCar.io</title>
  <link rel="stylesheet" href="../views/register.css">
</head>
<body>
  <div class="form-wrapper">
    <div class="form-container">
      <h1 class="title">Register Here</h1>
      <h2 class="subtitle">...Early to Join, Early to Hire</h2>

      <?php if (isset($_GET['error'])): ?>
        <p style="color:red; text-align:center;"><?php echo $_GET['error']; ?></p>
      <?php endif; ?>

      <form method="POST" action="../controllers/register_process.php" onsubmit="return validateForm()" class="scrollable-form">
        <input name="username" placeholder="Username" required>

        <div class="password-wrapper">
          <input type="password" name="password" id="password" placeholder="Password" required>
          <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>


        <select name="title" required>
          <option value="" disabled selected>Title</option>
          <option value="Mr">Mr</option>
          <option value="Mrs">Mrs</option>
          <option value="Ms">Ms</option>
          <option value="Miss">Miss</option>
          <option value="Dr">Dr</option>
          <option value="Prof">Prof</option>
          <option value="Other">Other</option>
        </select>

        <input name="first_name" placeholder="First Name" required>
        <input name="last_name" placeholder="Last Name" required>

        <select name="gender" required>
          <option value="" disabled selected>Gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>

        <input name="address1" placeholder="Address Line 1" required>
        <input name="address2" placeholder="Address Line 2">
        <input name="address3" placeholder="Address Line 3 (optional)">
        <input name="postcode" placeholder="Postcode" required>
        <input type="email" name="email" placeholder="Email" required>
        <input name="telephone" placeholder="Telephone" required>
        <textarea name="description" placeholder="Short Description (optional)"></textarea>

        <button type="submit">Register</button>
        <p class="switch-link">Already registered? <a href="login.php">Login</a></p>
      </form>
    </div>
  </div>

  <script>
    function validateForm() {
      let phone = document.forms[0]["telephone"].value.trim();
      const ukPhoneRegex = /^(?:\+44|0)\d{10}$/;
      if (!ukPhoneRegex.test(phone)) {
        alert("Please enter a valid UK phone number (e.g., 07123456789 or +447123456789).");
        return false;
      }
      return true;
    }

    function togglePassword() {
      const passwordInput = document.getElementById("password");
      passwordInput.type = passwordInput.type === "password" ? "text" : "password";
    }

  </script>
</body>
</html>
<?php include('../includes/footer.php'); ?>
