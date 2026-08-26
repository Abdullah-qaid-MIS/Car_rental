<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "car_rental_db";

date_default_timezone_set('Asia/Riyadh');

$conn = new mysqli($host, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>
