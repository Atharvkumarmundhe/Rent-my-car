<?php
// Example cars data, replace with DB fetch
$cars = [
  ['id'=>1, 'image'=>'../car_images/download.jpeg', 'model'=>'Honda Civic', 'price'=>50, 'year'=>2023, 'mileage'=>10000],
  ['id'=>2, 'image'=>'../car_images/ford.jpeg', 'model'=>'Toyota Corolla', 'price'=>45, 'year'=>2022, 'mileage'=>15000],
  ['id'=>3, 'image'=>'../car_images/kia sportage.jpeg', 'model'=>'Ford Mustang', 'price'=>70, 'year'=>2024, 'mileage'=>5000],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Rent Cars - RentMyCar.io</title>
<link rel="stylesheet" href="car_summary.css" />
</head>
<body>

<nav class="navbar">
  <div class="navbar-container">
    <h1 class="logo">RentMyCar.io</h1>
    <ul class="nav-links">
      <li><a href="welcome.php">Home</a></li>
      <li><a href="add_car.php">Add Car</a></li>
      <li><a href="car_list.php">Car List</a></li>
      <li><a href="car_summary.php" class="active">Car Summary</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </div>
</nav>

<div class="summary-container">
  <h2>Rent Your Car </h2>

  <?php foreach ($cars as $car): ?>
    <form method="post" action="process_rental.php" class="car-card">
      <img src="<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['model']) ?>" class="car-image" />
      <div class="car-info">
        <h3><?= htmlspecialchars($car['model']) ?></h3>
        <p>Year: <?= htmlspecialchars($car['year']) ?></p>
        <p>Mileage: <?= number_format($car['mileage']) ?> km</p>
        <p>Price per day: $<?= number_format($car['price'], 2) ?></p>

        <label for="duration_<?= $car['id'] ?>">Rent for:</label>
        <input type="number" name="duration" id="duration_<?= $car['id'] ?>" min="1" value="1" required />
        <select name="duration_type" required>
          <option value="day">Day(s)</option>
          <option value="week">Week(s)</option>
        </select>

        <input type="hidden" name="car_id" value="<?= $car['id'] ?>" />
        <button type="submit" class="rent-btn">Rent Now</button>
      </div>
    </form>
  <?php endforeach; ?>
</div>

</body>
</html>