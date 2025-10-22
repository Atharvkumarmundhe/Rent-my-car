<?php 
session_start(); 
include('../includes/auth_check.php'); 
include('../includes/header.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About - RentMyCar.io</title>
  <link rel="stylesheet" href="../views/about.css">
</head>
<body>
 <!-- Navigation Bar (Same as welcome.php) -->
  <nav class="navbar">
    <div class="navbar-container">
      <h1 class="logo">RentMyCar.io</h1>
      <ul class="nav-links">
        <li><a href="welcome.php">Home</a></li>
        <li><a href="add_car.php">Add Car</a></li>
        <li><a href="car_list.php">Car List</a></li>
        <li><a href="car_summary.php">Car Summary</a></li>
        <li><a href="about.php" class="active">About</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <!-- About Section -->
  <section class="about-section">
    <h2>About RentMyCar.io</h2>
    <p>
      <strong>RentMyCar.io</strong> is a modern web platform built to simplify and streamline the process of car renting. The platform allows individual car owners to securely list their vehicles for rent, complete with descriptions, pricing, availability, and photos. Users can browse the car listings, view key vehicle details, and manage entries through a user-friendly interface.
    </p>
    <p>
      Designed with usability and reliability in mind, RentMyCar.io uses a secure login system and dynamic content handling to ensure a smooth experience for both renters and car owners. The website follows a responsive, dark-themed aesthetic, enhancing accessibility and providing a professional and sleek look for users on all devices.
    </p>
    <p>
      Features of the system include:
      <ul>
        <li> Adding new car listings with image uploads and dynamic dropdowns.</li>
        <li> Editing and managing car data through a custom dashboard.</li>
        <li> Secure session handling for personalized user experience.</li>
        <li> Organized car summary and deletion functionality.</li>
        <li> Clean UI design with modern animations.</li>
      </ul>
    </p>

    <h2>Meet the Developers</h2>
    <div class="developers">
      <div class="dev">
        <p><strong>Atharvkumar Sanjay Mundhe</strong></p>
        <p>Student ID: 20317461</p>
        <p>
          Atharvkumar is a dedicated Computer Science student passionate about full-stack web development and artificial intelligence. He contributed to the front-end interface, car form structure, session management, and application logic. His commitment to detail and user-centered design helped bring clarity and consistency to the platform.
        </p>
      </div>
      <div class="dev">
        <p><strong>Chukwubuikem U. Nwosu</strong></p>
        <p>Student ID: 20313143</p>
        <p>
          Chukwubuikem played a key role in backend development, database integration, and PHP logic for RentMyCar.io. With a strong understanding of server-side scripting and SQL, he ensured that the system operates efficiently and securely behind the scenes.
        </p>
      </div>
    </div>

    <p class="footer-note">
      RentMyCar.io was developed as part of our academic coursework in the BSc Computer Science program. This project reflects our learning in web technologies, database systems, user experience design, and collaborative development practices.
    </p>
  </section>
</body>
</html>

<?php include('../includes/footer.php'); ?>

