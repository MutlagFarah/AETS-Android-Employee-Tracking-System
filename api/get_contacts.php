<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

if (ob_get_level()) {
    ob_clean();
}

try {
    // Fill in your own database settings (see config.example.php at the repo root).
    $host = "localhost";
    $db_name = "company_system_db";
    $username = "YOUR_DB_USERNAME";
    $password = "YOUR_DB_PASSWORD";

    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    function getAuthHeader() {
        $headers = null;
        if (isset($_SERVER['Authorization'])) {
            $headers = $_SERVER['Authorization'];
        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $headers = $_SERVER['HTTP_AUTHORIZATION'];
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            if (isset($requestHeaders['Authorization'])) $headers = $requestHeaders['Authorization'];
        }
        return $headers;
    }

    $authHeader = getAuthHeader();

    if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized: Token missing']);
        exit();
    }

    $token = $matches[1];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE api_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid token']);
        exit();
    }

    $userId = $user['id'];

    // جلب كل المستخدمين في النظام عدا المستخدم الحالي نفسه
    $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE id != ? ORDER BY name ASC");
    $stmt->execute([$userId]);
    $contacts = $stmt->fetchAll();

    echo json_encode([
        'status' => 'success',
        'data' => $contacts
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Server Exception: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>