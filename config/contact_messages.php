<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../admin/login.html");
    exit();
}
header("Location: contact_messages.html");
exit();
?>
