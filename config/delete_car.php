<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM cars WHERE car_Id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: editcar.php?msg=deleted");
    } else {
        header("Location: editcar.php?msg=error");
    }
    exit();
}
?>
