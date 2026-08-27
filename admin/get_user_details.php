<?php
include '../config/db.php';

header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = isset($_GET['query']) ? $_GET['query'] : '';

if ($id > 0) {
    $stmt = $conn->prepare("SELECT Id, full_name, user_name, email, phone_number, created_at, updated_at FROM users WHERE Id = ?");
    $stmt->bind_param("i", $id);
} else if (!empty($query)) {
    $stmt = $conn->prepare("SELECT Id, full_name, user_name, email, phone_number, created_at, updated_at FROM users WHERE user_name LIKE ? OR full_name LIKE ? OR Id = ?");
    $search = "%$query%";
    $stmt->bind_param("ssi", $search, $search, $query);
} else {
    echo json_encode(['success' => false, 'message' => 'No ID or query provided']);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo json_encode(['success' => true, 'user' => $user]);
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}
