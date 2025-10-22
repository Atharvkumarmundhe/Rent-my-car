<?php
include 'db_connect.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $make = trim(mysqli_real_escape_string($conn, $_POST['make']));
    $model = trim(mysqli_real_escape_string($conn, $_POST['model']));
    $year = intval($_POST['year']);
    $price_per_day = floatval($_POST['price_per_day']);
    $fuel_type = trim(mysqli_real_escape_string($conn, $_POST['fuel_type']));
    $transmission = trim(mysqli_real_escape_string($conn, $_POST['transmission']));
    $availability = trim(mysqli_real_escape_string($conn, $_POST['availability']));

    // For Image handling
    $target_dir = "uploads/";
    $original_image_name = basename($_FILES["car_image"]["name"]);
    $unique_image_name = time() . "_" . $original_image_name;
    $target_file = $target_dir . $unique_image_name;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $upload_ok = true;

    // Validation
    if (empty($make)) $errors[] = "Make is required.";
    if (empty($model)) $errors[] = "Model is required.";
    if ($year < 1900 || $year > intval(date("Y")) + 1) $errors[] = "Please enter a valid year.";
    if ($price_per_day <= 0) $errors[] = "Price per day must be greater than zero.";
    if (empty($fuel_type)) $errors[] = "Fuel type is required.";
    if (empty($transmission)) $errors[] = "Transmission type is required.";
    if (!in_array($availability, ['Available', 'Rented'])) $errors[] = "Select valid availability.";

    // Check image
    $check = getimagesize($_FILES["car_image"]["tmp_name"]);
    if ($check === false) {
        $errors[] = "Uploaded file is not a valid image.";
        $upload_ok = false;
    }

    // Check file type
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($image_file_type, $allowed_types)) {
        $errors[] = "Only JPG, JPEG, PNG & GIF files are allowed.";
        $upload_ok = false;
    }

    // Check size limit (2MB)
    if ($_FILES["car_image"]["size"] > 2 * 1024 * 1024) {
        $errors[] = "Image size should not exceed 2MB.";
        $upload_ok = false;
    }

    if ($upload_ok && empty($errors)) {
        if (move_uploaded_file($_FILES["car_image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO cars (make, model, year, price_per_day, fuel_type, transmission, availability, image_path) 
                    VALUES ('$make', '$model', $year, $price_per_day, '$fuel_type', '$transmission', '$availability', '$target_file')";
            if (mysqli_query($conn, $sql)) {
                $success = "Car added successfully!";
                $_POST = [];
            } else {
                $errors[] = "Database error: " . mysqli_error($conn);
            }
        } else {
            $errors[] = "Failed to upload image.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add New Car</title>
  <style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body, html {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #12121291;
    color: white;
    min-height: 100vh;
  }

  .container {
    max-width: 600px;
    margin: 40px auto;
    background-color: #1e1e1e;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 15px 3px rgba(128, 128, 128, 0.4);
  }

  h2 {
    margin-bottom: 20px;
    text-align: center;
  }

  label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
  }

  input[type="text"],
  input[type="number"],
  input[type="file"],
  select {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 8px;
    border: none;
    background-color: #2a2a2a;
    color: white;
    font-size: 1em;
  }

  input[type="text"]::placeholder,
  input[type="number"]::placeholder {
    color: #888;
  }

  button {
    background-color: white;
    color: #333;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease, color 0.3s ease;
  }

  button:hover {
    background-color: #ddd;
    color: #111;
  }

  .msg-success {
    color: #a5d6a7;
    margin-bottom: 15px;
    text-align: center;
    font-weight: 600;
  }

  .msg-error {
    color: #ef9a9a;
    margin-bottom: 15px;
    text-align: center;
    font-weight: 600;
  }
  </style>

  <script>
    function validateForm() {
      const year = document.forms["addCarForm"]["year"].value;
      const price = document.forms["addCarForm"]["price_per_day"].value;
      if (year < 1900 || year > new Date().getFullYear() + 1) {
        alert("Please enter a valid year.");
        return false;
      }
      if (price <= 0) {
        alert("Price per day must be greater than zero.");
        return false;
      }
      return true;
    }
  </script>
</head>
<body>
  <div class="container">
    <h2>Add New Car</h2>

    <?php if ($success): ?>
      <p class="msg-success"><?= $success ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <p class="msg-error"><?= htmlspecialchars(implode(", ", $errors)) ?></p>
    <?php endif; ?>

    <form name="addCarForm" method="POST" action="" onsubmit="return validateForm()" enctype="multipart/form-data">
      <label for="make">Make</label>
      <input type="text" id="make" name="make" value="<?= htmlspecialchars($_POST['make'] ?? '') ?>" required>

      <label for="model">Model</label>
      <input type="text" id="model" name="model" value="<?= htmlspecialchars($_POST['model'] ?? '') ?>" required>

      <label for="year">Year</label>
      <input type="number" id="year" name="year" value="<?= htmlspecialchars($_POST['year'] ?? '') ?>" required min="1900" max="<?= date('Y') + 1 ?>">

      <label for="price_per_day">Price Per Day (£)</label>
      <input type="number" step="0.01" id="price_per_day" name="price_per_day" value="<?= htmlspecialchars($_POST['price_per_day'] ?? '') ?>" required min="0.01">

      <label for="fuel_type">Fuel Type</label>
      <select id="fuel_type" name="fuel_type" required>
        <option value="">Select Fuel Type</option>
        <option value="Petrol" <?= (($_POST['fuel_type'] ?? '') === 'Petrol') ? 'selected' : '' ?>>Petrol</option>
        <option value="Diesel" <?= (($_POST['fuel_type'] ?? '') === 'Diesel') ? 'selected' : '' ?>>Diesel</option>
        <option value="Electric" <?= (($_POST['fuel_type'] ?? '') === 'Electric') ? 'selected' : '' ?>>Electric</option>
        <option value="Hybrid" <?= (($_POST['fuel_type'] ?? '') === 'Hybrid') ? 'selected' : '' ?>>Hybrid</option>
      </select>

      <label for="transmission">Transmission</label>
      <select id="transmission" name="transmission" required>
        <option value="">Select Transmission</option>
        <option value="Manual" <?= (($_POST['transmission'] ?? '') === 'Manual') ? 'selected' : '' ?>>Manual</option>
        <option value="Automatic" <?= (($_POST['transmission'] ?? '') === 'Automatic') ? 'selected' : '' ?>>Automatic</option>
      </select>

      <label for="availability">Availability</label>
      <select id="availability" name="availability" required>
        <option value="">Select Availability</option>
        <option value="Available" <?= (($_POST['availability'] ?? '') === 'Available') ? 'selected' : '' ?>>Available</option>
        <option value="Rented" <?= (($_POST['availability'] ?? '') === 'Rented') ? 'selected' : '' ?>>Rented</option>
      </select>

      <label for="car_image">Car Image</label>
      <input type="file" id="car_image" name="car_image" accept="image/*" required>

      <button type="submit">Add Car</button>
    </form>
  </div>
</body>
</html>





