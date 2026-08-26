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
    $user_id = $_SESSION['user_id'];

    if ($booking_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'رقم الحجز غير صالح']);
        exit;
    }

    // Verify booking belongs to user
    $verify_stmt = $conn->prepare("SELECT status FROM bookings WHERE booking_Id = ? AND user_Id = ?");
    $verify_stmt->bind_param("ii", $booking_id, $user_id);
    $verify_stmt->execute();
    $result = $verify_stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'الحجز غير موجود أو لا تملك صلاحية حذفه']);
        exit;
    }

    $booking = $result->fetch_assoc();
    
    // Only allow deletion if the booking is closed/rejected/cancelled/completed
    if ($booking['status'] === 'مؤكد' || $booking['status'] === 'قيد الانتظار') {
        echo json_encode(['success' => false, 'message' => 'لا يمكنك حذف حجز نشط أو قيد الانتظار']);
        exit;
    }

    // Start transaction to safely delete related records
    $conn->begin_transaction();

    try {
        // Delete related ratings
        $del_ratings = $conn->prepare("DELETE FROM ratings WHERE booking_Id = ?");
        $del_ratings->bind_param("i", $booking_id);
        $del_ratings->execute();

        // Delete related payments
        $del_payments = $conn->prepare("DELETE FROM payments WHERE booking_Id = ?");
        $del_payments->bind_param("i", $booking_id);
        $del_payments->execute();

        // Delete the booking itself
        $del_booking = $conn->prepare("DELETE FROM bookings WHERE booking_Id = ? AND user_Id = ?");
        $del_booking->bind_param("ii", $booking_id, $user_id);
        $del_booking->execute();

        $conn->commit();
        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء محاولة حذف الحجز']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
