<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_id = $_POST['car_id'];
    $cust_name = $_POST['customer_name']; // الاسم الحقيقي من النموذج
    
    // تقسيم التاريخ والوقت
    $start_datetime = $_POST['start_date'];
    $end_datetime = $_POST['end_date'];
    
    $start_parts = explode('T', $start_datetime);
    $start_date = $start_parts[0];
    $start_time = isset($start_parts[1]) ? $start_parts[1] . ':00' : '00:00:00';
    
    $end_parts = explode('T', $end_datetime);
    $end_date = $end_parts[0];
    $end_time = isset($end_parts[1]) ? $end_parts[1] . ':00' : '00:00:00';

    $payment_method = $_POST['payment_method'] ?? 'غير محدد';
    
    // معالجة صورة إشعار الدفع
    $receipt_data = null;
    if (isset($_FILES['payment_receipt'])) {
        if ($_FILES['payment_receipt']['error'] === 0) {
            $receipt_data = file_get_contents($_FILES['payment_receipt']['tmp_name']);
        } else {
            $upload_err = $_FILES['payment_receipt']['error'];
            $msg = "حدث خطأ في رفع الصورة (كود: $upload_err). ";
            if ($upload_err == 1 || $upload_err == 2) $msg .= "حجم الملف كبير جداً.";
            die($msg);
        }
    } else {
        die("يجب إرفاق صورة إشعار الدفع.");
    }

    // جلب سعر السيارة لحساب الإجمالي
    $carStmt = $conn->prepare("SELECT Price FROM cars WHERE car_Id = ?");
    $carStmt->bind_param("i", $car_id);
    $carStmt->execute();
    $carData = $carStmt->get_result()->fetch_assoc();
    
    if (!$carData) {
        die("السيارة غير موجودة");
    }

    $dailyPrice = $carData['Price'];
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $diff = $start->diff($end);
    $days = $diff->days + 1; // لحساب الأيام
    $total_price = $days * $dailyPrice;

    // تحديد معرف المستخدم
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 2; 

    // محاولة الحفظ في قاعدة البيانات
    $sql = "INSERT INTO bookings (cust_name, car_Id, user_Id, start_date, start_time, end_date, end_time, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'قيد الانتظار')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siissssd", $cust_name, $car_id, $user_id, $start_date, $start_time, $end_date, $end_time, $total_price);
    
    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;

        // إدراج بيانات الدفع في جدول المدفوعات
        $payment_status = 'قيد الانتظار';
        $method_mapped = 'تحويل';
        // يوجد 5 علامات استفهام (placeholders) في الاستعلام أدناه
        $payment_sql = "INSERT INTO payments (booking_Id, amount, payment_date, method, bond_img, status) VALUES (?, ?, CURDATE(), ?, ?, ?)";
        
        $payment_stmt = $conn->prepare($payment_sql);
        
        // ربط المعاملات: i=integer, d=double, s=string, b=blob
        // الترتيب حسب علامات الاستفهام في SQL:
        // 1. booking_Id (i)
        // 2. amount (d)
        // 3. method (s)
        // 4. bond_img (b)
        // 5. status (s)
        $null = NULL; 
        $payment_stmt->bind_param("idsbs", $booking_id, $total_price, $method_mapped, $null, $payment_status);
        
        if ($receipt_data !== null) {
            // المعامل رقم 4 هو bond_img (الفهرس يبدأ من 0، لذا الفهرس هو 3)
            $payment_stmt->send_long_data(3, $receipt_data); 
        }
        
        if ($payment_stmt->execute()) {
            // تحديث كمية السيارة
            $updateStmt = $conn->prepare("UPDATE cars SET quantity = quantity - 1 WHERE car_Id = ?");
            $updateStmt->bind_param("i", $car_id);
            $updateStmt->execute();
            
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => "حدث خطأ أثناء حفظ بيانات الدفع"]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => "حدث خطأ أثناء الحجز"]);
    }
}
?>
