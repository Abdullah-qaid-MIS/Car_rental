<?php
session_start();
include '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized', 'redirect' => '../admin/login.html']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $user_res = $conn->query("SELECT * FROM users WHERE Id = $user_id");
    $user_data = $user_res->fetch_assoc();
    $admin_name = $user_data['full_name'] ?? "المدير";
    $admin_img = $user_data['user_Img'] ? base64_encode($user_data['user_Img']) : null;

    // Return all permission columns
    $permissions = [
        'cars_view' => $user_data['cars_view'] ?? 1,
        'cars_add' => $user_data['cars_add'] ?? 1,
        'cars_edit' => $user_data['cars_edit'] ?? 1,
        'cars_delete' => $user_data['cars_delete'] ?? 1,
        'bookings_view' => $user_data['bookings_view'] ?? 1,
        'bookings_add' => $user_data['bookings_add'] ?? 1,
        'bookings_edit' => $user_data['bookings_edit'] ?? 1,
        'bookings_delete' => $user_data['bookings_delete'] ?? 1,
        'users_view' => $user_data['users_view'] ?? 1,
        'users_add' => $user_data['users_add'] ?? 1,
        'users_edit' => $user_data['users_edit'] ?? 1,
        'users_delete' => $user_data['users_delete'] ?? 1,
        'visitors_view' => $user_data['visitors_view'] ?? 1,
        'visitors_delete' => $user_data['visitors_delete'] ?? 1,
        'reports_view' => $user_data['reports_view'] ?? 1,
        'can_view' => $user_data['can_view'] ?? 1,
        'messages_view' => $user_data['messages_view'] ?? 1,
        'search_view' => $user_data['search_view'] ?? 1,
        'notifications_view' => $user_data['notifications_view'] ?? 1,
        'permissions_view' => $user_data['permissions_view'] ?? 1
    ];

    $carsCount = $conn->query("SELECT COUNT(*) as count FROM cars")->fetch_assoc()['count'] ?? 0;
    $carsFree = $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'متاح'")->fetch_assoc()['count'] ?? 0;
    $carsBooked = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status IN ('مؤكد', 'قيد الانتظار')")->fetch_assoc()['count'] ?? 0;
    $carsMaintenance = $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'خارج الخدمة'")->fetch_assoc()['count'] ?? 0;
    $totalRevenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status = 'مدفوع'")->fetch_assoc()['total'] ?? 0;

    $pendingQuery = "SELECT b.*, c.car_name, b.cust_name as full_name, p.payment_Id 
                    FROM bookings b 
                    JOIN cars c ON b.car_Id = c.car_Id 
                    LEFT JOIN payments p ON b.booking_Id = p.booking_Id
                    WHERE b.status = 'قيد الانتظار' 
                    ORDER BY b.booking_Id DESC";
    $pendingBookingsRes = $conn->query($pendingQuery);
    $pendingBookings = [];
    while($row = $pendingBookingsRes->fetch_assoc()) $pendingBookings[] = $row;

    // Fetch booked cars with client details
    $bookedCarsQuery = "SELECT b.booking_Id, b.cust_name as customer_name, b.start_date, b.end_date, b.status as booking_status, b.total_price, c.car_name, c.car_model 
                        FROM bookings b 
                        JOIN cars c ON b.car_Id = c.car_Id 
                        WHERE b.status IN ('مؤكد', 'قيد الانتظار')
                        ORDER BY b.booking_Id DESC";
    $bookedCarsRes = $conn->query($bookedCarsQuery);
    $bookedCarsDetails = [];
    while($row = $bookedCarsRes->fetch_assoc()) $bookedCarsDetails[] = $row;

    echo json_encode([
        'success' => true,
        'admin' => [
            'name' => $admin_name,
            'img' => $admin_img,
            'permissions' => $permissions
        ],
        'stats' => [
            'total' => $carsCount,
            'free' => $carsFree,
            'booked' => $carsBooked,
            'maintenance' => $carsMaintenance,
            'revenue' => $totalRevenue
        ],
        'pendingBookings' => $pendingBookings,
        'bookedCarsDetails' => $bookedCarsDetails
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
