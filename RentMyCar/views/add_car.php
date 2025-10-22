<?php
session_start();
include('../includes/auth_check.php');
include('../includes/header.php');
require '../includes/db_connect.php';

$success = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $make = $_POST['vehicle_make'];
    $model = $_POST['vehicle_model'];
    $year = $_POST['year'];
    $price = $_POST['price_per_day'];
    $fuel_type = $_POST['fuel_type'];
    $mileage = $_POST['mileage'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    // Upload image
    $upload_dir = "../car_images/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $image = $_FILES['car_image'];
    $image_name = time() . "_" . basename($image['name']);
    $target_path = $upload_dir . $image_name;
    $db_image_path = "car_images/" . $image_name;

    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($target_path, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $errors[] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
    } elseif ($image['size'] > 2 * 1024 * 1024) {
        $errors[] = "Image size must be less than 2MB.";
    } elseif (getimagesize($image['tmp_name']) === false) {
        $errors[] = "Invalid image file.";
    }

    if (empty($errors)) {
        if (move_uploaded_file($image['tmp_name'], $target_path)) {
            $query = "INSERT INTO vehicle_details 
                (user_id, vehicle_make, vehicle_model, year, price_per_day, fuel_type, mileage, location, description, image_url) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("isssdsssss", $_SESSION['user_id'], $make, $model, $year, $price, $fuel_type, $mileage, $location, $description, $db_image_path);

            if ($stmt->execute()) {
                $success = "✅ Car added successfully!";
            } else {
                $errors[] = "❌ Database error: " . $stmt->error;
            }
        } else {
            $errors[] = "❌ Failed to upload image.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Car</title>
  <link rel="stylesheet" href="../views/add_car.css">
</head>
<body>
  <nav class="navbar">
    <div class="navbar-container">
      <h1 class="logo">RentMyCar.io</h1>
      <ul class="nav-links">
        <li><a href="welcome.php">Home</a></li>
        <li><a href="add_car.php" class="active">Add Car</a></li>
        <li><a href="car_list.php">Car List</a></li>
        <li><a href="car_summary.php">Car Summary</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <section class="form-section">
    <h2>Add Car</h2>

    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (!empty($errors)) echo "<p class='error'>" . implode('<br>', $errors) . "</p>"; ?>

    <form action="" method="POST" enctype="multipart/form-data">
      <div class="input-group">
        <input type="text" name="vehicle_make" placeholder="Make (e.g., Toyota)" required>
        <input type="text" name="vehicle_model" placeholder="Model (e.g., RAV4)" required>
      </div>

      <div class="input-group">
        <input type="number" name="year" placeholder="Year" required min="1900" max="<?= date('Y') + 1 ?>">
        <input type="number" name="price_per_day" placeholder="Price/Day (£)" step="0.01" required>
      </div>

      <div class="input-group">
        <select name="fuel_type" required>
          <option value="">Select Fuel Type</option>
          <option value="Petrol">Petrol</option>
          <option value="Diesel">Diesel</option>
          <option value="Electric">Electric</option>
          <option value="Hybrid">Hybrid</option>
        </select>

        <input type="text" name="mileage" placeholder="Mileage (e.g., 5000)" required>
      </div>

      <input type="text" name="location" placeholder="Location (e.g., Cardiff)" required>
      <textarea name="description" rows="3" placeholder="About your car..." required></textarea>

      <!-- Upload -->
      <div class="upload-section">
        <label>Car Image</label>
        <div class="upload-box" onclick="document.getElementById('car_image').click()">
          <span id="upload-icon">+</span>
          <p id="upload-text">Click to upload</p>
          <input type="file" name="car_image" accept="image/*" id="car_image" required hidden>
        </div>
        <p id="image-status" class="image-status"></p>
      </div>

      <button type="submit">Post My Car</button>
    </form>
  </section>

<script>
  const fileInput = document.getElementById('car_image');
  const imageStatus = document.getElementById('image-status');
  const uploadText = document.getElementById('upload-text');
  const uploadIcon = document.getElementById('upload-icon');

  fileInput.addEventListener('change', () => {
    if (fileInput.files.length > 0) {
      imageStatus.textContent = "✅ Image added";
      uploadText.textContent = "Change Image";
      uploadIcon.textContent = "✔";
    } else {
      imageStatus.textContent = "";
      uploadText.textContent = "Click to upload";
      uploadIcon.textContent = "+";
    }
  });
</script>
</body>
</html>

<?php include('../includes/footer.php'); ?>
