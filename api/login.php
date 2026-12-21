<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'يرجى إدخال البريد الإلكتروني وكلمة المرور']);
    exit;
}

// Fill in your own database settings (see config.example.php at the repo root).
$host = 'localhost';
$dbname = 'company_system_db';
$username = 'YOUR_DB_USERNAME';
$password_db = 'YOUR_DB_PASSWORD';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'خطأ في الاتصال بقاعدة البيانات']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, email, role, password_hash, api_token FROM users WHERE email = :email LIMIT 1");
$stmt->bindParam(':email', $email);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'بيانات الدخول غير صحيحة']);
    exit;
}

if (!in_array($user['role'], ['employee', 'supervisor'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'هذا الحساب غير مصرح له باستخدام التطبيق']);
    exit;
}

// إنشاء api_token إن لم يكن موجوداً
if (empty($user['api_token'])) {
    $new_token = bin2hex(random_bytes(32));
    $update_stmt = $pdo->prepare("UPDATE users SET api_token = :token WHERE id = :id");
    $update_stmt->execute([':token' => $new_token, ':id' => $user['id']]);
    $user['api_token'] = $new_token;
}

echo json_encode([
    'status' => 'success',
    'user' => [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'api_token' => $user['api_token']
    ]
]);