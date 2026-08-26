<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح لك بالوصول. يرجى تسجيل الدخول.']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if the current user is a visitor (role_id = 2)
$is_visitor = (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 2) || (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'visitor');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone_number'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($full_name)) {
        echo json_encode(['success' => false, 'message' => 'الاسم الكامل مطلوب.']);
        exit;
    }

    $conn->begin_transaction();

    try {
        // 1. Check email uniqueness against other users in the respective table
        if (!empty($email)) {
            if ($is_visitor) {
                $stmt_check = $conn->prepare("SELECT Id FROM visitors WHERE email = ? AND Id != ?");
            } else {
                $stmt_check = $conn->prepare("SELECT Id FROM users WHERE email = ? AND Id != ?");
            }
            $stmt_check->bind_param("si", $email, $user_id);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) {
                throw new Exception("البريد الإلكتروني مستخدم بالفعل من قبل حساب آخر.");
            }
        }

        // 2. Check phone uniqueness against other users in the respective table
        if (!empty($phone)) {
            if ($is_visitor) {
                $stmt_check = $conn->prepare("SELECT Id FROM visitors WHERE phone_number = ? AND Id != ?");
            } else {
                $stmt_check = $conn->prepare("SELECT Id FROM users WHERE phone_number = ? AND Id != ?");
            }
            $stmt_check->bind_param("si", $phone, $user_id);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) {
                throw new Exception("رقم الهاتف مستخدم بالفعل من قبل حساب آخر.");
            }
        }

        // 3. Process image upload
        $image = null;
        if (isset($_FILES['user_img']) && $_FILES['user_img']['error'] === UPLOAD_ERR_OK) {
            $image = file_get_contents($_FILES['user_img']['tmp_name']);
        }

        $has_password = !empty($password);
        $has_image = ($image !== null);

        // 4. Update the respective table exclusively
        if ($is_visitor) {
            if (!$has_password && !$has_image) {
                $stmt_v = $conn->prepare("UPDATE visitors SET full_name = ?, email = ?, phone_number = ? WHERE Id = ?");
                $stmt_v->bind_param("sssi", $full_name, $email, $phone, $user_id);
            } elseif ($has_password && !$has_image) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt_v = $conn->prepare("UPDATE visitors SET full_name = ?, email = ?, phone_number = ?, password_hash = ? WHERE Id = ?");
                $stmt_v->bind_param("ssssi", $full_name, $email, $phone, $password_hash, $user_id);
            } elseif (!$has_password && $has_image) {
                $stmt_v = $conn->prepare("UPDATE visitors SET full_name = ?, email = ?, phone_number = ?, user_Img = ? WHERE Id = ?");
                $null = NULL;
                $stmt_v->bind_param("sssbi", $full_name, $email, $phone, $null, $user_id);
                $stmt_v->send_long_data(3, $image);
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt_v = $conn->prepare("UPDATE visitors SET full_name = ?, email = ?, phone_number = ?, password_hash = ?, user_Img = ? WHERE Id = ?");
                $null = NULL;
                $stmt_v->bind_param("ssssbi", $full_name, $email, $phone, $password_hash, $null, $user_id);
                $stmt_v->send_long_data(4, $image);
            }
            $stmt_v->execute();
        } else {
            if (!$has_password && !$has_image) {
                $stmt_u = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone_number = ? WHERE Id = ?");
                $stmt_u->bind_param("sssi", $full_name, $email, $phone, $user_id);
            } elseif ($has_password && !$has_image) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt_u = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone_number = ?, password_hash = ? WHERE Id = ?");
                $stmt_u->bind_param("ssssi", $full_name, $email, $phone, $password_hash, $user_id);
            } elseif (!$has_password && $has_image) {
                $stmt_u = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone_number = ?, user_Img = ? WHERE Id = ?");
                $null = NULL;
                $stmt_u->bind_param("sssbi", $full_name, $email, $phone, $null, $user_id);
                $stmt_u->send_long_data(3, $image);
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt_u = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone_number = ?, password_hash = ?, user_Img = ? WHERE Id = ?");
                $null = NULL;
                $stmt_u->bind_param("ssssbi", $full_name, $email, $phone, $password_hash, $null, $user_id);
                $stmt_u->send_long_data(4, $image);
            }
            $stmt_u->execute();
        }

        $conn->commit();

        // Update active session full_name
        $_SESSION['full_name'] = $full_name;

        echo json_encode([
            'success' => true,
            'message' => 'تم تحديث الملف الشخصي بنجاح في جدولك الخاص!',
            'full_name' => $full_name
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير صالحة.']);
}
?>
