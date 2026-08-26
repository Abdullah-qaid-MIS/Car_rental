<?php
include 'db.php';
$lang = require __DIR__ . '/../website/lang/ar.php';
$menu = require __DIR__ . '/../website/lang/menu.php';
$currentPage = basename($_SERVER['PHP_SELF']);
if (!function_exists('t')) {
  function t($key) {
    global $lang;
    return $lang[$key] ?? $key;
  }
}
require __DIR__ . '/../website/helpers/menu.php';

$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);
    
    $notification_title = "رسالة تواصل جديدة من: " . $name;
    $notification_message = "الموضوع: " . $subject . "\nالرسالة: " . $message . "\nالبريد: " . $email;
    $type = "contact";
    
    $conn->begin_transaction();
    try {
        // 1. Insert into notifications
        $stmt_notif = $conn->prepare("INSERT INTO notifications (title, message, type) VALUES (?, ?, ?)");
        $stmt_notif->bind_param("sss", $notification_title, $notification_message, $type);
        $stmt_notif->execute();
        
        // 2. Insert into messages
        $full_message_body = "الموضوع: " . $subject . "\n" . $message;
        $stmt_msg = $conn->prepare("INSERT INTO messages (full_name, email, message, status) VALUES (?, ?, ?, 'new')");
        $stmt_msg->bind_param("sss", $name, $email, $full_message_body);
        $stmt_msg->execute();
        
        $conn->commit();
        $message_sent = true;
    } catch (Exception $e) {
        $conn->rollback();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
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
          <ul class="navbar-nav ml-auto"><?php echo render_nav_menu($menu['nav'], $currentPage); ?></ul>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->
    
    <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('../website/images/bg_3.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
          <div class="col-md-9 ftco-animate pb-5">
             	<p class="breadcrumbs"><span class="mr-2"><a href="index.php"><?php echo t('home'); ?> <i class="ion-ios-arrow-forward"></i></a></span> <span><?php echo t('contact'); ?> <i class="ion-ios-arrow-forward"></i></span></p>
              <h1 class="mb-3 bread"><?php echo t('contact_page_title'); ?></h1>
          </div>
        </div>
      </div>
    </section>

   <section class="ftco-section contact-section">
      <div class="container">
        <div class="row d-flex mb-5 contact-info">
        	<div class="col-md-4">
        		<div class="row mb-5">
		          <div class="col-md-12">
		          	<div class="border w-100 p-4 rounded mb-2 d-flex">
			          	<div class="icon mr-3">
			          		<span class="icon-map-o"></span>
			          	</div>
			            <p><span>العنوان:</span> مدينة تعز شارع جمال</p>
			          </div>
		          </div>
		          <div class="col-md-12">
		          	<div class="border w-100 p-4 rounded mb-2 d-flex">
			          	<div class="icon mr-3">
			          		<span class="icon-mobile-phone"></span>
			          	</div>
			            <p><span>الهاتف:</span> <a href="tel://1234567920">+967 773 773 172</a></p>
			          </div>
		          </div>
		          <div class="col-md-12">
		          	<div class="border w-100 p-4 rounded mb-2 d-flex">
			          	<div class="icon mr-3">
			          		<span class="icon-envelope-o"></span>
			          	</div>
			            <p><span>البريد الألكتروني:</span> <a href="mailto:info@yoursite.com"> mohanadalmaqtri2028@gmail.com </a></p>
			          </div>
		          </div>
		        </div>
          </div>
          <div class="col-md-8 block-9 mb-md-5">
            <?php if ($message_sent): ?>
                <div class="alert alert-success">تم إرسال رسالتك بنجاح! ستظهر في الإشعارات لدى الإدارة.</div>
            <?php endif; ?>
            <form action="contact.php" method="POST" class="glass-card p-5 contact-form">
              <div class="form-group">
                <input type="text" name="name" class="form-control" placeholder="الأسم" required>
              </div>
              <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="البريد الألكتروني" required>
              </div>
              <div class="form-group">
                <input type="text" name="subject" class="form-control" placeholder="الموضوع" required>
              </div>
              <div class="form-group">
                <textarea name="message" id="" cols="30" rows="7" class="form-control" placeholder="الوصف" required></textarea>
              </div>
              <div class="form-group">
                <input type="submit" name="send_message" value="Send Message" class="btn btn-primary py-3 px-5">
              </div>
            </form>
          </div>
        </div>
        <div class="row justify-content-center">
        	<div class="col-md-12">
        		<div id="map" class="bg-white"></div>
        	</div>
        </div>
      </div>
    </section>>
	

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
    </footer>
    >
    
  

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
    
  <script src="../admin/assets/js/i18n.js"></script>
</body>
</html>
