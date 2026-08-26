<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../admin/login.html");
    exit();
}
header("Location: visitors_list.html");
exit();
?>
