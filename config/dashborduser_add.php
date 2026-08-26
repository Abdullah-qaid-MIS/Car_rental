<?php
session_start();
include 'db.php';

// Verify session/authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: ../admin/login.html");
    exit();
}

// Handle GET request - Redirect to the modern HTML view
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/dashborduser_add.html");
    exit();
}

// Handle POST request - Data insertion
$full_name = !empty($_POST['full_name']) ? $_POST['full_name'] : NULL;
$user_name = $_POST['user_name'] ?? '';
$email = !empty($_POST['email']) ? $_POST['email'] : NULL;
$phone = !empty($_POST['phone']) ? $_POST['phone'] : NULL;
$password = $_POST['password'] ?? '';
$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;
$selected_role = isset($_POST['role_id']) ? intval($_POST['role_id']) : 1;

// Image handling
$image = null;
if (isset($_FILES['user_img']) && $_FILES['user_img']['error'] === UPLOAD_ERR_OK) {
    $image = file_get_contents($_FILES['user_img']['tmp_name']);
}

$conn->begin_transaction();
try {
    $stmt = $conn->prepare("INSERT INTO users (full_name, user_name, email, phone_number, password_hash, user_Img, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $null = NULL;
    $stmt->bind_param("sssssbi", $full_name, $user_name, $email, $phone, $password, $null, $is_active);
    
    if ($image !== null) {
        $stmt->send_long_data(5, $image);
    }

    if ($stmt->execute()) {
        $new_user_id = $conn->insert_id;
        
        // Add Role mapping
        $stmt_role = $conn->prepare("INSERT INTO role_user (user_Id, role_Id) VALUES (?, ?)");
        $stmt_role->bind_param("ii", $new_user_id, $selected_role);
        $stmt_role->execute();

        // If the role is 2 (visitor), insert into visitors table as well
        if ($selected_role == 2) {
            $stmt_v = $conn->prepare("INSERT INTO visitors (Id, full_name, user_name, email, phone_number, password_hash) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt_v->bind_param("isssss", $new_user_id, $full_name, $user_name, $email, $phone, $password);
            $stmt_v->execute();
        }
        
        $conn->commit();
        header("Location: dashborduser.php?msg=success");
        exit();
    } else {
        throw new Exception($conn->error, $conn->errno);
    }
} catch (Exception $e) {
    $conn->rollback();
    if ($e->getCode() == 1062) {
        header("Location: ../admin/dashborduser_add.html?msg=duplicate");
    } else {
        header("Location: ../admin/dashborduser_add.html?msg=error");
    }
    exit();
}
?>
