<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

// Calculate base URL dynamically so it works locally and on external servers
$base_url = dirname(dirname($_SERVER['SCRIPT_NAME']));
if ($base_url == '/' || $base_url == '\\') {
    $base_url = '';
}

$cars = [];
$query = "
    SELECT c.car_Id, c.car_name, c.brand, c.car_model, c.color, c.Price, c.car_year, 
           c.fuel_type, c.seats, c.transmission, c.plate_number, c.status, c.description, c.quantity,
           (CASE WHEN c.car_img IS NOT NULL AND LENGTH(c.car_img) > 0 THEN 1 ELSE 0 END) as has_img,
           COALESCE(AVG(NULLIF(r.rating, 0)), 0) as avg_rating,
           COUNT(NULLIF(r.rating, 0)) as rating_count
    FROM cars c
    LEFT JOIN ratings r ON c.car_Id = r.car_Id AND r.rating > 0
    WHERE c.status = 'متاح' AND c.quantity > 0 
    GROUP BY c.car_Id
    ORDER BY avg_rating DESC, rating_count DESC, c.car_Id DESC
";
$result = $conn->query($query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($row['has_img'] == 1) {
            $row['car_img_base64'] = $base_url . '/config/get_car_image.php?id=' . $row['car_Id'];
        } else {
            $row['car_img_base64'] = $base_url . '/assets/images/car-1.jpg';
        }
        unset($row['has_img']);
        $cars[] = $row;
    }
    echo json_encode(['success' => true, 'cars' => $cars]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>
