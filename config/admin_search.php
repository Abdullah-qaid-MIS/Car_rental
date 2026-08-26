<?php
require_once 'db.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';

if (strlen($query) < 2) {
    echo json_encode(['success' => true, 'results' => []]);
    exit;
}

$results = [
    'cars' => [],
    'users' => [],
    'bookings' => []
];

$searchTerm = "%$query%";

// 1. Search Cars
$stmt = $conn->prepare("SELECT car_Id, car_name, brand, car_model FROM cars WHERE car_name LIKE ? OR brand LIKE ? OR car_model LIKE ? LIMIT 5");
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $results['cars'][] = [
        'id' => $row['car_Id'],
        'title' => $row['car_name'],
        'subtitle' => $row['brand'] . " " . $row['car_model'],
        'url' => "editcar.php?id=" . $row['car_Id']
    ];
}

// 2. Search Users
$stmt = $conn->prepare("SELECT Id, full_name, user_name, email FROM users WHERE full_name LIKE ? OR user_name LIKE ? OR email LIKE ? LIMIT 5");
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $results['users'][] = [
        'id' => $row['Id'],
        'title' => $row['full_name'],
        'subtitle' => "@" . $row['user_name'] . " | " . $row['email'],
        'url' => "edituser.php?id=" . $row['Id']
    ];
}

// 3. Search Bookings
$stmt = $conn->prepare("SELECT booking_Id, cust_name, start_date FROM bookings WHERE cust_name LIKE ? OR CAST(booking_Id AS CHAR) LIKE ? LIMIT 5");
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $results['bookings'][] = [
        'id' => $row['booking_Id'],
        'title' => "حجز: " . $row['cust_name'],
        'subtitle' => "رقم الحجز: " . $row['booking_Id'] . " | تاريخ: " . $row['start_date'],
        'url' => "booking.php?id=" . $row['booking_Id']
    ];
}

echo json_encode([
    'success' => true,
    'results' => $results
]);
