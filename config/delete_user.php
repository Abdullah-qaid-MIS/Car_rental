<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // منع حذف المدير الرئيسي (اختياري)
    if ($id === 1) {
        die("لا يمكن حذف المدير الرئيسي للنظام.");
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE Id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: edituser.php?msg=deleted");
    } else {
        echo "خطأ أثناء الحذف: " . $conn->error;
    }
}
?>
