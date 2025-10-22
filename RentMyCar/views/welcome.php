<?php 
session_start(); 
include('../includes/auth_check.php'); 
include('../includes/header.php'); 
require '../includes/db_connect.php'; // DB connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome - RentMyCar.io</title>
  <link rel="stylesheet" href="../views/welcome.css">
</head>
<body>

  <!-- Navigation -->
  <nav class="navbar">
    <div class="navbar-container">
      <h1 class="logo">RentMyCar.io</h1>
      <ul class="nav-links">
        <li><a href="welcome.php" class="active">Home</a></li>
        <li><a href="add_car.php">Add Car</a></li>
        <li><a href="car_list.php">Car List</a></li>
        <li><a href="car_summary.php">Car Summary</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <!-- Welcome -->
  <section class="hero">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h2>
    <p>You are now logged in to RentMyCar.io</p>
  </section>

  <!-- My Cars Section -->
  <section class="featured">
    <h3>Recent Cars You Have Added</h3>
    <div class="car-grid">
      <?php
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT * FROM vehicle_details WHERE user_id = ? ORDER BY vehicle_id DESC LIMIT 5");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo '<div class="car-card">';
              if (!empty($row['image_url'])) {
                  echo '<img src="' . htmlspecialchars($row['image_url']) . '" alt="Car Image">';
              } else {
                  echo '<img src="https://cdn.pixabay.com/photo/2020/02/02/16/48/kia-4814019_1280.jpg" alt="Default Car">';
              }
              echo '<h4>' . htmlspecialchars($row['vehicle_make']) . ' ' . htmlspecialchars($row['vehicle_model']) . '</h4>';
              echo '<p>' . htmlspecialchars($row['location']) . '</p>';
              echo '<a href="car_summary.php?id=' . $row['vehicle_id'] . '" class="view-btn">View</a>';
              echo '</div>';
          }
        } else {
          // No cars added by user yet — show examples
          $exampleCars = [
            [
              "make" => "Ford",
              "model" => "Explorer",
              "img" => "../car_images/ford.jpeg",
              "location" => "Manchester, UK"
            ],
            [
              "make" => "Kia",
              "model" => "Sportage",
              "img" => "../car_images/kia sportage.jpeg",
              "location" => "London, UK"
            ],
            [
              "make" => "Toyota",
              "model" => "RAV4",
              "img" => "../car_images/download.jpeg",
              "location" => "Leeds, UK"
            ]
          ];
          foreach ($exampleCars as $index => $car) {
            echo '<div class="car-card">';
            echo '<img src="' . $car['img'] . '" alt="Example Car">';
            echo '<h4>' . $car['make'] . ' ' . $car['model'] . '</h4>';
            echo '<p>' . $car['location'] . '</p>';
            echo '<a href="car_summary.php?id=example' . $index . '" class="view-btn">View</a>';
            echo '</div>';
          }
        }
      ?>
    </div>
  </section>

</body>
</html>

<?php include('../includes/footer.php'); ?>
