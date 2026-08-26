<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? $action;
}

try {
    if ($action === 'mark_read') {
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE messages SET status = 'read' WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        }
    } elseif ($action === 'delete') {
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        }
    } else {
        // Default: Get all messages
        $query = "SELECT * FROM messages ORDER BY id DESC";
        $result = $conn->query($query);
        $messages = [];
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $messages[] = $row;
            }
            echo json_encode(['success' => true, 'messages' => $messages]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        }
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
}
?>
