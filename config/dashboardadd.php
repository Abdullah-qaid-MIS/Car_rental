<?php
session_start();
include 'db.php';

// Verify session/authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: ../admin/login.html");
    exit();
}

// If not a POST request, redirect directly to the beautiful new HTML interface
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/dashboardadd.html");
    exit();
}

// Handle POST data insertion
$name = $_POST['car_name'] ?? '';
$brand = $_POST['brand'] ?? '';
$model = $_POST['car_model'] ?? '';
$color = $_POST['color'] ?? '';
$price = $_POST['price'] ?? 0;
$year = $_POST['car_year'] ?? 0;
$fuel = $_POST['fuel_type'] ?? '';
$plate = $_POST['plate_number'] ?? '';
$status = $_POST['status'] ?? 'متاح';
$desc = $_POST['description'] ?? '';
$quantity = $_POST['quantity'] ?? 1;
$seats = $_POST['seats'] ?? 4;
$transmission = $_POST['transmission'] ?? 'أوتوماتيك';

$image = null;
if (isset($_FILES['car_img']) && $_FILES['car_img']['error'] === UPLOAD_ERR_OK) {
    $image = file_get_contents($_FILES['car_img']['tmp_name']);
}

try {
    $stmt = $conn->prepare("INSERT INTO cars (car_name, brand, car_model, color, Price, car_year, fuel_type, plate_number, status, description, car_img, quantity, seats, transmission) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $null = NULL;
    $stmt->bind_param("ssssisssssbiis", $name, $brand, $model, $color, $price, $year, $fuel, $plate, $status, $desc, $null, $quantity, $seats, $transmission);

    if ($image !== null) {
        $stmt->send_long_data(10, $image);
    }

    if ($stmt->execute()) {
        // Redirect directly to modern list page with success message
        header("Location: editcar.php?msg=success");
        exit();
    } else {
        header("Location: ../admin/dashboardadd.html?msg=error");
        exit();
    }
} catch (Exception $e) {
    header("Location: ../admin/dashboardadd.html?msg=error");
    exit();
}
?>
