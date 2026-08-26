<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

try {
    $query = "
        SELECT u.*, ru.role_Id, r.label as role_label
        FROM users u
        LEFT JOIN role_user ru ON u.Id = ru.user_Id
        LEFT JOIN roles r ON ru.role_Id = r.Id
        WHERE ru.role_Id != 2 OR ru.role_Id IS NULL
        ORDER BY u.Id DESC
    ";
    $result = $conn->query($query);
    $users = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if (!empty($row['user_Img'])) {
                $row['user_Img_base64'] = 'data:image/jpeg;base64,' . base64_encode($row['user_Img']);
            } else {
                $row['user_Img_base64'] = 'https://ui-avatars.com/api/?name=' . urlencode($row['full_name']) . '&background=01d28e&color=fff';
            }
            unset($row['user_Img']); // Unset the binary image to prevent JSON failure
            $users[] = $row;
        }
        $user_id = $_SESSION['user_id'];
        $user_res = $conn->query("SELECT * FROM users WHERE Id = $user_id");
        $user_data = $user_res->fetch_assoc();
        $perms = [
            'users_edit' => $user_data['users_edit'] ?? 1,
            'users_delete' => $user_data['users_delete'] ?? 1
        ];

        echo json_encode(['success' => true, 'users' => $users, 'perms' => $perms]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
}
?>
