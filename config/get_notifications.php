<?php
include 'db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'fetch';

if ($action === 'fetch') {
    $stmt = $conn->prepare("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 10");
    $stmt->execute();
    $result = $stmt->get_result();
    $notifications = [];
    $unreadCount = 0;

    while ($row = $result->fetch_assoc()) {
        // Map database fields to what the frontend expects or handle them directly
        $is_unread = ($row['is_read'] == 0);
        if ($is_unread) $unreadCount++;
        
        $notifications[] = [
            'id' => $row['id'],
            'message' => $row['title'] . ($row['message'] ? ": " . $row['message'] : ""),
            'status' => $is_unread ? 'unread' : 'read',
            'created_at' => $row['created_at']
        ];
    }

    echo json_encode([
        'success' => true,
        'notifications' => $notifications,
        'unreadCount' => $unreadCount
    ]);
} elseif ($action === 'mark_read') {
    $conn->query("UPDATE notifications SET is_read = 1");
    echo json_encode(['success' => true]);
} elseif ($action === 'add') {
    $title = $_GET['title'] ?? 'تنبيه جديد';
    $msg = $_GET['msg'] ?? 'رسالة تنبيه في النظام';
    $stmt = $conn->prepare("INSERT INTO notifications (title, message, is_read) VALUES (?, ?, 0)");
    $stmt->bind_param("ss", $title, $msg);
    $stmt->execute();
    echo json_encode(['success' => true]);
}
?>
