<?php
require 'config.php';
require 'database.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

$email = $_POST['email'] ?? '';

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'البريد الإلكتروني غير صحيح']);
    exit;
}

$code = random_int(100000, 999999);

// حذف الأكواد القديمة للإيميل ده
$stmt = $db->prepare("DELETE FROM otp_codes WHERE email = ?");
$stmt->execute([$email]);

// حفظ الـ OTP في قاعدة البيانات
$expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
$stmt = $db->prepare("INSERT INTO otp_codes (email, otp_code, expires_at) VALUES (?, ?, ?)");
$stmt->execute([$email, $code, $expires]);

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom(SMTP_USERNAME, SMTP_FROM_NAME);
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'كود التحقق الخاص بك | ' . SMTP_FROM_NAME;
    $mail->Body    = "
    <div dir='rtl' style='font-family: sans-serif; font-size: 16px;'>
      <p>كود التحقق الخاص بك هو:</p>
      <h1 style='font-size: 32px; letter-spacing: 8px; color: #2563eb;'>$code</h1>
      <p>صالح لمدة 10 دقائق.</p>
    </div>";
    $mail->AltBody = "كود التحقق الخاص بك هو: $code\nصالح لمدة 10 دقائق.";

    $mail->send();

    echo json_encode(['success' => true, 'message' => 'تم إرسال الكود']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'حصل خطأ: ' . $mail->ErrorInfo]);
}
?>
