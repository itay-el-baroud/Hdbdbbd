<?php
require 'config.php';
require 'database.php';

header('Content-Type: application/json');

$email = $_POST['email'] ?? '';
$code = $_POST['code'] ?? '';

if (empty($email) || empty($code)) {
    echo json_encode(['success' => false, 'message' => 'البيانات ناقصة']);
    exit;
}

// البحث عن الكود في قاعدة البيانات
$stmt = $db->prepare("SELECT * FROM otp_codes WHERE email = ? AND otp_code = ? AND is_used = 0 AND expires_at > datetime('now')");
$stmt->execute([$email, $code]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result) {
    // الكود صح ✅
    $stmt = $db->prepare("UPDATE otp_codes SET is_used = 1 WHERE email = ?");
    $stmt->execute([$email]);
    
    // توليد Token
    $token = bin2hex(random_bytes(32));
    
    echo json_encode([
        'success' => true,
        'message' => 'تم التحقق بنجاح!',
        'token' => $token
    ]);
} else {
    // الكود غلط أو منتهي ❌
    echo json_encode(['success' => false, 'message' => 'كود غلط أو منتهي']);
}
?>
