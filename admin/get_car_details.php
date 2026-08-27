<?php
include '../config/db.php';

header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = isset($_GET['query']) ? $_GET['query'] : '';

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM cars WHERE car_Id = ?");
    $stmt->bind_param("i", $id);
} else if (!empty($query)) {
    $stmt = $conn->prepare("SELECT * FROM cars WHERE car_name LIKE ? OR plate_number LIKE ? OR car_Id = ?");
    $search = "%$query%";
    $stmt->bind_param("ssi", $search, $search, $query);
} else {
    echo json_encode(['success' => false, 'message' => 'No ID or query provided']);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();

if ($car) {
    if (isset($car['car_img'])) {
        unset($car['car_img']); // Prevent JSON encoding failure due to binary BLOB data
    }
    echo json_encode(['success' => true, 'car' => $car]);
} else {
    echo json_encode(['success' => false, 'message' => 'Car not found']);
}
