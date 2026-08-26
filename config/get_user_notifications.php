<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح لك بالوصول. يرجى تسجيل الدخول أولاً.']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$action = $_GET['action'] ?? 'fetch';

if ($action === 'fetch') {
    $stmt = $conn->prepare("SELECT * FROM user_notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $notifications = [];
    $unreadCount = 0;
    
    while ($row = $result->fetch_assoc()) {
        $is_unread = ($row['is_read'] == 0);
        if ($is_unread) $unreadCount++;
        
        $notifications[] = [
            'id' => intval($row['id']),
            'title' => $row['title'],
            'message' => $row['message'],
            'is_read' => intval($row['is_read']),
            'created_at' => $row['created_at']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'notifications' => $notifications,
        'unreadCount' => $unreadCount
    ]);
} elseif ($action === 'mark_read') {
    $notif_id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : null;
    
    if ($notif_id) {
        $stmt = $conn->prepare("UPDATE user_notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $notif_id, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE user_notifications SET is_read = 1 WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في تحديث حالة الإشعار.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'إجراء غير معروف.']);
}
?>
