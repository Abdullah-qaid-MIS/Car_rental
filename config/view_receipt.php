<?php
require_once 'db.php';

$img_base64 = '';
if (isset($_GET['id'])) {
    $payment_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT bond_img FROM payments WHERE payment_Id = ?");
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if (!empty($row['bond_img'])) {
            $img_base64 = 'data:image/jpeg;base64,' . base64_encode($row['bond_img']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض إيصال الدفع | أوتو كار</title>
    <link rel="stylesheet" href="../admin/assets/fontawesome/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; background: #0f172a; color: white; font-family: 'Cairo', sans-serif; display: flex; flex-direction: column; align-items: center; min-height: 100vh; }
        .header { width: 100%; padding: 20px 40px; background: rgba(255,255,255,0.05); backdrop-filter: blur(15px); border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; align-items: center; box-sizing: border-box; }
        .btn-back { background: #01d28e; color: #000; padding: 10px 25px; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s; display: flex; align-items: center; gap: 10px; }
        .btn-back:hover { transform: scale(1.05); box-shadow: 0 0 20px rgba(1, 210, 142, 0.3); }
        .container { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px; width: 100%; box-sizing: border-box; }
        .receipt-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.1); border-radius: 30px; padding: 20px; max-width: 90%; max-height: 80vh; overflow: auto; box-shadow: 0 30px 60px rgba(0,0,0,0.5); }
        .receipt-card img { max-width: 100%; height: auto; border-radius: 15px; }
        .no-img { opacity: 0.5; text-align: center; font-size: 18px; }
    </style>
</head>
<body>
    <header class="header">
        <h2 style="margin:0; font-size: 20px;">عرض <span>إيصال الدفع</span></h2>
        <a href="dashboard.html" class="btn-back"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </header>

    <div class="container">
        <div class="receipt-card">
            <?php if ($img_base64): ?>
                <img src="<?= $img_base64 ?>" alt="إيصال الدفع">
            <?php else: ?>
                <div class="no-img">
                    <i class="fas fa-image" style="font-size: 60px; display: block; margin-bottom: 20px;"></i>
                    لا توجد صورة لهذا الإيصال أو الملف تالف.
                </div>
            <?php endif; ?>
        </div>
    </div>
<script src="../admin/assets/js/i18n.js"></script>
</body>
</html>
