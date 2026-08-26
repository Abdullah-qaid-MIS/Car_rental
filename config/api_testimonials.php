<?php
include 'db.php';
header('Content-Type: application/json');

// Fetch top latest reviews (rating >= 4) with review_text
$query = "
    SELECT r.cust_name, r.rating, r.review_text, r.created_at, c.car_name 
    FROM ratings r
    JOIN cars c ON r.car_Id = c.car_Id
    WHERE r.rating >= 4 AND r.review_text IS NOT NULL AND r.review_text != ''
    ORDER BY r.created_at DESC
    LIMIT 6
";

$result = $conn->query($query);
$testimonials = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $testimonials[] = [
            'name' => htmlspecialchars($row['cust_name']),
            'car' => htmlspecialchars($row['car_name']),
            'rating' => (int)$row['rating'],
            'text' => htmlspecialchars($row['review_text']),
            'date' => date('Y-m-d', strtotime($row['created_at']))
        ];
    }
    echo json_encode(['success' => true, 'testimonials' => $testimonials]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error fetching testimonials']);
}
?>
