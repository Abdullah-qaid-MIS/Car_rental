<?php
include 'db.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['perms'])) {
    $user_id = intval($_POST['id']);
    
    if ($user_id == 1) {
        echo json_encode(['status' => 'error', 'message' => 'لا يمكن تعديل صلاحيات المدير']);
        exit();
    }

    $perms = $_POST['perms'];

    $allowed_columns = [
        'cars_view', 'cars_add', 'cars_edit', 'cars_delete',
        'bookings_view', 'bookings_add', 'bookings_edit', 'bookings_delete',
        'users_view', 'users_add', 'users_edit', 'users_delete',
        'visitors_view', 'visitors_delete',
        'reports_view', 'can_view',
        'messages_view', 'search_view', 'notifications_view',
        'permissions_view'
    ];

    $updates = [];
    foreach ($perms as $col => $val) {
        if (in_array($col, $allowed_columns)) {
            $val = intval($val);
            $updates[] = "`$col` = $val";
        }
    }

    if (!empty($updates)) {
        $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE Id = $user_id";
        if ($conn->query($sql)) {
            echo json_encode([
                'status' => 'success', 
                'message' => 'Permissions updated successfully',
                'user_id' => $user_id
            ]);
        } else {
            echo json_encode([
                'status' => 'error', 
                'message' => 'Database error: ' . $conn->error,
                'query' => $sql
            ]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No valid permissions provided to update.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request data or missing ID/Permissions.']);
}
?>
