<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once '../libs/PHPMailer/src/Exception.php';
require_once '../libs/PHPMailer/src/PHPMailer.php';
require_once '../libs/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$smtp_host = 'smtp.gmail.com';
$smtp_user = 'aa313465@gmail.com';
$smtp_pass = 'uebwcwmpjecsvccl';
$smtp_port = 465;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $email = $_POST['email'] ?? '';

    if (empty($email) && $action !== 'reset_password') {
        echo json_encode(['status' => 'error', 'message' => 'البريد الإلكتروني مطلوب']);
        exit;
    }

    if ($action === 'verify_email') {
        $stmt_u = $conn->prepare("SELECT Id FROM users WHERE email = ?");
        $stmt_u->bind_param("s", $email);
        $stmt_u->execute();
        $res_u = $stmt_u->get_result();

        $stmt_v = $conn->prepare("SELECT Id FROM visitors WHERE email = ?");
        $stmt_v->bind_param("s", $email);
        $stmt_v->execute();
        $res_v = $stmt_v->get_result();

        if ($res_u->num_rows > 0 || $res_v->num_rows > 0) {
            $token = bin2hex(random_bytes(32));
            $expires_at = date("Y-m-d H:i:s", strtotime('+1 hour'));

            $stmt_pr = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE token = VALUES(token), expires_at = VALUES(expires_at)");
            $stmt_pr->bind_param("sss", $email, $token, $expires_at);
            $stmt_pr->execute();

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = $smtp_host;
                $mail->SMTPAuth   = true;
                $mail->Username   = $smtp_user;
                $mail->Password   = $smtp_pass;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = $smtp_port;
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom($smtp_user, 'AutoCar System');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'استعادة كلمة المرور - نظام أوتو كار';
                
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                $base_dir = rtrim(dirname($_SERVER['PHP_SELF'], 2), '/\\');
                $base_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . $base_dir . "/admin/login.html";
                $reset_link = $base_url . "?action=reset&token=" . $token;

                $mail->Body    = "<div style='direction: rtl; text-align: right; font-family: Arial, sans-serif;'>
                                  <h3 style='color: #01d28e;'>طلب استعادة كلمة المرور</h3>
                                  <p>لقد طلبت استعادة كلمة المرور لحسابك في نظام أوتو كار.</p>
                                  <p>الرجاء الضغط على الزر التالي لإعداد كلمة مرور جديدة:</p>
                                  <p style='margin: 30px 0;'><a href='$reset_link' style='padding: 12px 25px; background: #01d28e; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>تغيير كلمة المرور</a></p>
                                  <p>هذا الرابط صالح لمدة ساعة واحدة فقط.</p>
                                  <p>إذا لم تطلب ذلك، يرجى تجاهل هذه الرسالة ولن يتم تغيير كلمة المرور.</p>
                                  </div>";

                $mail->send();
                echo json_encode(['status' => 'email_sent', 'message' => 'تم إرسال رابط استعادة كلمة المرور إلى بريدك الإلكتروني']);
            } catch (Exception $e) {
                echo json_encode(['status' => 'error', 'message' => 'حدث خطأ في إرسال البريد: يرجى إعداد SMTP في الملف']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'هذا البريد الإلكتروني غير مسجل']);
        }
        $stmt_u->close();
        $stmt_v->close();

    } elseif ($action === 'reset_password') {
        $new_password = $_POST['new_password'] ?? '';
        $token = $_POST['token'] ?? '';

        if (empty($new_password)) {
            echo json_encode(['status' => 'error', 'message' => 'كلمة المرور الجديدة مطلوبة']);
            exit;
        }

        if (empty($token)) {
            echo json_encode(['status' => 'error', 'message' => 'رمز غير صالح أو مفقود']);
            exit;
        }

        $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $email_to_reset = $row['email'];
            
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $success = false;
            
            $stmt_u = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
            $stmt_u->bind_param("ss", $hashed_password, $email_to_reset);
            $stmt_u->execute();
            if ($stmt_u->affected_rows > 0) $success = true;
            
            $stmt_v = $conn->prepare("UPDATE visitors SET password_hash = ? WHERE email = ?");
            $stmt_v->bind_param("ss", $hashed_password, $email_to_reset);
            $stmt_v->execute();
            if ($stmt_v->affected_rows > 0) $success = true;

            $conn->query("DELETE FROM password_resets WHERE token = '$token'");

            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'رابط الاستعادة غير صالح أو انتهت صلاحيته']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'إجراء غير صالح']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'طريقة طلب غير صالحة']);
}
?>
