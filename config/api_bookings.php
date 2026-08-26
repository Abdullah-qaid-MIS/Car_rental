<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

try {
    $query = "SELECT b.*, c.car_name, c.car_model, 
              p.payment_Id, p.amount as pay_amount, p.method as pay_method, p.status as pay_status 
              FROM bookings b 
              LEFT JOIN cars c ON b.car_Id = c.car_Id 
              LEFT JOIN payments p ON b.booking_Id = p.booking_Id
              ORDER BY b.booking_Id DESC";
    $result = $conn->query($query);
    $bookings = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if ($row['status'] === 'مؤكد') {
                $end_date_str = $row['end_date'];
                $end_time_str = !empty($row['end_time']) ? $row['end_time'] : '23:59:59';
                $end_datetime = strtotime("$end_date_str $end_time_str");
                $now = time();
                
                $row['remaining_seconds'] = $end_datetime - $now;
                if ($now > $end_datetime) {
                    $row['is_expired'] = true;
                    $row['sort_order'] = 2; // Expired
                } else {
                    $row['is_expired'] = false;
                    $row['sort_order'] = 3; // Active
                }
            } else {
                $row['remaining_seconds'] = null;
                $row['is_expired'] = false;
                if ($row['status'] === 'قيد الانتظار') {
                    $row['sort_order'] = 1; // Pending
                } else if ($row['status'] === 'مكتمل') {
                    $row['sort_order'] = 4;
                } else {
                    $row['sort_order'] = 5; // Cancelled
                }
            }
            $bookings[] = $row;
        }

        usort($bookings, function($a, $b) {
            if ($a['sort_order'] == $b['sort_order']) {
                if ($a['sort_order'] == 3 && isset($a['remaining_seconds']) && isset($b['remaining_seconds'])) {
                    return $a['remaining_seconds'] <=> $b['remaining_seconds'];
                }
                return $b['booking_Id'] <=> $a['booking_Id'];
            }
            return $a['sort_order'] <=> $b['sort_order'];
        });
        $user_id = $_SESSION['user_id'];
        $user_res = $conn->query("SELECT * FROM users WHERE Id = $user_id");
        $user_data = $user_res->fetch_assoc();
        $perms = [
            'bookings_edit' => $user_data['bookings_edit'] ?? 1,
            'bookings_delete' => $user_data['bookings_delete'] ?? 1
        ];

        echo json_encode(['success' => true, 'bookings' => $bookings, 'perms' => $perms]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
}
?>
