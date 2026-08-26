<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    // 1. Try to find in internal USERS table (Admins/Staff only, excluding visitor role 2)
    $stmt = $conn->prepare("
        SELECT u.*, ru.role_Id 
        FROM users u 
        LEFT JOIN role_user ru ON u.Id = ru.user_Id 
        WHERE u.user_name = ? AND (ru.role_Id != 2 OR ru.role_Id IS NULL)
    ");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $userData = $result->fetch_assoc();
        if ($pass === $userData['password_hash'] || password_verify($pass, $userData['password_hash'])) {
            if (isset($userData['is_active']) && $userData['is_active'] == 0) {
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'عفواً، لا يمكنك الدخول لأن هذا الحساب "معطل" حالياً! يرجى التواصل مع إدارة النظام لإعادة تفعيله.'
                ]);
                exit;
            }

            $_SESSION['user_id'] = $userData['Id'];
            $_SESSION['full_name'] = $userData['full_name'];
            $_SESSION['role_id'] = $userData['role_Id'];
            $_SESSION['user_type'] = 'internal';
            
            echo json_encode([
                'status' => 'success', 
                'message' => 'تم تسجيل الدخول كمسؤول/موظف',
                'role_id' => $userData['role_Id']
            ]);
            exit;
        }
    }

    // 2. If not found or internal login failed, try VISITORS table
    $stmt_visitor = $conn->prepare("
        SELECT v.*, u.is_active 
        FROM visitors v 
        LEFT JOIN users u ON v.user_name = u.user_name 
        WHERE v.user_name = ?
    ");
    $stmt_visitor->bind_param("s", $user);
    $stmt_visitor->execute();
    $res_visitor = $stmt_visitor->get_result();

    if ($res_visitor->num_rows === 1) {
        $visitorData = $res_visitor->fetch_assoc();
        if (password_verify($pass, $visitorData['password_hash']) || $pass === $visitorData['password_hash']) {
            if (isset($visitorData['is_active']) && $visitorData['is_active'] == 0) {
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'عفواً، لا يمكنك الدخول لأن هذا الحساب "معطل" حالياً! يرجى التواصل مع إدارة النظام لإعادة تفعيله.'
                ]);
                exit;
            }

            $_SESSION['user_id'] = $visitorData['Id'];
            $_SESSION['full_name'] = $visitorData['full_name'];
            $_SESSION['role_id'] = 2; // Fixed role for visitors
            $_SESSION['user_type'] = 'visitor';

            echo json_encode([
                'status' => 'success', 
                'message' => 'تم تسجيل الدخول كزائر',
                'role_id' => 2
            ]);
            exit;
        }
    }

    // If reached here, login failed
    echo json_encode(['status' => 'error', 'message' => 'اسم المستخدم أو كلمة المرور غير صحيحة']);

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
