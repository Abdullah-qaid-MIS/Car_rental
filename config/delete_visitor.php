<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Start transaction to delete from both tables
    $conn->begin_transaction();

    try {
        // 1. Delete from VISITORS table
        $stmt1 = $conn->prepare("DELETE FROM visitors WHERE Id = ?");
        $stmt1->bind_param("i", $id);
        $stmt1->execute();

        // 2. Delete from USERS table (unified account)
        $stmt2 = $conn->prepare("DELETE FROM users WHERE Id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();

        // 3. Delete roles associated
        $stmt3 = $conn->prepare("DELETE FROM role_user WHERE user_Id = ?");
        $stmt3->bind_param("i", $id);
        $stmt3->execute();

        $conn->commit();
        header("Location: visitors_list.php?msg=deleted");
    } catch (Exception $e) {
        $conn->rollback();
        echo "خطأ أثناء حذف الزائر: " . $e->getMessage();
    }
} else {
    header("Location: visitors_list.php");
}
?>
