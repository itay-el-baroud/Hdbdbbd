header('Content-Type: application/json');
<?php
require 'config.php';
require 'database.php';

header('Content-Type: application/json');

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'البيانات ناقصة']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'إيميل غير صحيح']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'الباسورد لازم 6 حروف على الأقل']);
    exit;
}

// تشيك لو الإيميل موجود قبل كده
$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'الإيميل مستخدم قبل كده']);
    exit;
}

// تشفير الباسورد
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// حفظ المستخدم
$stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $hashedPassword]);

// توليد Token
$token = bin2hex(random_bytes(32));

echo json_encode([
    'success' => true,
    'message' => 'تم إنشاء الحساب بنجاح!',
    'token' => $token,
    'user' => [
        'name' => $name,
        'email' => $email
    ]
]);
?>
