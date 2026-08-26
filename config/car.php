<?php
include 'db.php';
$menu = require __DIR__ . '/../website/lang/menu.php';
$lang = require __DIR__ . '/../website/lang/ar.php';
if (!function_exists('t')) {
	function t($key) {
		global $lang;
		return $lang[$key] ?? $key;
	}
}
$currentPage='car.php';
require_once __DIR__.'/../website/helpers/menu.php';

$carsResult = $conn->query("SELECT * FROM cars WHERE status = 'متاح' AND quantity > 0");
?>
<!DOCTYPE html>
<html lang="ar"dir="rtl">
  <head>
	<title><?php echo t('site_title'); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
	<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../website/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="../website/css/animate.css">
    
    <link rel="stylesheet" href="../website/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../website/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="../website/css/magnific-popup.css">

    <link rel="stylesheet" href="../website/css/aos.css">

    <link rel="stylesheet" href="../website/css/ionicons.min.css">

    <link rel="stylesheet" href="../website/css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="../website/css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="../website/css/flaticon.css">
    <link rel="stylesheet" href="../website/css/icomoon.css">
	<link rel="stylesheet" href="../website/css/style.css">
    <link rel="stylesheet" href="../website/css/modern.css">
	<style>body{font-family:'Cairo',sans-serif;}</style>
	<style>
        body {
            direction: rtl;
            text-align: right;
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body class="bg-dark">
  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php"><?php echo t('site_brand'); ?></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="oi oi-menu"></span> <?php echo t('menu_toggle'); ?>
        </button>

        <div class="collapse navbar-collapse" id="ftco-nav">
            <ul class="navbar-nav ml-auto">
                <?php echo render_nav_menu($menu['nav'], $currentPage); ?>
            </ul>
        </div>
    </div>
</nav>
<!-- END nav -->
    </section>
	

		<section class="ftco-section bg-dark">
	  <div class="container">
	    <div class="row">
	      <?php if ($carsResult && $carsResult->num_rows > 0): ?>
            <?php while($row = $carsResult->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="car-wrap rounded ftco-animate glass-card">
                        <div class="img rounded d-flex align-items-end" style="background-image: url(<?= !empty($row['car_img']) ? 'data:image/jpeg;base64,'.base64_encode($row['car_img']) : 'images/car-1.jpg' ?>);"></div>
                        <div class="text">
                            <h2 class="mb-0"><a href="car-single.php?id=<?= $row['car_Id'] ?>"><?= htmlspecialchars($row['car_name']) ?></a></h2>
                            <div class="d-flex mb-3">
                                <span class="cat"><?= htmlspecialchars($row['brand']) ?></span>
                                <p class="price ml-auto">$<?= number_format($row['Price'], 0) ?> <span>/يوم</span></p>
                            </div>
                            <div class="d-flex mb-3" style="font-size: 14px; color: #b3b3b3;">
                                <span><i class="fas fa-users" style="color: #01d28e;"></i> <?= $row['seats'] ?? 4 ?> مقاعد</span>
                                <span class="ml-auto"><i class="fas fa-cogs" style="color: #01d28e;"></i> <?= $row['transmission'] ?? 'أوتوماتيك' ?></span>
                            </div>
                            <p class="d-flex mb-0 d-block">
                                <a href="#" 
                                    class="btn btn-primary py-2 mr-1 open-booking" 
                                    data-toggle="modal" 
                                    data-target="#bookingModal"
                                    data-id="<?= $row['car_Id'] ?>" 
                                    data-price="<?= $row['Price'] ?>" 
                                    data-name="<?= htmlspecialchars($row['car_name']) ?>">
                                    احجز الآن
                                </a>
                                <a href="car-single.php?id=<?= $row['car_Id'] ?>" class="btn btn-secondary py-2 ml-1">التفاصيل</a>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="col-12 text-center">
                <p>لا توجد سيارات متاحة حالياً</p>
            </div>
          <?php endif; ?>
	    </div>
	  </div>
	</section>
    

   
    <footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2"><a href="#" class="logo">أوتو<span>كار</span></a></h2>
              <p>وجهتكم ألاولئ في عالم تأجير السيارات نحن نسعئ دائما لتقديم تجربة قيادة تجمع بين الراحة وألامان سياراتنا متنوعه تلبي جميع احتياجاتكم.</p>
              <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
              </ul>
            </div>
          </div>      <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-5">
              <h2 class="ftco-heading-2">معلومات</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">من نحن</a></li>
                <li><a href="#" class="py-2 d-block">خدماتنا</a></li>
                <li><a href="#" class="py-2 d-block">الشروط والاحكام</a></li>
                <li><a href="#" class="py-2 d-block">ضمان افضل سعر</a></li>
                <li><a href="#" class="py-2 d-block">الخصوصية &amp; ملفات التعريف</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
             <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">دعم ألاعملاء</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">ألاسئلة الشائعة</a></li>
                <li><a href="#" class="py-2 d-block">خيارات الدفع</a></li>
                <li><a href="#" class="py-2 d-block">نصائح الحجز</a></li>
                <li><a href="#" class="py-2 d-block">كيف يعمل الموقع</a></li>
                <li><a href="#" class="py-2 d-block">اتصل بنا</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
            	<h2 class="ftco-heading-2">هل لديك سؤال?</h2>
            	<div class="block-23 mb-3">
	              <ul>
	                <li><span class="icon icon-map-marker"></span><span class="text">تعز شارع جمال  </span></li>
	                <li><a href="#"><span class="icon icon-phone"></span><span class="text">+967 773 773 172</span></a></li>
	                <li><a href="#"><span class="icon icon-envelope"></span><span class="text">mohanadalmaqtri2028@gmail.com</span></a></li>
	              </ul>
	            </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">

            
  حقوق النشر &copy; <script>document.write(new Date().getFullYear());</script> جميع الحقوق محفوظة

          </div>
        </div>
      </div>
    </foote
    
  

  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="../website/js/jquery.min.js"></script>
  <script src="../website/js/jquery-migrate-3.0.1.min.js"></script>
  <script src="../website/js/popper.min.js"></script>
  <script src="../website/js/bootstrap.min.js"></script>
  <script src="../website/js/jquery.easing.1.3.js"></script>
  <script src="../website/js/jquery.waypoints.min.js"></script>
  <script src="../website/js/jquery.stellar.min.js"></script>
  <script src="../website/js/owl.carousel.min.js"></script>
  <script src="../website/js/jquery.magnific-popup.min.js"></script>
  <script src="../website/js/aos.js"></script>
  <script src="../website/js/jquery.animateNumber.min.js"></script>
  <script src="../website/js/bootstrap-datepicker.js"></script>
  <script src="../website/js/jquery.timepicker.min.js"></script>
  <script src="../website/js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="../website/js/google-map.js"></script>
  <script src="../website/js/main.js"></script>
  
    id="bookingModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.7);">
     style="background:#fff; width:90%; max-width:500px; margin:50px auto; padding:20px; border-radius:10px; direction:rtl; text-align:right;">
  <div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content text-right" dir="rtl">
      <div class="modal-header">
        <h5 class="modal-title">تأكيد الحجز: <span id="carNameDisplay"></span></h5>
      </div>
      <form action="confirm_booking.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label>رقم السيارة (ID):</label>
            <input type="text" name="car_id" id="modal_car_id" class="form-control" readonly>
          </div>

          <div class="row">
            <div class="col-6">
              <label>تاريخ البداية:</label>
              <input type="date" id="start_date" name="start_date" class="form-control" required>
            </div>
            <div class="col-6">
              <label>تاريخ النهاية:</label>
              <input type="date" id="end_date" name="end_date" class="form-control" required>
            </div>
          </div>

          <div class="form-group mt-3">
            <label>نوع الحساب لتحويل المبلغ:</label>
            <select name="account_type" class="form-control">
              <option value="al-kuraimi">الكريمي (1234567)</option>
              <option value="yemen-bank">القطيبي (9876543)</option>
                 <option value="yemen-bank">النجم (9876543)</option>
            </select>
          </div>

          <div class="form-group">
            <label>صورة إشعار التحويل:</label>
            <input type="file" name="payment_receipt" class="form-control-file" accept="image/*" required>
          </div>

          <div class="alert alert-info">
            <strong>إجمالي السعر: </strong>
            <span id="total_price">0</span> $
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">تأكيد الحجز</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
        </div>
      </form>
    </div>
  </div>
</div>

</script>
 <style>
        body {
            direction: rtl;
            text-align: right;
            font-family: 'Cairo', sans-serif; /* بما أنك طلبت خط كايرو سابقاً */
        }
    </style>
	<script>
	$(document).ready(function() {
    let dailyPrice = 0;

    // عند فتح المودال، اجلب البيانات من الزر
    $('.open-booking').on('click', function() {
        const carId = $(this).data('id');
        const carName = $(this).data('name');
        dailyPrice = $(this).data('price');

        $('#modal_car_id').val(carId);
        $('#carNameDisplay').text(carName);
        calculateTotal(); // إعادة تصفير الحساب
    });

    // مراقبة تغيير التواريخ لحساب السعر تلقائياً
    $('#start_date, #end_date').on('change', function() {
        calculateTotal();
    });

    function calculateTotal() {
        const start = new Date($('#start_date').val());
        const end = new Date($('#end_date').val());

        if (start && end && end >= start) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // +1 لحساب يوم البداية
            const total = diffDays * dailyPrice;
            $('#total_price').text(total);
        } else {
            $('#total_price').text(0);
        }
    }
});
</script>
</head>
  <script src="../admin/assets/js/i18n.js"></script>
</body>
</html>
