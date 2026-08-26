<?php
include 'db.php';

// Filter inputs
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : 'all';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Base where clauses
$date_where = "";
$payment_date_where = "";
if (!empty($date_from) && !empty($date_to)) {
    $date_where = " AND start_date BETWEEN '$date_from' AND '$date_to'";
    $payment_date_where = " AND payment_date BETWEEN '$date_from' AND '$date_to'";
}

// 1. CARS STATS
$totalCars = $conn->query("SELECT COUNT(*) as count FROM cars")->fetch_assoc()['count'] ?? 0;
$availableCars = $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'متاح'")->fetch_assoc()['count'] ?? 0;
$bookedCars = $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'محجوز'")->fetch_assoc()['count'] ?? 0;
$maintenanceCars = $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'خارج الخدمة'")->fetch_assoc()['count'] ?? 0;

$availPercent = $totalCars > 0 ? round(($availableCars / $totalCars) * 100, 1) : 0;
$bookedPercent = $totalCars > 0 ? round(($bookedCars / $totalCars) * 100, 1) : 0;
$maintPercent = $totalCars > 0 ? round(($maintenanceCars / $totalCars) * 100, 1) : 0;

// 2. OPERATIONS / BOOKINGS STATS
$totalBookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE 1=1 $date_where")->fetch_assoc()['count'] ?? 0;
$confirmedBookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'مؤكد' $date_where")->fetch_assoc()['count'] ?? 0;
$pendingBookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'قيد الانتظار' $date_where")->fetch_assoc()['count'] ?? 0;
$completedBookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'مكتمل' $date_where")->fetch_assoc()['count'] ?? 0;
$canceledBookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'ملغي' $date_where")->fetch_assoc()['count'] ?? 0;

// Bookings per month for line chart
$allMonthsBookings = array_fill(1, 12, 0);
$monthlyBookingsRes = $conn->query("SELECT MONTH(start_date) as m_num, COUNT(booking_Id) as count FROM bookings WHERE 1=1 $date_where GROUP BY MONTH(start_date)");
if ($monthlyBookingsRes) {
    while($row = $monthlyBookingsRes->fetch_assoc()) {
        $mNum = intval($row['m_num']);
        if ($mNum >= 1 && $mNum <= 12) $allMonthsBookings[$mNum] = intval($row['count']);
    }
}

// 3. USERS STATS
$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'] ?? 0;
$activeUsers = $conn->query("SELECT COUNT(*) as count FROM users WHERE is_active = 1")->fetch_assoc()['count'] ?? 0;
$inactiveUsers = $conn->query("SELECT COUNT(*) as count FROM users WHERE is_active = 0")->fetch_assoc()['count'] ?? 0;

$activeUsersPercent = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 1) : 0;
$inactiveUsersPercent = $totalUsers > 0 ? round(($inactiveUsers / $totalUsers) * 100, 1) : 0;

// 4. MOST BOOKED CARS (Demand Analysis)
$topCarsQuery = "SELECT c.car_name, c.brand, c.car_model, COUNT(b.booking_Id) as count, SUM(b.total_price) as total_rev 
                 FROM bookings b 
                 JOIN cars c ON b.car_Id = c.car_Id 
                 GROUP BY c.car_Id 
                 ORDER BY count DESC 
                 LIMIT 5";
$topCarsRes = $conn->query($topCarsQuery);
$topCars = [];
$totalTopBookings = 0;
while($row = $topCarsRes->fetch_assoc()) {
    $topCars[] = $row;
    $totalTopBookings += $row['count'];
}

// 5. PAYMENTS & REVENUE HIGH MONTH
$totalRevenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status = 'مدفوع' $payment_date_where")->fetch_assoc()['total'] ?? 0;
$pendingRevenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status = 'قيد الانتظار' $payment_date_where")->fetch_assoc()['total'] ?? 0;

// High month extraction (12 months full list)
$allMonthsData = array_fill(1, 12, 0);
$monthlyPaymentsRes = $conn->query("SELECT MONTH(payment_date) as m_num, SUM(amount) as total FROM payments WHERE status = 'مدفوع' $payment_date_where GROUP BY MONTH(payment_date)");
if ($monthlyPaymentsRes) {
    while($row = $monthlyPaymentsRes->fetch_assoc()) {
        $mNum = intval($row['m_num']);
        if ($mNum >= 1 && $mNum <= 12) $allMonthsData[$mNum] = floatval($row['total']);
    }
}

$maxMonthVal = 0;
$maxMonthNum = 0;
for ($i = 1; $i <= 12; $i++) {
    if ($allMonthsData[$i] > $maxMonthVal) {
        $maxMonthVal = $allMonthsData[$i];
        $maxMonthNum = $i;
    }
}

$arabicMonths = [
    1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 
    5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس', 
    9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
];
$peakMonthName = $maxMonthNum > 0 ? $arabicMonths[$maxMonthNum] : 'لا توجد دفعات';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1300, initial-scale=0.3, maximum-scale=3.0, user-scalable=yes">
    <title>التقارير والإحصائيات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../admin/assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../admin/assets/css/animate.css">
    <!-- Chart.js CDN for interactive circular and bar analysis -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-green: #01d28e;
            --primary-green-hover: #00e575;
            --dark-green: #00b375;
            --bg-light: #f4f6f9;
            --card-white: rgba(255, 255, 255, 0.88);
            --text-charcoal: #000000;
            --text-muted: #334155;
            --border-gray: #cbd5e1;
            --input-bg: #ffffff;
            
            --success: #01d28e;
            --warning: #ffca28;
            --danger: #ff4757;
            --info: #3498db;
            --purple: #8b5cf6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: var(--bg-light);
            color: var(--text-charcoal);
            min-height: 100vh;
            padding: 30px 40px;
            position: relative;
            overflow-x: hidden;
        }

        /* Fixed Cinema Cars Wallpaper Background Overlay */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, rgba(15, 20, 28, 0.4) 0%, rgba(15, 20, 28, 0.95) 100%), 
                        url('../admin/5994592237532155083_121.jpg') no-repeat center center/cover;
            z-index: -1;
            pointer-events: none;
            opacity: 0.9;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            z-index: 1;
        }

        /* Traditional White Header with signature green frame */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background: var(--card-white);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 20px 40px;
            border-radius: 12px;
            border: 2.5px solid var(--primary-green);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }
        .header h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-charcoal);
        }
        .header h1 span {
            color: var(--primary-green);
        }
        .logo-text {
            font-weight: 900;
            font-size: 24px;
            color: var(--text-charcoal);
        }
        .logo-text span {
            color: var(--primary-green);
        }

        .btn-action-group {
            display: flex;
            gap: 12px;
        }

        .btn-print, .btn-back {
            background: #f8f9fa;
            color: #4a5568;
            border: 1.5px solid var(--border-gray);
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-print:hover {
            border-color: var(--primary-green);
            color: white;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(1, 210, 142, 0.25);
        }
        .btn-back:hover {
            background: #edf2f7;
            border-color: #cbd5e0;
            color: var(--text-charcoal);
            transform: translateY(-2px);
        }

        /* Filter bar with green frames */
        .filter-bar {
            background: var(--card-white);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 20px 30px;
            border-radius: 12px;
            border: 2.5px solid var(--primary-green);
            margin-bottom: 25px;
            display: flex;
            gap: 20px;
            align-items: flex-end;
            flex-wrap: wrap;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-width: 200px;
        }
        .filter-group label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-charcoal);
        }
        .filter-group select, .filter-group input {
            padding: 10px 15px;
            background: #ffffff;
            border: 1.5px solid var(--border-gray);
            border-radius: 8px;
            color: var(--text-charcoal);
            outline: none;
            transition: 0.3s;
            font-weight: 600;
            width: 100%;
        }
        .filter-group select option {
            background: #ffffff;
            color: var(--text-charcoal);
        }
        .filter-group select:focus, .filter-group input:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(1, 210, 142, 0.15);
        }
        
        .btn-filter {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white !important;
            padding: 11px 30px;
            border-radius: 8px;
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(1, 210, 142, 0.15);
        }
        .btn-filter:hover {
            background: linear-gradient(135deg, var(--primary-green-hover) 0%, #00c880 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(1, 210, 142, 0.25);
        }

        /* Nav Tabs Menu */
        .tab-menu {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .tab-btn {
            background: var(--card-white);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 2.5px solid var(--primary-green);
            padding: 12px 22px;
            border-radius: 12px;
            font-weight: 700;
            color: var(--text-charcoal);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            text-decoration: none;
        }
        .tab-btn:hover {
            border-color: var(--primary-green-hover);
            background: #f4faf6;
            transform: translateY(-2px);
        }
        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            border-color: var(--primary-green);
            box-shadow: 0 6px 15px rgba(1, 210, 142, 0.25);
        }
        .tab-btn.active i {
            color: white;
        }

        /* Quick Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: var(--card-white);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 25px;
            border-radius: 12px;
            border: 2.5px solid var(--primary-green);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-green-hover);
        }
        .stat-info h3 {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 5px;
        }
        .stat-info .num {
            font-size: 28px;
            font-weight: 900;
            color: var(--text-charcoal);
        }
        .stat-info .percent {
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            margin-top: 5px;
            padding: 3px 8px;
            border-radius: 8px;
        }
        .stat-info .percent.plus { background: #eafaf1; color: var(--success); }
        .stat-info .percent.warn { background: #fffbeb; color: var(--warning); }
        .stat-info .percent.minus { background: #fdf2f2; color: var(--danger); }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: #f4faf6;
            border: 1.5px solid #e1ebe5;
            transition: all 0.3s ease;
        }
        .stat-icon.green { color: var(--success); }
        .stat-icon.amber { color: var(--warning); }
        .stat-icon.red { color: var(--danger); }
        .stat-icon.blue { color: var(--info); }
        .stat-icon.purple { color: var(--purple); }

        /* Two columns details & charts */
        .analytics-row {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        @media (max-width: 992px) {
            .analytics-row {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: var(--card-white);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 12px;
            border: 2.5px solid var(--primary-green);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }
        .card-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            font-weight: 800;
            font-size: 18px;
            color: var(--text-charcoal);
            border-bottom: 1.5px solid #e1ebe5;
            padding-bottom: 12px;
        }
        .card-title i {
            color: var(--primary-green);
            margin-left: 10px;
        }

        /* Interactive list with demand meters */
        .demand-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .demand-item {
            background: #f8faf9;
            padding: 15px 20px;
            border-radius: 12px;
            border: 1.5px solid #e1ebe5;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }
        .demand-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .demand-car-name {
            font-weight: 700;
            font-size: 15px;
        }
        .demand-meta {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
        }
        .demand-bar {
            height: 10px;
            background: #edf2f7;
            border-radius: 5px;
            overflow: hidden;
            position: relative;
        }
        .demand-fill {
            height: 100%;
            border-radius: 5px;
            background: linear-gradient(90deg, var(--primary-green), var(--info));
            transition: width 1s cubic-bezier(0.1, 0.8, 0.3, 1);
        }

        /* High month feature highlight */
        .peak-month-banner {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.85) 0%, rgba(244, 250, 246, 0.85) 100%);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            color: var(--text-charcoal);
            border-radius: 12px;
            border: 2.5px solid var(--primary-green);
            padding: 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }
        .peak-month-banner::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 150px;
            height: 150px;
            background: var(--primary-green);
            opacity: 0.1;
            filter: blur(40px);
            border-radius: 50%;
        }
        .peak-content h4 {
            font-size: 14px;
            color: var(--primary-green);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .peak-content h2 {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 5px;
            color: var(--text-charcoal);
        }
        .peak-content p {
            font-size: 13px;
            opacity: 0.8;
            color: var(--text-charcoal);
        }
        .peak-icon {
            width: 80px;
            height: 80px;
            background: #f4faf6;
            border: 1.5px solid #e1ebe5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            color: var(--warning);
            animation: bounce 2s infinite ease-in-out;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* Chart Canvas wrapper */
        .chart-wrapper {
            position: relative;
            margin: auto;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .chart-wrapper.pie-container {
            max-width: 320px;
        }
        .chart-wrapper.bar-container {
            height: 280px;
        }

        /* Interactive Tables */
        .table-card {
            background: var(--card-white);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 12px;
            border: 2.5px solid var(--primary-green);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }
        .table-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .table-search {
            position: relative;
            min-width: 250px;
        }
        .table-search input {
            padding: 10px 40px 10px 15px;
            background: #ffffff;
            border: 1.5px solid var(--border-gray);
            border-radius: 8px;
            width: 100%;
            color: var(--text-charcoal);
            outline: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }
        .table-search input:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(1, 210, 142, 0.1);
        }
        .table-search i {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }
        th {
            padding: 14px 18px;
            color: var(--text-charcoal);
            background: #f4faf6;
            border-bottom: 2px solid #e1ebe5;
            border-left: 1px solid #e1ebe5;
            font-size: 13px;
            font-weight: 800;
        }
        th:last-child {
            border-left: none;
        }
        td {
            padding: 16px 18px;
            border-bottom: 1px solid #e1ebe5;
            border-left: 1px solid #e1ebe5;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-charcoal);
        }
        td:last-child {
            border-left: none;
        }
        tr:hover td {
            background: #f4faf6;
        }

        /* Status Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
        }
        .badge.badge-green { background: #eafaf1; color: var(--success); }
        .badge.badge-amber { background: #fffbeb; color: var(--warning); }
        .badge.badge-red { background: #fdf2f2; color: var(--danger); }
        .badge.badge-blue { background: #eff6ff; color: var(--info); }
        .badge.badge-purple { background: #faf5ff; color: var(--purple); }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }
        .status-dot.green { background: var(--success); box-shadow: 0 0 8px var(--success); }
        .status-dot.red { background: var(--danger); box-shadow: 0 0 8px var(--danger); }

        /* Media Print Stylesheet */
        @media print {
            body {
                background: white !important;
                color: black !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 12px;
            }
            .filter-bar, .tab-menu, .btn-action-group, .table-header-row, .table-search, .card-title a, canvas, .chart-wrapper, .demand-bar, .stats-grid, .analytics-row, .peak-month-banner {
                display: none !important;
            }
            .container {
                max-width: 100% !important;
                padding: 0 !important;
            }
            .header {
                background: none !important;
                border: none !important;
                border-bottom: 2px solid #000 !important;
                border-radius: 0 !important;
                margin-bottom: 30px !important;
                padding: 10px 0 !important;
                box-shadow: none !important;
            }
            .header h1 {
                color: black !important;
            }
            .header h1 span {
                color: #000 !important;
            }
            .print-letterhead {
                display: flex !important;
                justify-content: space-between;
                align-items: center;
                border-bottom: 3px double #000;
                padding-bottom: 15px;
                margin-bottom: 35px;
            }
            .print-letterhead .logo-side {
                text-align: right;
            }
            .print-letterhead .logo-side h2 {
                font-size: 26px;
                font-weight: 900;
            }
            .print-letterhead .info-side {
                text-align: left;
                font-size: 11px;
                line-height: 1.6;
            }
            .stat-card, .card, .table-card {
                background: white !important;
                border: 1px solid #ddd !important;
                border-radius: 12px !important;
                color: black !important;
                box-shadow: none !important;
                margin-bottom: 20px !important;
                page-break-inside: avoid;
            }
            .num, th, td, .card-title {
                color: black !important;
            }
            th {
                background: #f1f5f9 !important;
                border-bottom: 2px solid #000 !important;
            }
            .badge {
                border: 1px solid #ccc !important;
                background: none !important;
                color: black !important;
            }
            .print-footer {
                display: block !important;
                position: fixed;
                bottom: 0;
                width: 100%;
                text-align: center;
                font-size: 10px;
                border-top: 1px solid #ddd;
                padding-top: 10px;
            }
        }
        .print-letterhead, .print-footer {
            display: none;
        }
    </style>
</head>
<body>

    <div class="decor-blob-1"></div>
    <div class="decor-blob-2"></div>

    <!-- Official PDF / Print Letterhead -->
    <div class="print-letterhead">
        <div class="logo-side">
            <h2>التقارير والإحصائيات الرسمية</h2>
            <p style="font-size: 12px; opacity: 0.8; margin-top: 5px;">نظام إدارة وتأجير السيارات المتكامل</p>
        </div>
        <div class="info-side">
            <p><strong>تاريخ الاستخراج:</strong> <?= date('Y-m-d H:i') ?></p>
            <p><strong>المستخدم المستخرج:</strong> مدير النظام</p>
            <p><strong>نوع التقرير:</strong> <?= ($report_type == 'all' ? 'تقرير شامل وإحصائي عام' : ($report_type == 'cars' ? 'تقرير إدارة وحالات السيارات التفصيلي' : ($report_type == 'bookings' ? 'تقرير العمليات والحجوزات لفترة محددة' : ($report_type == 'users' ? 'تقرير أداء وحالات المستخدمين' : ($report_type == 'top_cars' ? 'تقرير الطلب والسيارات الأكثر حجزاً' : 'تقرير المدفوعات والتحليلات المالية'))))) ?></p>
        </div>
    </div>

    <div class="container">
        <!-- Interactive Header -->
        <header class="header">
            <div class="logo-text" style="display: flex; align-items: center; gap: 12px;">
                <i class="fas fa-chart-bar" style="color: var(--primary-green); font-size: 26px; filter: drop-shadow(0 0 8px rgba(1, 210, 142, 0.4));"></i>
                التقارير والإحصائيات
            </div>
            <div class="btn-action-group">
                <button onclick="window.print()" class="btn-print"><i class="fas fa-print"></i> طباعة التقرير</button>
                <a href="dashboard.html" class="btn-back"><i class="fas fa-arrow-right"></i> لوحة التحكم</a>
            </div>
        </header>

        <!-- Date Range Filter Form -->
        <form method="GET" class="filter-bar">
            <input type="hidden" name="report_type" value="<?= $report_type ?>">
            <div class="filter-group">
                <label><i class="fas fa-calendar-alt"></i> تحديد بداية المدة (من تاريخ)</label>
                <input type="date" name="date_from" value="<?= $date_from ?>">
            </div>
            <div class="filter-group">
                <label><i class="fas fa-calendar-alt"></i> تحديد نهاية المدة (إلى تاريخ)</label>
                <input type="date" name="date_to" value="<?= $date_to ?>">
            </div>
            <button type="submit" class="btn-filter"><i class="fas fa-sync"></i> تصفية وتحديث البيانات</button>
        </form>

        <!-- Premium Tab Navigation Bar -->
        <div class="tab-menu">
            <a href="?report_type=all&date_from=<?= $date_from ?>&date_to=<?= $date_to ?>" class="tab-btn <?= $report_type == 'all' ? 'active' : '' ?>">
                <i class="fas fa-chart-pie"></i> تقرير عام شامل
            </a>
            <a href="?report_type=cars&date_from=<?= $date_from ?>&date_to=<?= $date_to ?>" class="tab-btn <?= $report_type == 'cars' ? 'active' : '' ?>">
                <i class="fas fa-car"></i> تقارير السيارات (الترسيمة)
            </a>
            <a href="?report_type=bookings&date_from=<?= $date_from ?>&date_to=<?= $date_to ?>" class="tab-btn <?= $report_type == 'bookings' ? 'active' : '' ?>">
                <i class="fas fa-exchange-alt"></i> العمليات والمدد الحجزية
            </a>
            <a href="?report_type=users&date_from=<?= $date_from ?>&date_to=<?= $date_to ?>" class="tab-btn <?= $report_type == 'users' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> إحصائيات المستخدمين
            </a>
            <a href="?report_type=top_cars&date_from=<?= $date_from ?>&date_to=<?= $date_to ?>" class="tab-btn <?= $report_type == 'top_cars' ? 'active' : '' ?>">
                <i class="fas fa-fire"></i> الأكثر طلباً وحجزاً
            </a>
            <a href="?report_type=payments&date_from=<?= $date_from ?>&date_to=<?= $date_to ?>" class="tab-btn <?= $report_type == 'payments' ? 'active' : '' ?>">
                <i class="fas fa-wallet"></i> المدفوعات والتحليل المالي
            </a>
        </div>

        <!-- ==================== TAB 1: ALL GENERAL OVERVIEW ==================== -->
        <?php if ($report_type == 'all'): ?>
            <div class="stats-grid animate__animated animate__fadeIn">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>إجمالي السيارات (سيارة)</h3>
                        <div class="num"><?= $totalCars ?></div>
                        <span class="percent plus">متاح: <?= $availableCars ?></span>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-car"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>العمليات / الحجوزات</h3>
                        <div class="num"><?= $totalBookings ?></div>
                        <span class="percent plus">مكتمل: <?= $completedBookings ?></span>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>موظفي لوحة الإدارة</h3>
                        <div class="num"><?= $totalUsers ?></div>
                        <span class="percent plus">نشط: <?= $activeUsers ?></span>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-user-shield"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>المدفوعات المحصلة</h3>
                        <div class="num"><?= number_format($totalRevenue) ?> <span style="font-size:14px; font-weight:700;">ر.س</span></div>
                        <span class="percent warn">انتظار: <?= number_format($pendingRevenue) ?></span>
                    </div>
                    <div class="stat-icon amber"><i class="fas fa-coins"></i></div>
                </div>
            </div>

            <div class="analytics-row animate__animated animate__fadeIn">
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-chart-bar"></i> حركة الإيرادات والدفعات الشهرية</span>
                        <span style="font-size:12px; font-weight:700; color:var(--info);">حالة: مدفوع</span>
                    </div>
                    <div class="chart-wrapper bar-container">
                        <canvas id="allPaymentsChart"></canvas>
                    </div>
                </div>
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-chart-pie"></i> هيكل حالات السيارات الحالي</span>
                        <span class="badge badge-green">تحليل دائري</span>
                    </div>
                    <div class="chart-wrapper pie-container">
                        <canvas id="allCarsPieChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent bookings snippet -->
            <div class="table-card animate__animated animate__fadeIn">
                <div class="table-header-row">
                    <h3 style="font-weight:900;"><i class="fas fa-clock" style="color:var(--primary); margin-left:10px;"></i> آخر العمليات والحجوزات</h3>
                    <a href="?report_type=bookings&date_from=<?= $date_from ?>&date_to=<?= $date_to ?>" class="btn-print" style="font-size:12px; padding:6px 15px;">عرض السجل الكامل</a>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>العميل</th>
                                <th>السيارة المحددة</th>
                                <th>تاريخ استلامها</th>
                                <th>تاريخ تسليمها</th>
                                <th>القيمة الكلية</th>
                                <th>الحالة التشغيلية</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recentB = $conn->query("SELECT b.*, c.car_name FROM bookings b JOIN cars c ON b.car_Id = c.car_Id WHERE 1=1 $date_where ORDER BY b.booking_Id DESC LIMIT 5");
                            if ($recentB && $recentB->num_rows > 0):
                                while($rb = $recentB->fetch_assoc()):
                                    $bStyle = 'badge-amber';
                                    if ($rb['status'] == 'مؤكد') $bStyle = 'badge-blue';
                                    if ($rb['status'] == 'مكتمل') $bStyle = 'badge-green';
                                    if ($rb['status'] == 'ملغي') $bStyle = 'badge-red';
                            ?>
                            <tr>
                                <td><?= $rb['cust_name'] ?></td>
                                <td><?= $rb['car_name'] ?></td>
                                <td><?= $rb['start_date'] ?></td>
                                <td><?= $rb['end_date'] ?></td>
                                <td><?= number_format($rb['total_price']) ?> ر.س</td>
                                <td><span class="badge <?= $bStyle ?>"><?= $rb['status'] ?></span></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="6" style="text-align:center; opacity:0.5;">لا توجد حجوزات مسجلة في هذه المدة</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- ==================== TAB 2: CARS STATUS REPORT ==================== -->
        <?php if ($report_type == 'cars'): ?>
            <div class="stats-grid animate__animated animate__fadeIn">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>العدد الكلي للسيارات</h3>
                        <div class="num"><?= $totalCars ?> سيارة</div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-car"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>سيارات متوفرة للطلب</h3>
                        <div class="num"><?= $availableCars ?></div>
                        <span class="percent plus"><?= $availPercent ?>% من السيارات</span>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>سيارات مؤجرة ومحجوزة</h3>
                        <div class="num"><?= $bookedCars ?></div>
                        <span class="percent warn"><?= $bookedPercent ?>% من السيارات</span>
                    </div>
                    <div class="stat-icon amber"><i class="fas fa-key"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>سيارات في الصيانة والخدمة</h3>
                        <div class="num"><?= $maintenanceCars ?></div>
                        <span class="percent minus"><?= $maintPercent ?>% من السيارات</span>
                    </div>
                    <div class="stat-icon red"><i class="fas fa-tools"></i></div>
                </div>
            </div>

            <div class="analytics-row animate__animated animate__fadeIn">
                <div class="card" style="display:flex; flex-direction:column; justify-content:center;">
                    <div class="card-title">
                        <span><i class="fas fa-percentage"></i> التوزيع المئوي لحالة السيارات</span>
                    </div>
                    <div style="display:flex; justify-content:space-around; align-items:center; flex-wrap:wrap; gap:20px;">
                        <div style="text-align:center; background:rgba(255,255,255,0.03); padding:15px 25px; border-radius:18px; border:1px solid var(--border); flex:1; min-width:120px;">
                            <span class="status-dot green" style="margin-bottom:8px;"></span>
                            <h4 style="font-size:14px; color:var(--text-muted);">المتوفرة</h4>
                            <h2 style="font-size:24px; font-weight:900; color:var(--success); margin-top:5px;"><?= $availPercent ?>%</h2>
                        </div>
                        <div style="text-align:center; background:rgba(255,255,255,0.03); padding:15px 25px; border-radius:18px; border:1px solid var(--border); flex:1; min-width:120px;">
                            <span class="status-dot" style="background:var(--warning); box-shadow:0 0 8px var(--warning); margin-bottom:8px;"></span>
                            <h4 style="font-size:14px; color:var(--text-muted);">المحجوزة</h4>
                            <h2 style="font-size:24px; font-weight:900; color:var(--warning); margin-top:5px;"><?= $bookedPercent ?>%</h2>
                        </div>
                        <div style="text-align:center; background:rgba(255,255,255,0.03); padding:15px 25px; border-radius:18px; border:1px solid var(--border); flex:1; min-width:120px;">
                            <span class="status-dot red" style="margin-bottom:8px;"></span>
                            <h4 style="font-size:14px; color:var(--text-muted);">في الصيانة</h4>
                            <h2 style="font-size:24px; font-weight:900; color:var(--danger); margin-top:5px;"><?= $maintPercent ?>%</h2>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-chart-pie"></i> تحليل دائري تفاعلي لحالات السيارات</span>
                    </div>
                    <div class="chart-wrapper pie-container">
                        <canvas id="carsTabPieChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Complete detailed table -->
            <div class="table-card animate__animated animate__fadeIn">
                <div class="table-header-row">
                    <h3 style="font-weight:900;"><i class="fas fa-list-ul" style="color:var(--primary); margin-left:10px;"></i> سجل وحالة السيارات التفصيلي</h3>
                    <div class="table-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="carsSearchInput" onkeyup="filterTable('carsSearchInput', 'carsTableBody')" placeholder="بحث باسم السيارة أو اللوحة...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>اسم السيارة</th>
                                <th>الماركة</th>
                                <th>الموديل</th>
                                <th>رقم لوحة المركبة</th>
                                <th>السعر اليومي</th>
                                <th>نوع الوقود</th>
                                <th>حالة المركبة الحالية</th>
                            </tr>
                        </thead>
                        <tbody id="carsTableBody">
                            <?php 
                            $carsList = $conn->query("SELECT * FROM cars ORDER BY car_Id DESC");
                            if ($carsList && $carsList->num_rows > 0):
                                while($car = $carsList->fetch_assoc()):
                                    $cStyle = 'badge-green';
                                    if ($car['status'] == 'محجوز') $cStyle = 'badge-amber';
                                    if ($car['status'] == 'خارج الخدمة') $cStyle = 'badge-red';
                            ?>
                            <tr>
                                <td><strong><?= $car['car_name'] ?></strong></td>
                                <td><?= $car['brand'] ?></td>
                                <td><?= $car['car_model'] ?></td>
                                <td><span style="font-family:monospace; font-weight:bold; letter-spacing:1px; background:rgba(255,255,255,0.08); padding:3px 8px; border:1px solid var(--border); border-radius:6px; color:#ffffff;"><?= $car['plate_number'] ?></span></td>
                                <td><?= number_format($car['Price']) ?> ر.س</td>
                                <td><?= $car['fuel_type'] ?></td>
                                <td><span class="badge <?= $cStyle ?>"><span class="status-dot <?= $car['status'] == 'متاح' ? 'green' : ($car['status'] == 'خارج الخدمة' ? 'red' : 'amber') ?>"></span><?= $car['status'] ?></span></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="7" style="text-align:center; opacity:0.5;">لا توجد سيارات مسجلة في النظام</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- ==================== TAB 3: BOOKINGS / OPERATIONS ==================== -->
        <?php if ($report_type == 'bookings'): ?>
            <div class="stats-grid animate__animated animate__fadeIn">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>إجمالي حجوزات المدة</h3>
                        <div class="num"><?= $totalBookings ?> حجز</div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-calendar-check"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>حجوزات مكتملة بالكامل</h3>
                        <div class="num"><?= $completedBookings ?></div>
                        <span class="percent plus"><?= $totalBookings > 0 ? round(($completedBookings/$totalBookings)*100) : 0 ?>% من إجمالي المدة</span>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-check-double"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>حجوزات مؤكدة / قيد الانتظار</h3>
                        <div class="num"><?= ($confirmedBookings + $pendingBookings) ?></div>
                        <span class="percent warn">قيد التحقيق المالي والتشغيلي</span>
                    </div>
                    <div class="stat-icon amber"><i class="fas fa-spinner"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>حجوزات ملغية بالكامل</h3>
                        <div class="num"><?= $canceledBookings ?></div>
                        <span class="percent minus"><?= $totalBookings > 0 ? round(($canceledBookings/$totalBookings)*100) : 0 ?>% إلغاء</span>
                    </div>
                    <div class="stat-icon red"><i class="fas fa-ban"></i></div>
                </div>
            </div>

            <div class="analytics-row animate__animated animate__fadeIn">
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-chart-line"></i> الحجم الشهري لطلب الحجوزات والعمليات</span>
                        <span class="badge badge-purple">منحنى الحجم</span>
                    </div>
                    <div class="chart-wrapper bar-container">
                        <canvas id="bookingsMonthlyChart"></canvas>
                    </div>
                </div>
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-chart-pie"></i> الهيكل التحليلي الدائري للعمليات</span>
                    </div>
                    <div class="chart-wrapper pie-container">
                        <canvas id="bookingsTabPieChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Complete bookings table with date range filter active -->
            <div class="table-card animate__animated animate__fadeIn">
                <div class="table-header-row">
                    <h3 style="font-weight:900;"><i class="fas fa-history" style="color:var(--primary); margin-left:10px;"></i> سجل العمليات والحجوزات التفصيلي للمدة المحددة</h3>
                    <div class="table-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="bookingsSearchInput" onkeyup="filterTable('bookingsSearchInput', 'bookingsTableBody')" placeholder="بحث باسم العميل أو حالة الحجز...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>اسم العميل</th>
                                <th>اسم المركبة</th>
                                <th>من تاريخ</th>
                                <th>إلى تاريخ</th>
                                <th>مبلغ العملية</th>
                                <th>حالة الحجز الحالية</th>
                            </tr>
                        </thead>
                        <tbody id="bookingsTableBody">
                            <?php 
                            $bookingsList = $conn->query("SELECT b.*, c.car_name FROM bookings b JOIN cars c ON b.car_Id = c.car_Id WHERE 1=1 $date_where ORDER BY b.booking_Id DESC");
                            if ($bookingsList && $bookingsList->num_rows > 0):
                                while($bk = $bookingsList->fetch_assoc()):
                                    $bStyle = 'badge-amber';
                                    if ($bk['status'] == 'مؤكد') $bStyle = 'badge-blue';
                                    if ($bk['status'] == 'مكتمل') $bStyle = 'badge-green';
                                    if ($bk['status'] == 'ملغي') $bStyle = 'badge-red';
                            ?>
                            <tr>
                                <td><strong><?= $bk['cust_name'] ?></strong></td>
                                <td><?= $bk['car_name'] ?></td>
                                <td><?= $bk['start_date'] ?></td>
                                <td><?= $bk['end_date'] ?></td>
                                <td><strong><?= number_format($bk['total_price']) ?> ر.س</strong></td>
                                <td><span class="badge <?= $bStyle ?>"><?= $bk['status'] ?></span></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="6" style="text-align:center; opacity:0.5;">لا توجد عمليات حجز في هذه المدة الزمنية المحددة</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- ==================== TAB 4: USERS REPORT ==================== -->
        <?php if ($report_type == 'users'): ?>
            <div class="stats-grid animate__animated animate__fadeIn">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>إجمالي مسؤولي النظام</h3>
                        <div class="num"><?= $totalUsers ?> مستخدم</div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-users-cog"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>حسابات نشطة (Active)</h3>
                        <div class="num"><?= $activeUsers ?></div>
                        <span class="percent plus"><?= $activeUsersPercent ?>% من المستخدمين</span>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-user-check"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>حسابات معطلة (Suspended)</h3>
                        <div class="num"><?= $inactiveUsers ?></div>
                        <span class="percent minus"><?= $inactiveUsersPercent ?>% من المعطلين</span>
                    </div>
                    <div class="stat-icon red"><i class="fas fa-user-slash"></i></div>
                </div>
            </div>

            <div class="analytics-row animate__animated animate__fadeIn">
                <div class="card" style="display:flex; flex-direction:column; justify-content:center;">
                    <div class="card-title">
                        <span><i class="fas fa-user-shield"></i> تحليل قطبي لحالة حسابات المستخدمين</span>
                    </div>
                    <div class="chart-wrapper pie-container">
                        <canvas id="usersTabChart"></canvas>
                    </div>
                </div>
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-info-circle"></i> معلومات أمان وإدارة الموظفين</span>
                    </div>
                    <p style="font-size:14px; line-height:1.8; color:var(--text-muted); margin-bottom:15px;">
                        يتيح نظام <strong>أوتو كار (AutoCar)</strong> منح صلاحيات وصول مخصصة لكل موظف لإدارة السيارات، الحجوزات، المستخدمين، وطباعة التقارير الرسمية والمالية.
                    </p>
                    <div style="background:rgba(255,255,255,0.03); border:1px solid var(--border); padding:15px; border-radius:14px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span style="font-size:12px; font-weight:700; color:var(--text-muted);">نسبة الأمان للموظفين</span>
                            <h3 style="font-size:18px; font-weight:900; color:var(--success); margin-top:5px;"><i class="fas fa-shield-alt"></i> 100% مؤمن بالكامل</h3>
                        </div>
                        <span class="badge badge-green">نشط</span>
                    </div>
                </div>
            </div>

            <!-- Complete Users List table -->
            <div class="table-card animate__animated animate__fadeIn">
                <div class="table-header-row">
                    <h3 style="font-weight:900;"><i class="fas fa-users-cog" style="color:var(--primary); margin-left:10px;"></i> سجل وبيانات موظفي ومسؤولي النظام</h3>
                    <div class="table-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="usersSearchInput" onkeyup="filterTable('usersSearchInput', 'usersTableBody')" placeholder="بحث باسم المسؤول أو الإيميل...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>اسم الموظف</th>
                                <th>اسم المستخدم</th>
                                <th>البريد الإلكتروني</th>
                                <th>تاريخ الانضمام</th>
                                <th>حالة الحساب</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <?php 
                            $usersList = $conn->query("SELECT * FROM users ORDER BY Id DESC");
                            if ($usersList && $usersList->num_rows > 0):
                                while($usr = $usersList->fetch_assoc()):
                            ?>
                            <tr>
                                <td><strong><?= $usr['full_name'] ?></strong></td>
                                <td><span style="color:var(--info); font-weight:700;">@<?= $usr['user_name'] ?></span></td>
                                <td><?= $usr['email'] ?></td>
                                <td><?= date('Y-m-d', strtotime($usr['created_at'])) ?></td>
                                <td>
                                    <?php if ($usr['is_active']): ?>
                                        <span class="badge badge-green"><span class="status-dot green"></span> نشط</span>
                                    <?php else: ?>
                                        <span class="badge badge-red"><span class="status-dot red"></span> معطل</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" style="text-align:center; opacity:0.5;">لا يوجد مستخدمون مسجلون في النظام</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- ==================== TAB 5: MOST BOOKED CARS (DEMAND ANALYSIS) ==================== -->
        <?php if ($report_type == 'top_cars'): ?>
            <div class="stats-grid animate__animated animate__fadeIn">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>السيارة الأكثر طلباً</h3>
                        <div class="num"><?= isset($topCars[0]) ? $topCars[0]['car_name'] : 'لا يوجد' ?></div>
                        <span class="percent plus"><?= isset($topCars[0]) ? $topCars[0]['count'] : 0 ?> حجزاً في المجموع</span>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-trophy"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>إجمالي حجوزات الخمسة الأوائل</h3>
                        <div class="num"><?= $totalTopBookings ?></div>
                        <span class="percent plus">حجوزات ممتازة وعالية</span>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-chart-line"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>عائد الخمسة الأوائل مالياً</h3>
                        <div class="num"><?= number_format(array_sum(array_column($topCars, 'total_rev'))) ?> ر.س</div>
                    </div>
                    <div class="stat-icon amber"><i class="fas fa-hand-holding-usd"></i></div>
                </div>
            </div>

            <div class="analytics-row animate__animated animate__fadeIn">
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-fire"></i> مؤشرات ومعايير الطلب للسيارات الخمس الأوائل</span>
                        <span class="badge badge-purple">معدل الطلب المئوي</span>
                    </div>
                    <div class="demand-list">
                        <?php 
                        foreach($topCars as $tc): 
                            $demandPercent = $totalTopBookings > 0 ? round(($tc['count'] / $totalTopBookings) * 100) : 0;
                        ?>
                        <div class="demand-item">
                            <div class="demand-header">
                                <span class="demand-car-name"><?= $tc['car_name'] ?> <span style="font-weight:normal; font-size:12px; color:var(--text-muted);">(<?= $tc['car_model'] ?>)</span></span>
                                <span class="demand-meta"><?= $tc['count'] ?> حجز | <?= $demandPercent ?>% من الأكثر طلباً</span>
                            </div>
                            <div class="demand-bar">
                                <div class="demand-fill" style="width: <?= $demandPercent ?>%;"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($topCars)) echo "<p style='text-align:center; opacity:0.4;'>لا توجد بيانات حجوزات مسجلة</p>"; ?>
                    </div>
                </div>
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-chart-pie"></i> التحليل الدائري لنسب الطلب للسيارات</span>
                    </div>
                    <div class="chart-wrapper pie-container">
                        <canvas id="topCarsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed top list table -->
            <div class="table-card animate__animated animate__fadeIn">
                <div class="table-header-row">
                    <h3 style="font-weight:900;"><i class="fas fa-star" style="color:var(--primary); margin-left:10px;"></i> قائمة السيارات الأكثر كفاءة وتشغيلاً وعائدات</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>السيارة</th>
                                <th>الماركة / الموديل</th>
                                <th>عدد مرات الحجز والطلب</th>
                                <th>العائد المالي المحقق</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (!empty($topCars)):
                                foreach($topCars as $car):
                            ?>
                            <tr>
                                <td><strong><?= $car['car_name'] ?></strong></td>
                                <td><?= $car['brand'] ?> (<?= $car['car_model'] ?>)</td>
                                <td><span class="badge badge-purple"><?= $car['count'] ?> مرات حجز</span></td>
                                <td><strong style="color:var(--success);"><?= number_format($car['total_rev']) ?> ر.س</strong></td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="4" style="text-align:center; opacity:0.5;">لا توجد بيانات حجوزات كافية لإجراء التحليل</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- ==================== TAB 6: PAYMENTS & FINANCIALS ==================== -->
        <?php if ($report_type == 'payments'): ?>
            <!-- Highlight Peak Month -->
            <div class="peak-month-banner animate__animated animate__fadeIn" style="margin-bottom: 25px;">
                <div class="peak-content">
                    <h4><i class="fas fa-trophy"></i> الشهر الأعلى إيراداً وتحصيلاً</h4>
                    <h2><?= $peakMonthName ?></h2>
                    <p>المبلغ المحصل خلال هذا الشهر: <strong style="color:var(--primary); font-size:18px;"><?= number_format($maxMonthVal) ?> ر.س</strong></p>
                </div>
                <div class="peak-icon">
                    <i class="fas fa-crown"></i>
                </div>
            </div>

            <div class="stats-grid animate__animated animate__fadeIn">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>إجمالي إيرادات المدة</h3>
                        <div class="num"><?= number_format($totalRevenue) ?> ر.س</div>
                        <span class="percent plus">مدفوعة ومحققة</span>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-wallet"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>مبالغ قيد الانتظار</h3>
                        <div class="num"><?= number_format($pendingRevenue) ?> ر.س</div>
                        <span class="percent warn">بانتظار التحقق من الإشعار</span>
                    </div>
                    <div class="stat-icon amber"><i class="fas fa-history"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>الشهر الأعلى دخلاً</h3>
                        <div class="num" style="font-size:22px;"><?= $peakMonthName ?></div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-calendar-star"></i></div>
                </div>
            </div>

            <div class="analytics-row animate__animated animate__fadeIn">
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-chart-line"></i> المنحنى التحليلي التفصيلي للإيرادات الشهرية</span>
                        <span class="badge badge-green">تحليل مالي</span>
                    </div>
                    <div class="chart-wrapper bar-container">
                        <canvas id="paymentsTrendLineChart"></canvas>
                    </div>
                </div>
                <div class="card">
                    <div class="card-title">
                        <span><i class="fas fa-chart-pie"></i> نسبة الدفع المقبولة مقارنة بالانتظار</span>
                    </div>
                    <div class="chart-wrapper pie-container">
                        <canvas id="paymentsRatioChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Complete Payments Log table -->
            <div class="table-card animate__animated animate__fadeIn">
                <div class="table-header-row">
                    <h3 style="font-weight:900;"><i class="fas fa-file-invoice-dollar" style="color:var(--primary); margin-left:10px;"></i> سجل وحالة المدفوعات والتحويلات التفصيلي للمدة</h3>
                    <div class="table-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="paymentsSearchInput" onkeyup="filterTable('paymentsSearchInput', 'paymentsTableBody')" placeholder="بحث باسم العميل أو الطريقة...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>معرف الدفعة</th>
                                <th>معرف الحجز</th>
                                <th>اسم العميل</th>
                                <th>سيارة العميل</th>
                                <th>تاريخ الدفعة</th>
                                <th>طريقة الدفع</th>
                                <th>المبلغ المالي</th>
                                <th>حالة الدفع</th>
                            </tr>
                        </thead>
                        <tbody id="paymentsTableBody">
                            <?php 
                            $paymentsLogQuery = "SELECT p.*, b.cust_name, c.car_name 
                                                 FROM payments p 
                                                 JOIN bookings b ON p.booking_Id = b.booking_Id 
                                                 JOIN cars c ON b.car_Id = c.car_Id 
                                                 WHERE 1=1 $payment_date_where 
                                                 ORDER BY p.payment_Id DESC";
                            $paymentsList = $conn->query($paymentsLogQuery);
                            if ($paymentsList && $paymentsList->num_rows > 0):
                                while($pay = $paymentsList->fetch_assoc()):
                                    $pStyle = 'badge-green';
                                    if ($pay['status'] == 'قيد الانتظار') $pStyle = 'badge-amber';
                                    if ($pay['status'] == 'فشل') $pStyle = 'badge-red';
                            ?>
                            <tr>
                                <td><span style="font-family:monospace; font-weight:bold;">#PAY-<?= $pay['payment_Id'] ?></span></td>
                                <td><span style="font-family:monospace;">#BKG-<?= $pay['booking_Id'] ?></span></td>
                                <td><strong><?= $pay['cust_name'] ?></strong></td>
                                <td><?= $pay['car_name'] ?></td>
                                <td><?= $pay['payment_date'] ?></td>
                                <td><span class="badge badge-purple"><i class="fas fa-money-bill-wave"></i> <?= $pay['method'] ?></span></td>
                                <td><strong><?= number_format($pay['amount']) ?> ر.س</strong></td>
                                <td><span class="badge <?= $pStyle ?>"><?= $pay['status'] ?></span></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="8" style="text-align:center; opacity:0.5;">لا توجد مدفوعات مسجلة في هذه المدة الزمنية المحددة</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- Official PDF/Print Footer -->
    <div class="print-footer">
        <p>نظام أوتو كار (AutoCar) لإدارة السيارات والتقارير المالية. جميع الحقوق محفوظة © <?= date('Y') ?></p>
        <p style="font-size:8px; opacity:0.8; margin-top:2px;">تم إنشاء هذا المستند الرسمي آلياً بناءً على طلب من المدير المسؤول.</p>
    </div>

    <script>
        // Custom interactive table search filtering function
        function filterTable(inputId, tbodyId) {
            let input = document.getElementById(inputId);
            let filter = input.value.toLowerCase();
            let tbody = document.getElementById(tbodyId);
            let rows = tbody.getElementsByTagName("tr");
            
            for (let i = 0; i < rows.length; i++) {
                let showRow = false;
                let cells = rows[i].getElementsByTagName("td");
                for (let j = 0; j < cells.length; j++) {
                    if (cells[j]) {
                        let textValue = cells[j].textContent || cells[j].innerText;
                        if (textValue.toLowerCase().indexOf(filter) > -1) {
                            showRow = true;
                            break;
                        }
                    }
                }
                rows[i].style.display = showRow ? "" : "none";
            }
        }

        // Percentage Tooltip configuration for Chart.js
        const percentTooltipConfig = {
            callbacks: {
                label: function(context) {
                    let label = context.label || '';
                    if (label) {
                        label += ': ';
                    }
                    let sum = context.dataset.data.reduce((a, b) => a + b, 0);
                    let val = context.raw;
                    let percent = sum > 0 ? ((val / sum) * 100).toFixed(1) : 0;
                    label += val + ' (' + percent + '%)';
                    return label;
                }
            }
        };

        // Render charts once DOM is fully loaded
        document.addEventListener("DOMContentLoaded", function () {
            const currentLang = localStorage.getItem('lang') || 'ar';
            const isEn = currentLang === 'en';
            const monthLabels = isEn ? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] : ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
            const carsStatusLabels = isEn ? ['Available', 'Booked', 'Out of Service'] : ['متاح', 'محجوز', 'خارج الخدمة'];
            const bookingsPieLabels = isEn ? ['Completed', 'Confirmed', 'Pending', 'Canceled'] : ['مكتمل', 'مؤكد', 'قيد الانتظار', 'ملغي'];
            const usersPolarLabels = isEn ? ['Active', 'Disabled'] : ['حساب نشط', 'حساب معطل'];
            const paymentsRatioLabels = isEn ? ['Fully Paid', 'Pending & Verification'] : ['محصل بالكامل (مدفوع)', 'قيد الانتظار والتحقق'];
            
            // Global Chart.js configuration for traditional white-green layout
            Chart.defaults.color = '#2c3e50';
            Chart.defaults.borderColor = 'rgba(0, 0, 0, 0.08)';
            
            // ==================== TAB 1: ALL OVERVIEW CHARTS ====================
            <?php if ($report_type == 'all'): ?>
                // payments trend monthly bar chart
                const ctxAllPayments = document.getElementById('allPaymentsChart').getContext('2d');
                new Chart(ctxAllPayments, {
                    type: 'bar',
                    data: {
                        labels: monthLabels,
                        datasets: [{
                            label: isEn ? 'Total Receipts (SAR)' : 'إجمالي المقبوضات (ر.س)',
                            data: <?php echo json_encode(array_values($allMonthsData)); ?>,
                            backgroundColor: 'rgba(1, 210, 142, 0.4)',
                            borderColor: '#01d28e',
                            borderWidth: 2,
                            borderRadius: 6,
                            hoverBackgroundColor: 'rgba(1, 210, 142, 0.85)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' } },
                            x: { grid: { display: false } }
                        }
                    }
                });

                // cars pie chart
                const ctxAllCars = document.getElementById('allCarsPieChart').getContext('2d');
                new Chart(ctxAllCars, {
                    type: 'doughnut',
                    data: {
                        labels: carsStatusLabels,
                        datasets: [{
                            data: [<?= $availableCars ?>, <?= $bookedCars ?>, <?= $maintenanceCars ?>],
                            backgroundColor: ['#01d28e', '#ffca28', '#ff4757'],
                            borderWidth: 3,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'Cairo', weight: 'bold' } } },
                            tooltip: percentTooltipConfig
                        },
                        cutout: '65%'
                    }
                });
            <?php endif; ?>

            // ==================== TAB 2: CARS CHARTS ====================
            <?php if ($report_type == 'cars'): ?>
                const ctxCarsTab = document.getElementById('carsTabPieChart').getContext('2d');
                new Chart(ctxCarsTab, {
                    type: 'pie',
                    data: {
                        labels: carsStatusLabels,
                        datasets: [{
                            data: [<?= $availableCars ?>, <?= $bookedCars ?>, <?= $maintenanceCars ?>],
                            backgroundColor: ['#01d28e', '#ffca28', '#ff4757'],
                            borderWidth: 3,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'Cairo', weight: 'bold' } } },
                            tooltip: percentTooltipConfig
                        }
                    }
                });
            <?php endif; ?>

            // ==================== TAB 3: BOOKINGS CHARTS ====================
            <?php if ($report_type == 'bookings'): ?>
                // Bookings line trend chart
                const ctxBookingsTrend = document.getElementById('bookingsMonthlyChart').getContext('2d');
                new Chart(ctxBookingsTrend, {
                    type: 'line',
                    data: {
                        labels: monthLabels,
                        datasets: [{
                            label: isEn ? 'Number of Bookings' : 'عدد الحجوزات',
                            data: <?php echo json_encode(array_values($allMonthsBookings)); ?>,
                            borderColor: '#8b5cf6',
                            backgroundColor: 'rgba(139, 92, 246, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.3,
                            pointBackgroundColor: '#8b5cf6'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' } },
                            x: { grid: { display: false } }
                        }
                    }
                });

                // bookings pie status chart
                const ctxBookingsPie = document.getElementById('bookingsTabPieChart').getContext('2d');
                new Chart(ctxBookingsPie, {
                    type: 'doughnut',
                    data: {
                        labels: bookingsPieLabels,
                        datasets: [{
                            data: [<?= $completedBookings ?>, <?= $confirmedBookings ?>, <?= $pendingBookings ?>, <?= $canceledBookings ?>],
                            backgroundColor: ['#01d28e', '#3498db', '#ffca28', '#ff4757'],
                            borderWidth: 3,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'Cairo', weight: 'bold' } } },
                            tooltip: percentTooltipConfig
                        },
                        cutout: '65%'
                    }
                });
            <?php endif; ?>

            // ==================== TAB 4: USERS CHARTS ====================
            <?php if ($report_type == 'users'): ?>
                const ctxUsersTab = document.getElementById('usersTabChart').getContext('2d');
                new Chart(ctxUsersTab, {
                    type: 'polarArea',
                    data: {
                        labels: usersPolarLabels,
                        datasets: [{
                            data: [<?= $activeUsers ?>, <?= $inactiveUsers ?>],
                            backgroundColor: ['rgba(1, 210, 142, 0.65)', 'rgba(255, 71, 87, 0.65)'],
                            borderColor: ['#01d28e', '#ff4757'],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'Cairo', weight: 'bold' } } },
                            tooltip: percentTooltipConfig
                        },
                        scales: {
                            r: { grid: { color: 'rgba(0, 0, 0, 0.05)' }, ticks: { display: false } }
                        }
                    }
                });
            <?php endif; ?>

            // ==================== TAB 5: TOP CARS CHARTS ====================
            <?php if ($report_type == 'top_cars'): ?>
                const ctxTopCars = document.getElementById('topCarsChart').getContext('2d');
                new Chart(ctxTopCars, {
                    type: 'doughnut',
                    data: {
                        labels: <?php echo json_encode(array_column($topCars, 'car_name')); ?>,
                        datasets: [{
                            data: <?php echo json_encode(array_column($topCars, 'count')); ?>,
                            backgroundColor: ['#8b5cf6', '#3498db', '#01d28e', '#ffca28', '#ff4757'],
                            borderWidth: 3,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'Cairo', weight: 'bold' } } },
                            tooltip: percentTooltipConfig
                        },
                        cutout: '60%'
                    }
                });
            <?php endif; ?>

            // ==================== TAB 6: PAYMENTS CHARTS ====================
            <?php if ($report_type == 'payments'): ?>
                // payments monthly revenue trend line chart
                const ctxPaymentsTrend = document.getElementById('paymentsTrendLineChart').getContext('2d');
                new Chart(ctxPaymentsTrend, {
                    type: 'line',
                    data: {
                        labels: monthLabels,
                        datasets: [{
                            label: isEn ? 'Collected Amounts (SAR)' : 'المبالغ المحصلة (ر.س)',
                            data: <?php echo json_encode(array_values($allMonthsData)); ?>,
                            borderColor: '#01d28e',
                            backgroundColor: 'rgba(1, 210, 142, 0.08)',
                            borderWidth: 4,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#01d28e',
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' } },
                            x: { grid: { display: false } }
                        }
                    }
                });

                // payments ratio pie chart
                const ctxPaymentsRatio = document.getElementById('paymentsRatioChart').getContext('2d');
                new Chart(ctxPaymentsRatio, {
                    type: 'pie',
                    data: {
                        labels: paymentsRatioLabels,
                        datasets: [{
                            data: [<?= $totalRevenue ?>, <?= $pendingRevenue ?>],
                            backgroundColor: ['#01d28e', '#ffca28'],
                            borderWidth: 3,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'Cairo', weight: 'bold' } } },
                            tooltip: percentTooltipConfig
                        }
                    }
                });
            <?php endif; ?>

        });
    </script>
<script src="../admin/assets/js/i18n.js"></script>
</body>
</html>
