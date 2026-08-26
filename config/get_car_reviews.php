<?php
include 'db.php';
header('Content-Type: application/json');

$car_id = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;

if ($car_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
    exit;
}

$query = "
    SELECT rating, review_text, admin_reply, DATE(created_at) as created_date, cust_name 
    FROM ratings 
    WHERE car_Id = ? AND rating > 0
    ORDER BY created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();

$reviews = [];
while ($row = $result->fetch_assoc()) {
    $reviews[] = [
        'rating' => (int)$row['rating'],
        'review_text' => $row['review_text'] ? htmlspecialchars($row['review_text']) : '',
        'admin_reply' => $row['admin_reply'] ? htmlspecialchars($row['admin_reply']) : '',
        'user_name' => $row['cust_name'] ? htmlspecialchars($row['cust_name']) : 'زائر',
        'date' => isset($row['created_date']) ? $row['created_date'] : ''
    ];
}

echo json_encode(['success' => true, 'reviews' => $reviews]);
?>
