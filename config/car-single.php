<?php
include 'db.php';
$lang = require __DIR__ . '/../admin/assets/lang/ar.php';
$menu = require __DIR__ . '/../admin/assets/lang/menu.php';
$currentPage = basename($_SERVER['PHP_SELF']);

if (!function_exists('t')) {
    function t($key) {
        global $lang;
        return $lang[$key] ?? $key;
    }
}
require __DIR__ . '/../admin/assets/helpers/menu.php';

$car = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM cars WHERE car_Id = $id");
    $car = $res->fetch_assoc();
}

if (!$car) {
    die("السيارة غير موجودة.");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <title><?= htmlspecialchars($car['car_name']) ?> - أوتو كار</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../admin/assets/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="../admin/assets/css/animate.css">
    <link rel="stylesheet" href="../admin/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../admin/assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="../admin/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="../admin/assets/css/aos.css">
    <link rel="stylesheet" href="../admin/assets/css/ionicons.min.css">
    <link rel="stylesheet" href="../admin/assets/css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="../admin/assets/css/jquery.timepicker.css">
    <link rel="stylesheet" href="../admin/assets/css/flaticon.css">
    <link rel="stylesheet" href="../admin/assets/css/icomoon.css">
    <link rel="stylesheet" href="../admin/assets/css/style.css">
    <style>body{font-family:'Cairo',sans-serif; direction: rtl; text-align: right;}</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo t('site_brand'); ?></a>
            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto"><?php echo render_nav_menu($menu['nav'], $currentPage); ?></ul>
            </div>
        </div>
    </nav>

    <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('../website/images/bg_3.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
          <div class="col-md-9 ftco-animate pb-5">
            <h1 class="mb-3 bread"><?= htmlspecialchars($car['car_name']) ?></h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section ftco-car-details">
      <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="car-details">
                    <div class="img rounded" style="background-image: url(<?= !empty($car['car_img']) ? 'data:image/jpeg;base64,'.base64_encode($car['car_img']) : '../website/images/bg_1.jpg' ?>); height: 500px; background-size: cover;"></div>
                    <div class="text text-center">
                        <span class="subheading"><?= htmlspecialchars($car['brand']) ?></span>
                        <h2><?= htmlspecialchars($car['car_name']) ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
          <div class="col-md-4 d-flex align-self-stretch ftco-animate mb-3">
            <div class="media block-6 services w-100">
              <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-dashboard"></span></div>
                    <div class="text"><h3 class="heading mb-0 pl-3">الموديل<span><?= htmlspecialchars($car['car_model']) ?></span></h3></div>
                </div>
              </div>
            </div>      
          </div>
          <div class="col-md-4 d-flex align-self-stretch ftco-animate mb-3">
            <div class="media block-6 services w-100">
              <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-pistons"></span></div>
                    <div class="text"><h3 class="heading mb-0 pl-3">السنة<span><?= $car['car_year'] ?></span></h3></div>
                </div>
              </div>
            </div>      
          </div>
          <div class="col-md-4 d-flex align-self-stretch ftco-animate mb-3">
            <div class="media block-6 services w-100">
              <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-car-seat"></span></div>
                    <div class="text"><h3 class="heading mb-0 pl-3">السعر اليومي<span><?= number_format($car['Price'], 0) ?> ر.س</span></h3></div>
                </div>
              </div>
            </div>      
          </div>
          <div class="col-md-4 d-flex align-self-stretch ftco-animate mb-3">
            <div class="media block-6 services w-100">
              <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-diesel"></span></div>
                    <div class="text"><h3 class="heading mb-0 pl-3">نوع الوقود<span><?= htmlspecialchars($car['fuel_type']) ?></span></h3></div>
                </div>
              </div>
            </div>      
          </div>
          <div class="col-md-4 d-flex align-self-stretch ftco-animate mb-3">
            <div class="media block-6 services w-100">
              <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-car-seat"></span></div>
                    <div class="text"><h3 class="heading mb-0 pl-3">عدد المقاعد<span><?= $car['seats'] ?? 4 ?></span></h3></div>
                </div>
              </div>
            </div>      
          </div>
          <div class="col-md-4 d-flex align-self-stretch ftco-animate mb-3">
            <div class="media block-6 services w-100">
              <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-dashboard"></span></div>
                    <div class="text"><h3 class="heading mb-0 pl-3">ناقل الحركة<span><?= htmlspecialchars($car['transmission'] ?? 'أوتوماتيك') ?></span></h3></div>
                </div>
              </div>
            </div>      
          </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="tab-content">
                    <div class="tab-pane fade show active">
                        <div class="row">
                            <div class="col-md-12">
                                <h3>الوصف:</h3>
                                <p><?= nl2br(htmlspecialchars($car['description'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </section>

    <footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md-12 text-center">
            <h2 class="ftco-heading-2"><a href="#" class="logo">أوتو<span>كار</span></a></h2>
            <p>جميع الحقوق محفوظة &copy; <?= date('Y') ?></p>
          </div>
        </div>
      </div>
    </footer>

    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>

    <script src="../admin/assets/js/jquery.min.js"></script>
    <script src="../admin/assets/js/bootstrap.min.js"></script>
    <script src="../admin/assets/js/aos.js"></script>
    <script src="../admin/assets/js/main.js"></script>
<script src="../admin/assets/js/i18n.js"></script>
</body>
</html>
