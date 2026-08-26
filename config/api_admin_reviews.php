<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'get') {
    $query = "
        SELECT r.id, r.booking_Id, r.car_Id, r.cust_name, r.rating, r.review_text, r.admin_reply, r.created_at, c.car_name 
        FROM ratings r
        JOIN cars c ON r.car_Id = c.car_Id
        ORDER BY r.created_at DESC
    ";
    $result = $conn->query($query);
    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
    echo json_encode(['success' => true, 'reviews' => $reviews]);
} elseif ($action == 'reply') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $reply = isset($_POST['reply']) ? $_POST['reply'] : '';
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE ratings SET admin_reply = ? WHERE id = ?");
    $stmt->bind_param("si", $reply, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error saving reply']);
    }
} elseif ($action == 'delete') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        exit;
    }
    
    $stmt = $conn->prepare("DELETE FROM ratings WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting review']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
