<?php
include '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['Id']) ? intval($_POST['Id']) : 0;
    $full_name = isset($_POST['full_name']) ? $_POST['full_name'] : '';
    $user_name = isset($_POST['user_name']) ? $_POST['user_name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone_number = isset($_POST['phone_number']) ? $_POST['phone_number'] : '';
    $is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;
    
    if ($id <= 0 || empty($full_name) || empty($user_name) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'جميع الحقول المطلوبة يجب ملؤها']);
        exit;
    }

    $password_sql = "";
    if (!empty($_POST['password'])) {
        $pass = $_POST['password'];
        $password_sql = ", password_hash = '$pass'";
    }

    $sql = "UPDATE users SET full_name = ?, user_name = ?, email = ?, phone_number = ?, is_active = ? $password_sql WHERE Id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssii", $full_name, $user_name, $email, $phone_number, $is_active, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث بيانات المستخدم بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ أثناء التحديث: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'طلب غير صالح']);
}
