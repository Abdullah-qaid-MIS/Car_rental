<?php
include '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_Id = $_POST['car_Id'];
    $car_name = $_POST['car_name'];
    $brand = $_POST['brand'];
    $car_model = $_POST['car_model'];
    $car_year = $_POST['car_year'];
    $color = $_POST['color'];
    $Price = $_POST['Price'];
    $plate_number = $_POST['plate_number'];
    $fuel_type = $_POST['fuel_type'];
    $seats = $_POST['seats'];
    $transmission = $_POST['transmission'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $status = $_POST['status'];
    $description = $_POST['description'];

    $image_sql = "";
    $image_data = null;

    if (isset($_FILES['car_img']) && $_FILES['car_img']['error'] === UPLOAD_ERR_OK) {
        $image_data = file_get_contents($_FILES['car_img']['tmp_name']);
        $image_sql = ", car_img = ?";
    }

    $sql = "UPDATE cars SET 
            car_name = ?, 
            brand = ?, 
            car_model = ?, 
            car_year = ?, 
            color = ?, 
            Price = ?, 
            plate_number = ?, 
            fuel_type = ?, 
            seats = ?, 
            transmission = ?, 
            quantity = ?,
            status = ?, 
            description = ? 
            $image_sql 
            WHERE car_Id = ?";

    $stmt = $conn->prepare($sql);

    if ($image_sql !== "") {
        $stmt->bind_param("sssssdssisisssi", $car_name, $brand, $car_model, $car_year, $color, $Price, $plate_number, $fuel_type, $seats, $transmission, $quantity, $status, $description, $image_data, $car_Id);
    } else {
        $stmt->bind_param("sssssdssisissi", $car_name, $brand, $car_model, $car_year, $color, $Price, $plate_number, $fuel_type, $seats, $transmission, $quantity, $status, $description, $car_Id);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث بيانات السيارة بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ أثناء التحديث: ' . $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'طلب غير صالح']);
}
