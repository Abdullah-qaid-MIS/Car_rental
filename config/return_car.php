<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$car_Id = $_POST['car_Id'] ?? null;
$booking_Id = $_POST['booking_Id'] ?? null;

if (!$car_Id || !$booking_Id) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters.']);
    exit();
}

$car_Id = intval($car_Id);
$booking_Id = intval($booking_Id);

// Update car status
$updateCar = $conn->query("UPDATE cars SET status = 'متاح' WHERE car_Id = $car_Id");

// Update booking status
$updateBooking = $conn->query("UPDATE bookings SET status = 'مكتمل' WHERE booking_Id = $booking_Id");

if ($updateCar && $updateBooking) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update database.']);
}
?>
