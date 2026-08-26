<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح لك بالوصول. يرجى تسجيل الدخول.']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Check if the user is a visitor (role_id = 2) to load from the separate visitors table
    $is_visitor = (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 2);

    if ($is_visitor) {
        $stmt = $conn->prepare("SELECT Id, full_name, user_name, email, phone_number, user_Img FROM visitors WHERE Id = ?");
    } else {
        $stmt = $conn->prepare("SELECT Id, full_name, user_name, email, phone_number, user_Img FROM users WHERE Id = ?");
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $img_base64 = null;
        if (!empty($row['user_Img'])) {
            $img_base64 = 'data:image/jpeg;base64,' . base64_encode($row['user_Img']);
        } else {
            $img_base64 = 'https://ui-avatars.com/api/?name=' . urlencode($row['full_name']) . '&background=01d28e&color=fff';
        }

        echo json_encode([
            'success' => true,
            'full_name' => $row['full_name'],
            'user_name' => $row['user_name'],
            'email' => $row['email'],
            'phone_number' => $row['phone_number'],
            'user_Img' => $img_base64
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'المستخدم غير موجود في النظام.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ أثناء جلب البيانات: ' . $e->getMessage()]);
}
?>
