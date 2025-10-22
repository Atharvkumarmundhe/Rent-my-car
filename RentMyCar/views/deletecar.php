<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carModel = $_POST['car_model'];
    // Write your delete logic here using the model or ID
    echo "Deleted car: " . htmlspecialchars($carModel);
    // Redirect or show message
}
?>
