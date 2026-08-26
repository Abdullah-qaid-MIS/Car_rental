<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get User's Bookings
$query = "
    SELECT b.booking_Id, b.car_Id, b.start_date, b.start_time, b.end_date, b.end_time, b.total_price, b.status, r.rating, r.review_text,
           c.car_name, c.brand, c.car_model, c.Price
    FROM bookings b
    JOIN cars c ON b.car_Id = c.car_Id
    LEFT JOIN ratings r ON b.booking_Id = r.booking_Id
    WHERE b.user_Id = ?
    ORDER BY b.booking_Id DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

echo json_encode(['success' => true, 'bookings' => $bookings]);
?>
