<?php
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    if (empty($name) || empty($message)) {
        echo json_encode(['success' => false, 'error' => 'Missing fields']);
        exit;
    }

    $title = "رسالة تواصل جديدة من: " . $name;
    $full_message = "البريد الإلكتروني: $email\nالرسالة: $message";
    $type = "contact";

    $conn->begin_transaction();
    try {
        // 1. Insert into notifications
        $stmt_notif = $conn->prepare("INSERT INTO notifications (title, message, type, is_read) VALUES (?, ?, ?, 0)");
        $stmt_notif->bind_param("sss", $title, $full_message, $type);
        $stmt_notif->execute();

        // 2. Insert into messages
        $stmt_msg = $conn->prepare("INSERT INTO messages (full_name, email, message, status) VALUES (?, ?, ?, 'new')");
        $stmt_msg->bind_param("sss", $name, $email, $message);
        $stmt_msg->execute();

        $conn->commit();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>
