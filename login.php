header('Content-Type: application/json');
<?php
require 'config.php';
require 'database.php';

header('Content-Type: application/json');

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'البيانات ناقصة']);
    exit;
}

// البحث عن المستخدم
$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'إيميل غير مسجل']);
    exit;
}

// التحقق من الباسورد
if (!password_verify($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'الباسورد غلط']);
    exit;
}

// توليد Token
$token = bin2hex(random_bytes(32));

echo json_encode([
    'success' => true,
    'message' => 'تم تسجيل الدخول بنجاح!',
    'token' => $token,
    'user' => [
        'name' => $user['name'],
        'email' => $user['email']
    ]
]);
?>
