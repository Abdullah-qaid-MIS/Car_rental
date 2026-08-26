<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'يجب تسجيل الدخول أولاً']);
        exit;
    }

    $booking_id = $_POST['booking_id'];
    $user_id = $_SESSION['user_id'];

    // 1. تحقق من أن الحجز يخص المستخدم وحالته "قيد الانتظار"
    $checkStmt = $conn->prepare("SELECT car_Id, status FROM bookings WHERE booking_Id = ? AND user_Id = ?");
    $checkStmt->bind_param("ii", $booking_id, $user_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'لم يتم العثور على الحجز أو لا تملك صلاحية إلغائه']);
        exit;
    }

    $booking = $result->fetch_assoc();
    
    if ($booking['status'] !== 'قيد الانتظار' && !empty($booking['status'])) {
        echo json_encode(['success' => false, 'message' => 'لا يمكن إلغاء الحجز بعد تأكيده أو رفضه']);
        exit;
    }

    $car_id = $booking['car_Id'];

    // 2. تحديث حالة الحجز إلى "ملغي"
    $updateBooking = $conn->prepare("UPDATE bookings SET status = 'ملغي' WHERE booking_Id = ?");
    $updateBooking->bind_param("i", $booking_id);

    if ($updateBooking->execute()) {
        // 3. إعادة السيارة للمخزون (زيادة الكمية)
        $updateCar = $conn->prepare("UPDATE cars SET quantity = quantity + 1 WHERE car_Id = ?");
        $updateCar->bind_param("i", $car_id);
        $updateCar->execute();

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء إلغاء الحجز']);
    }
}
?>
