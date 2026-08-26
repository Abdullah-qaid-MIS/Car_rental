# 🏎️ أوتو كار | Auto Car - Showroom & Rental Management System

<p align="center">
  <img src="admin/banner.png" alt="Auto Car Banner" width="100%" style="border-radius: 10px;">
</p>

<p align="center">
  <b>واجهة عرض رقمية تفاعلية للعملاء ونظام إداري متكامل لحجوزات ومعارض السيارات</b><br>
  Interactive Customer Vehicle Browsing & Comprehensive Rental Management System.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.4%2B%20%7C%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JS">
  <img src="https://img.shields.io/badge/PHPMailer-Integrated-green?style=for-the-badge" alt="PHPMailer">
</p>

---

## 📌 نبذة عن المشروع | Overview

**أوتو كار (Auto Car)** هو نظام مزدوج يجمع بين **موقع إلكتروني جاذب للعملاء** لاستعراض واستطلاع أسطول السيارات المتاحة بكل سهولة، وبين **نظام احترافي لإدارة الحجوزات** والعمليات التشغيلية الخاصة بمعارض تأجير السيارات. 
تم تصميم النظام بأسلوب عصري ليوفر واجهة مستخدم (UI) سلسة تمكّن العميل من اختيار السيارة وحجزها في ثوانٍ، بالإضافة إلى لوحة تحكم إدارية شاملة تمنح أصحاب المعارض السيطرة الكاملة على الأسطول، طلبات الحجز، بيانات العملاء، والتقارير المالية.

---

## ✨ المميزات الرئيسية | Main Features

### 👤 لوحة تحكم العملاء (User Dashboard):
* **استعراض أسطول السيارات:** عرض السيارات المتاحة مع فلترة متقدمة حسب الفئة، السعر، والمواصفات.
* **حجز فورى ومباشر:** تقديم طلبات الحجز وتحديد التواريخ وطباعة الفواتير/الإيصالات.
* **إدارة الحساب الشخصي:** التعديل على الملف الشخصي، متابعة حالة الحجوزات، وإلغاء الحجز عند الحاجة.
* **نظام التقييمات والمراجعات:** إمكانية تقييم السيارات وإضافة آراء العملاء.
* **نظام الإشعارات:** تلقي تنبيهات حالة طلب الحجز والإشعارات الإدارية.
* **وضع الصيانة التلقائي:** شاشة صيانة جذابة ومؤمنة في حال تفعيل وضع الصيانة.

### 🛡️ لوحة التحكم الإدارية (Admin Dashboard):
* **إدارة أسطول السيارات:** إضافة، تعديل، حذف، وتغيير حالة السيارة (متاحة، محجوزة، تحت الصيانة).
* **إدارة الحجوزات:** الموافقة على الطلبات، تأكيد الحجز، إلغاء، وتأكيد إرجاع السيارة.
* **إدارة المستخدمين والأذونات:** متابعة حسابات العملاء والصلاحيات.
* **سجل الزوار والرسائل:** متابعة استفسارات العملاء ورسائل صفحة "تواصل معنا".
* **تقارير وإحصائيات شمولية:** رسوم بيانية وتصدير التقارير لتتبع الأداء المالي والعمليات.
* **إرسال بريد إلكتروني تلقائي:** مدمج مع مكتبة **PHPMailer** لإرسال تأكيدات الحجز واستعادة كلمة المرور عبر SMTP.

---

## 📂 هيكلية المشروع | Directory Structure

```files
Final_System/
├── admin/                    # لوحة التحكم الإدارية وواجهاتها
│   ├── assets/               # ملفات التنسيق SCSS/CSS والسكربتات والصور
│   ├── dashboardadd.html     # إضافة سيارة جديدة
│   ├── editcar1.html         # تعديل بيانات سيارة
│   ├── edituser1.html        # تعديل بيانات مستخدم
│   ├── index.html            # الصفحة الرئيسية للوحة التحكم
│   ├── login.html            # صفحة تسجيل دخول الأدمن
│   └── reviews.html          # إدارة التقييمات والمراجعات
├── config/                   # خدمات الخلفية (Backend APIs & Configs)
│   ├── api_cars.php          # RESTful API للسيارات
│   ├── api_bookings.php      # RESTful API للحجوزات
│   ├── api_users.php         # RESTful API للمستخدمين
│   ├── api_dashboard_data.php # بيانات وإحصائيات لوحة التحكم
│   ├── db.php                # الاتصال بقاعدة البيانات MySQL
│   ├── process_booking.php   # معالجة طلبات الحجز
│   └── update_profile.php    # تحديث بيانات البروفايل
├── libs/                     # المكتبات الخارجية
│   └── PHPMailer/            # مكتبة إرسال البريد الإلكتروني
├── car_rental_db.sql         # مخطط قاعدة البيانات الشامل
├── index.php                 # البوابة الرئيسية للتطبيق
└── user_dashboard.html       # لوحة تحكم المستخدم والعميل
```

---

## 🚀 طريقة التشغيل والتركيب | Installation & Setup

### 1️⃣ المتطلبات الأساسية (Prerequisites):
* خادم محلي مثل **XAMPP** أو **WAMP** أو **MAMP** (دعم PHP 7.4+ و MySQL).
* متصفح حديث (Chrome, Firefox, Edge).

### 2️⃣ خطوات التركيب:
1. قم باستنساخ المستودع (Clone) أو تنزيله إلى مجلد `htdocs`:
   ```bash
   git clone https://github.com/abood999888-coder/car_showroom.git
   ```

2. قم بتشغيل خادم **Apache** و **MySQL** من برنامج XAMPP.

3. افتح **phpMyAdmin** عبر المتصفح: `http://localhost/phpmyadmin`

4. أنشئ قاعدة بيانات جديدة باسم: `car_rental_db`

5. قم باستيراد (Import) ملف قاعدة البيانات المرفق: `car_rental_db.sql`

6. افحص ملف الاتصال بقاعدة البيانات في `config/db.php` للتأكد من بيانات الاتصال:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $dbname = "car_rental_db";
   ```

7. افتح التطبيق عبر المتصفح:
   `http://localhost/car_showroom/` أو `http://localhost/Final_System/`

---

## 📡 واجهات البرمجة | RESTful API Endpoints

النظام يعتمد على إندبوينتس منظمة لإرسال واستقبال البيانات بصيغة JSON:

| الإندبوينت | الوصف |
| :--- | :--- |
| `GET /config/api_cars.php` | جلب قائمة السيارات المتاحة والفلترة |
| `POST /config/process_booking.php` | إنشاء طلب حجز جديد |
| `GET /config/api_user_bookings.php` | جلب حجوزات المستخدم الحالي |
| `GET /config/api_dashboard_data.php` | إحصائيات عامة للإدارة |
| `POST /config/login_handler.php` | تسجيل الدخول والمصادقة |

---

## ⚖️ حقوق الملكية الفكرية | Copyright & License

> [!WARNING]
> **جميع الحقوق محفوظة © 2026 لـ abood999888-coder**

هذا النظام محمي بموجب قوانين حقوق الملكية الفكرية. يُمنع منعاً باتاً:
- ❌ **النسخ أو إعادة النشر** لأي جزء من الكود البرمجي دون إذن مسبق.
- ❌ **التعديل أو التطوير** على النظام بغرض إعادة بيعه أو توزيعه.
- ❌ **السرقة الفكرية** أو استخدام النظام لأغراض تجارية دون الحصول على ترخيص رسمي من المطور.

أي انتهاك لهذه الحقوق يعرض صاحبه للمساءلة القانونية. للإستفسار أو طلب ترخيص، يرجى التواصل مع المطور مباشرة عبر الرقم: **00967773773712** (واتساب أو اتصال).

---

<p align="center">
  <img src="https://img.shields.io/badge/Copyright-All%20Rights%20Reserved-red?style=for-the-badge&logo=adguard&logoColor=white" alt="Copyright">
  <br><br>
  تم التطوير بشغف وحماية بواسطة <b>abood999888-coder</b> 🚀
</p>
