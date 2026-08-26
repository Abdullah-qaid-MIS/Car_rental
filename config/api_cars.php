<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

try {
    $query = "
        SELECT c.*, 
               (SELECT end_date FROM bookings b WHERE b.car_Id = c.car_Id AND b.status = 'مؤكد' ORDER BY booking_Id DESC LIMIT 1) as current_booking_end_date,
               (SELECT end_time FROM bookings b WHERE b.car_Id = c.car_Id AND b.status = 'مؤكد' ORDER BY booking_Id DESC LIMIT 1) as current_booking_end_time,
               (SELECT booking_Id FROM bookings b WHERE b.car_Id = c.car_Id AND b.status = 'مؤكد' ORDER BY booking_Id DESC LIMIT 1) as active_booking_id
        FROM cars c 
        ORDER BY c.car_Id DESC
    ";
    $result = $conn->query($query);
    $cars = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if (!empty($row['car_img'])) {
                $row['car_img_base64'] = 'data:image/jpeg;base64,' . base64_encode($row['car_img']);
            } else {
                $row['car_img_base64'] = 'https://via.placeholder.com/100x65/1a1a1a/01d28e?text=No+Image';
            }
            unset($row['car_img']); // Unset the binary image to prevent JSON failure
            
            // Check if booking is expired
            if ($row['status'] === 'محجوز' && !empty($row['current_booking_end_date'])) {
                $end_date_str = $row['current_booking_end_date'];
                $end_time_str = !empty($row['current_booking_end_time']) ? $row['current_booking_end_time'] : '23:59:59';
                $end_datetime = strtotime("$end_date_str $end_time_str");
                $now = time();
                
                $row['remaining_seconds'] = $end_datetime - $now;
                
                if ($now > $end_datetime) {
                    $row['is_expired'] = true;
                    $row['sort_order'] = 2; // Expired
                } else {
                    $row['is_expired'] = false;
                    $row['sort_order'] = 1; // Booked (Active)
                }
            } else {
                $row['is_expired'] = false;
                $row['remaining_seconds'] = null;
                $row['sort_order'] = $row['status'] === 'متاح' ? 3 : 4;
            }
            
            $cars[] = $row;
        }
        
        // Sort cars based on sort_order
        usort($cars, function($a, $b) {
            if ($a['sort_order'] == $b['sort_order']) {
                if ($a['sort_order'] == 1 && isset($a['remaining_seconds']) && isset($b['remaining_seconds'])) {
                    return $a['remaining_seconds'] <=> $b['remaining_seconds'];
                }
                return $b['car_Id'] <=> $a['car_Id'];
            }
            return $a['sort_order'] <=> $b['sort_order'];
        });
        
        $user_id = $_SESSION['user_id'];
        $user_res = $conn->query("SELECT * FROM users WHERE Id = $user_id");
        $user_data = $user_res->fetch_assoc();
        $perms = [
            'cars_edit' => $user_data['cars_edit'] ?? 1,
            'cars_delete' => $user_data['cars_delete'] ?? 1
        ];

        echo json_encode(['success' => true, 'cars' => $cars, 'perms' => $perms]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
}
?>
