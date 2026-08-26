<?php
// config/get_car_image.php
require_once __DIR__ . '/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Set headers to cache the image for 1 day to speed up subsequent loads
    header("Cache-Control: max-age=86400, public");
    
    $query = "SELECT car_img FROM cars WHERE car_Id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($car_img);
        if ($stmt->fetch() && !empty($car_img)) {
            header("Content-Type: image/jpeg");
            echo $car_img;
            $stmt->close();
            exit;
        }
        $stmt->close();
    }
}

// Fallback image if not found
header("Content-Type: image/jpeg");
readfile(__DIR__ . '/../assets/images/car-1.jpg');
?>
