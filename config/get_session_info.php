<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'loggedIn' => true,
        'name' => $_SESSION['full_name'],
        'role_id' => $_SESSION['role_id'] ?? 2
    ]);
} else {
    echo json_encode(['loggedIn' => false]);
}
?>
