<?php
include 'db.php';
$allNotifs = $conn->query("SELECT * FROM notifications ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الإشعارات | أوتو كار</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../admin/assets/fontawesome/css/all.min.css">
    <style>
        :root { --primary: #01d28e; --bg: #0f172a; --glass: rgba(255, 255, 255, 0.03); }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { background: var(--bg); color: white; min-height: 100vh; padding: 40px; position: relative; }
        .container { max-width: 1000px; margin: 0 auto; }
        .glass-card { background: var(--glass); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.05); border-radius: 30px; padding: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: right; color: var(--primary); padding: 15px; border-bottom: 2px solid rgba(255,255,255,0.1); }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .unread { background: rgba(1, 210, 142, 0.05); }
    </style>
</head>
<body>
    <div class="container">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1>إدارة <span>الإشعارات</span></h1>
            <a href="dashboard.html" style="color: var(--primary); text-decoration: none;">رجوع للوحة التحكم</a>
        </header>
        <div class="glass-card">
            <table>
                <thead>
                    <tr>
                        <th>الرسالة</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $allNotifs->fetch_assoc()): 
                        $statusClass = $row['is_read'] == 0 ? 'unread' : 'read';
                        $statusText = $row['is_read'] == 0 ? 'غير مقروء' : 'مقروء';
                    ?>
                    <tr class="<?= $statusClass ?>">
                        <td><b><?= htmlspecialchars($row['title']) ?></b><br><?= htmlspecialchars($row['message']) ?></td>
                        <td><?= $statusText ?></td>
                        <td><?= $row['created_at'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<script src="../admin/assets/js/i18n.js"></script>
</body>
</html>
