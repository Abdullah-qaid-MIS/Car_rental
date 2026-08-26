<?php
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['fullname'] ?? '';
    $user_name = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Hash the password for security
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Start transaction
    $conn->begin_transaction();

    try {
        // 1. Check if username already exists in USERS or VISITORS table to prevent conflicts
        $check_u = $conn->prepare("SELECT Id FROM users WHERE user_name = ?");
        $check_u->bind_param("s", $user_name);
        $check_u->execute();
        if ($check_u->get_result()->num_rows > 0) {
            throw new Exception("اسم المستخدم غير متاح.");
        }

        $check_v = $conn->prepare("SELECT Id FROM visitors WHERE user_name = ?");
        $check_v->bind_param("s", $user_name);
        $check_v->execute();
        if ($check_v->get_result()->num_rows > 0) {
            throw new Exception("اسم المستخدم موجود مسبقاً");
        }

        // 2. Insert ONLY into Dedicated VISITORS Table
        $stmt_v = $conn->prepare("INSERT INTO visitors (full_name, user_name, email, phone_number, password_hash) VALUES (?, ?, ?, ?, ?)");
        $stmt_v->bind_param("sssss", $full_name, $user_name, $email, $phone, $password_hash);
        $stmt_v->execute();

        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'تم إنشاء حساب الزائر بنجاح في الجدول الخاص للزوار']);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
