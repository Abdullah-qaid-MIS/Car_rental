<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $review_text = isset($_POST['review_text']) ? $_POST['review_text'] : '';
    $user_id = $_SESSION['user_id'];

    if ($booking_id <= 0 || $rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
        exit;
    }

    // Verify that the booking belongs to the user and is either expired or completed
    $verify_query = "SELECT status, end_date, end_time, car_Id, cust_name FROM bookings WHERE booking_Id = ? AND user_Id = ?";
    $stmt = $conn->prepare($verify_query);
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'الحجز غير موجود أو لا تملك صلاحية']);
        exit;
    }
    
    $booking = $result->fetch_assoc();
    $endDateTime = strtotime($booking['end_date'] . ' ' . ($booking['end_time'] ? $booking['end_time'] : '23:59:59'));
    
    if ($booking['status'] !== 'مكتمل' && time() < $endDateTime) {
        echo json_encode(['success' => false, 'message' => 'لا يمكنك تقييم السيارة إلا بعد انتهاء أو اكتمال مدة الحجز']);
        exit;
    }

    // Update rating
    $update_query = "INSERT INTO ratings (booking_Id, car_Id, cust_name, rating, review_text) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), review_text = VALUES(review_text)";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("iisis", $booking_id, $booking['car_Id'], $booking['cust_name'], $rating, $review_text);
    
    if ($stmt->execute()) {
        // Change booking status to Completed
        $update_status_query = "UPDATE bookings SET status = 'مكتمل' WHERE booking_Id = ?";
        $stmt_status = $conn->prepare($update_status_query);
        $stmt_status->bind_param("i", $booking_id);
        $stmt_status->execute();
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ في قاعدة البيانات']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
