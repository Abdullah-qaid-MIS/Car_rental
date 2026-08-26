<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../admin/login.html");
    exit();
}
header("Location: editcar.html" . (empty($_SERVER['QUERY_STRING']) ? "" : "?" . $_SERVER['QUERY_STRING']));
exit();
?>
