<?php
// Example data for cars (replace with your real data fetching logic)
$cars = [
    [
        'image' => '../car_images/download.jpeg',
        'model' => 'Honda Civic',
        'price' => 20000,
        'year' => 2023,
        'mileage' => 10000
    ],
    [
        'image' => '../car_images/ford.jpeg',
        'model' => 'Toyota Corolla',
        'price' => 18500,
        'year' => 2022,
        'mileage' => 15000
    ],
    [
        'image' => '../car_images/kia sportage.jpeg',
        'model' => 'Ford Mustang',
        'price' => 35000,
        'year' => 2024,
        'mileage' => 5000
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Car List - YourSite</title>
  <style>
    /* Global Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: #121212;
      color: #f0f0f0;
      min-height: 100vh;
    }

     /* --- Navbar --- */
.navbar {
  background-color: #1f1f1f;
  padding: 15px 30px;
  border-bottom: 1px solid #333;
  opacity: 0;
animation: fadeSlideUp 0.7s ease forwards;
animation-delay: 0.1s;

}

.navbar-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  color: #fff;
  font-size: 22px;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 18px;
  transition: color 0.2s;
}

.nav-links li a {
  text-decoration: none;
  color: #ccc;
  font-size: 15px;
  transition: color 0.2s;
}

.nav-links li a:hover,
.nav-links li a.active {
  color: #0a84ff;
}


    /* Car List */
    .car-list {
      max-width: 1000px;
      margin: 40px auto;
      padding: 0 20px;
      animation: fadeSlideUp 0.7s ease forwards;
      animation-delay: 0.2s;
    }

    .car-list h3 {
      font-size: 28px;
      margin-bottom: 25px;
      color: #0a84ff;
      text-align: center;
    }

    .car-card {
      display: flex;
      background-color: #1e1e1e;
      border-radius: 12px;
      box-shadow: 0 0 15px 3px rgba(128, 128, 128, 0.4);
      margin-bottom: 20px;
      padding: 20px;
      align-items: center;
      gap: 20px;
      transition: box-shadow 0.5s ease, transform 0.5s ease;
    }

    .car-card:hover {
      box-shadow: 0 0 25px 6px rgba(10, 132, 255, 0.7);
      transform: translateY(-5px);
    }

    .car-image {
      width: 150px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
      flex-shrink: 0;
      box-shadow: 0 0 10px rgba(10, 132, 255, 0.5);
    }

    .car-details {
      flex-grow: 1;
      color: #ccc;
    }

    .car-details h4 {
      margin-bottom: 8px;
      font-size: 20px;
      color: white;
    }

    .car-details p {
      font-size: 14px;
      margin-bottom: 4px;
    }

    .car-actions {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .delete-btn, .edit-btn {
      background-color: #0a84ff;
      border: none;
      color: white;
      padding: 10px 18px;
      font-size: 14px;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      width: 100px;
      text-align: center;
    }

    .delete-btn:hover {
      background-color: #d11a2a;
    }

    .edit-btn:hover {
      background-color: #006cd1;
    }

    @keyframes fadeSlideUp {
      0% {
        opacity: 0;
        transform: translateY(15px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>
 <!-- Navigation Bar (Same as welcome.php) -->
  <nav class="navbar">
    <div class="navbar-container">
      <h1 class="logo">RentMyCar.io</h1>
      <ul class="nav-links">
        <li><a href="welcome.php">Home</a></li>
        <li><a href="add_car.php">Add Car</a></li>
        <li><a href="car_list.php" class="active">Car List</a></li>
        <li><a href="car_summary.php">Car Summary</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <!-- Car List -->
  <section class="car-list">
    <h3>Available Cars</h3>

    <?php foreach ($cars as $car): ?>
      <div class="car-card">
        <img src="<?php echo htmlspecialchars($car['image']); ?>" alt="<?php echo htmlspecialchars($car['model']); ?>" class="car-image" />
        <div class="car-details">
          <h4><?php echo htmlspecialchars($car['model']); ?></h4>
          <p>Price: $<?php echo number_format($car['price']); ?></p>
          <p>Year: <?php echo htmlspecialchars($car['year']); ?> | Mileage: <?php echo number_format($car['mileage']); ?> km</p>
        </div>
        <div class="car-actions">
          <form method="POST" action="deletecar.php">
            <input type="hidden" name="car_model" value="<?php echo htmlspecialchars($car['model']); ?>">
            <button type="submit" class="delete-btn">Delete</button>
          </form>
          <button class="edit-btn">Edit</button>
        </div>
      </div>
    <?php endforeach; ?>
  </section>
</body>
</html>