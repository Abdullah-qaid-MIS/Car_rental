<?php
include 'db.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $booking_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action === 'confirm') {
        $status = 'مؤكد';
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE booking_Id = ?");
        $stmt->bind_param("si", $status, $booking_id);
        if ($stmt->execute()) {
            $conn->query("UPDATE payments SET status = 'مدفوع' WHERE booking_Id = $booking_id");
            // Set car status to booked
            $conn->query("UPDATE cars SET status = 'محجوز' WHERE car_Id = (SELECT car_Id FROM bookings WHERE booking_Id = $booking_id)");
            
            // Send user notification
            $infoStmt = $conn->prepare("SELECT b.user_Id, b.cust_name, c.car_name FROM bookings b JOIN cars c ON b.car_Id = c.car_Id WHERE b.booking_Id = ?");
            $infoStmt->bind_param("i", $booking_id);
            $infoStmt->execute();
            $infoRes = $infoStmt->get_result()->fetch_assoc();
            if ($infoRes) {
                $client_id = $infoRes['user_Id'];
                $cust_name = $infoRes['cust_name'];
                $car_name = $infoRes['car_name'];
                
                $notifTitle = "تأكيد طلب الحجز";
                $notifMsg = "تهانينا يا " . $cust_name . "! لقد تم تأكيد وقبول طلب حجزك لسيارة " . $car_name . " بنجاح (رقم الحجز: " . $booking_id . "). رحلة سعيدة!";
                
                $notifStmt = $conn->prepare("INSERT INTO user_notifications (user_id, booking_id, title, message, is_read) VALUES (?, ?, ?, ?, 0)");
                $notifStmt->bind_param("iiss", $client_id, $booking_id, $notifTitle, $notifMsg);
                $notifStmt->execute();
            }
            
            header("Location: booking.php?msg=success");
        }
    } elseif ($action === 'reject') {
        $status = 'ملغي';
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE booking_Id = ?");
        $stmt->bind_param("si", $status, $booking_id);
        if ($stmt->execute()) {
            $conn->query("UPDATE payments SET status = 'فشل' WHERE booking_Id = $booking_id");
            // Restores the car to available and increments the quantity
            $conn->query("UPDATE cars SET status = 'متاح', quantity = quantity + 1 WHERE car_Id = (SELECT car_Id FROM bookings WHERE booking_Id = $booking_id)");
            
            // Send user notification (Rejection)
            $infoStmt = $conn->prepare("SELECT b.user_Id, b.cust_name, c.car_name FROM bookings b JOIN cars c ON b.car_Id = c.car_Id WHERE b.booking_Id = ?");
            $infoStmt->bind_param("i", $booking_id);
            $infoStmt->execute();
            $infoRes = $infoStmt->get_result()->fetch_assoc();
            if ($infoRes) {
                $client_id = $infoRes['user_Id'];
                $cust_name = $infoRes['cust_name'];
                $car_name = $infoRes['car_name'];
                
                $notifTitle = "رفض طلب الحجز";
                $notifMsg = "عذراً يا " . $cust_name . "، لقد تم رفض طلب حجزك لسيارة " . $car_name . " (رقم الحجز: " . $booking_id . ") لعدم استيفاء الشروط أو لأسباب أخرى. يرجى التواصل معنا للاستفسار.";
                
                $notifStmt = $conn->prepare("INSERT INTO user_notifications (user_id, booking_id, title, message, is_read) VALUES (?, ?, ?, ?, 0)");
                $notifStmt->bind_param("iiss", $client_id, $booking_id, $notifTitle, $notifMsg);
                $notifStmt->execute();
            }
            
            header("Location: booking.php?msg=success");
        }
    } elseif ($action === 'delete') {
        // Restore car quantity and set to available if it wasn't already cancelled
        $car_query = $conn->query("SELECT car_Id, status FROM bookings WHERE booking_Id = $booking_id");
        if ($car_row = $car_query->fetch_assoc()) {
            $car_id = $car_row['car_Id'];
            $booking_status = $car_row['status'];
            if ($booking_status !== 'ملغي') {
                $conn->query("UPDATE cars SET status = 'متاح', quantity = quantity + 1 WHERE car_Id = $car_id");
            } else {
                $conn->query("UPDATE cars SET status = 'متاح' WHERE car_Id = $car_id");
            }
        }

        // Delete associated payments first
        $conn->query("DELETE FROM payments WHERE booking_Id = $booking_id");
        
        // Delete booking
        if ($conn->query("DELETE FROM bookings WHERE booking_Id = $booking_id")) {
            header("Location: booking.php?msg=deleted");
        } else {
            echo "خطأ في الحذف: " . $conn->error;
        }
    } else {
        die("إجراء غير صالح");
    }
}
?>
