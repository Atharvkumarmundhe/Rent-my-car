<?php
session_start();
require '../includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    // Get values from form
    $make = $_POST['vehicle_make'];
    $model = $_POST['vehicle_model'];
    $year = $_POST['year'];
    $price = $_POST['price_per_day'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    // Default filler data (adjust as needed)
    $bodytype = 'SUV';
    $fuel_type = 'Petrol';
    $mileage = '5000';
    $num_doors = 4;
    $video_url = ""; // Keep it as empty string to avoid NULL issues

    // Image upload
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];

    $uploadDir = '../car_images/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imagePath = $uploadDir . basename($imageName);               // Path for moving the file
    $dbPath = 'car_images/' . basename($imageName);               // Relative path stored in DB

    if (move_uploaded_file($imageTmp, $imagePath)) {
        // Insert into vehicle_details table
        $sql = "INSERT INTO vehicle_details (
                    user_id, vehicle_make, vehicle_model, vehicle_bodytype, 
                    fuel_type, mileage, price_per_day, location, year, 
                    num_doors, video_url, image_url, description
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "isssssssisiss",
            $user_id, $make, $model, $bodytype, $fuel_type,
            $mileage, $price, $location, $year,
            $num_doors, $video_url, $dbPath, $description
        );

        if ($stmt->execute()) {
            header("Location: add_car.php?success=1");
            exit();
        } else {
            header("Location: add_car.php?error=Database error");
            exit();
        }
    } else {
        // Optional debug info for troubleshooting:
        // echo "<pre>"; print_r($_FILES['image']); echo "</pre>";
        header("Location: add_car.php?error=Image upload failed");
        exit();
    }
}
?>
