<?php
// 1. منع طباعة الأخطاء العشوائية على الشاشة
ini_set('display_errors', 0);
error_reporting(E_ALL);

// 2. بدء تخزين المخرجات (لمنع أي مسافات بيضاء أو نصوص بالخطأ)
ob_start();

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// دالة مساعدة لإرسال الردود بشكل نظيف
function sendJson($data) {
    ob_end_clean(); 
    echo json_encode($data);
    exit;
}

// ================= إعدادات قاعدة البيانات =================
$host = '127.0.0.1';
$db   = 'company_system_db';
// Fill in your own database settings (see config.example.php at the repo root).
$user = 'YOUR_DB_USERNAME';
$pass = 'YOUR_DB_PASSWORD'; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

require_once __DIR__ . '/auth_helper.php';

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    sendJson(['status' => 'error', 'message' => 'فشل الاتصال بقاعدة البيانات']);
}

date_default_timezone_set('Africa/Khartoum');
$action = $_GET['action'] ?? '';
$postData = json_decode(file_get_contents('php://input'), true);

// The caller is identified by the bearer token, never by a user_id in the URL.
$auth_user = requireAuthUser($pdo);
if ($auth_user === null) {
    sendJson(['status' => 'error', 'message' => 'Unauthorized']);
}
$user_id = (int) $auth_user['id'];

switch ($action) {
    // 1. جلب قائمة المحادثات
    case 'get_conversations':
        try {
            // تم الإصلاح هنا: استخدام ؟ بدلاً من :uid وتمرير المتغير 3 مرات
            $stmt = $pdo->prepare("
                SELECT u.id as contact_id, u.name as contact_name, u.role
                FROM users u
                WHERE u.id IN (
                    SELECT sender_id FROM messages WHERE receiver_id = ?
                    UNION
                    SELECT receiver_id FROM messages WHERE sender_id = ?
                ) 
                OR u.id = (SELECT supervisor_id FROM users WHERE id = ?)
                OR u.role = 'admin'
            ");
            $stmt->execute([$user_id, $user_id, $user_id]);
            $contacts = $stmt->fetchAll();

            $conversations = [];
            $added_contacts = [];

            foreach ($contacts as $contact) {
                if ($contact['contact_id'] == $user_id) continue;
                if (in_array($contact['contact_id'], $added_contacts)) continue;
                
                $added_contacts[] = $contact['contact_id'];

                $msgStmt = $pdo->prepare("
                    SELECT content, created_at, is_read, sender_id
                    FROM messages
                    WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
                    ORDER BY created_at DESC LIMIT 1
                ");
                $msgStmt->execute([$user_id, $contact['contact_id'], $contact['contact_id'], $user_id]);
                $lastMsg = $msgStmt->fetch();

                $conversations[] = [
                    'contact_id' => $contact['contact_id'],
                    'contact_name' => $contact['contact_name'],
                    'role' => $contact['role'],
                    'last_message' => $lastMsg ? $lastMsg['content'] : 'اضغط لبدء المحادثة...',
                    'time' => $lastMsg ? date('h:i A', strtotime($lastMsg['created_at'])) : '',
                    'raw_time' => $lastMsg ? $lastMsg['created_at'] : '1970-01-01 00:00:00',
                    'unread_count' => ($lastMsg && $lastMsg['is_read'] == 0 && $lastMsg['sender_id'] != $user_id) ? 1 : 0
                ];
            }

            usort($conversations, function($a, $b) {
                return strtotime($b['raw_time']) < strtotime($a['raw_time']) ? 1 : -1;
            });

            sendJson(['status' => 'success', 'conversations' => array_reverse($conversations)]);
        } catch (Exception $e) {
            sendJson(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
        }
        break;

    // 2. جلب رسائل الدردشة
    case 'get_chat':
        $other_user_id = $_GET['other_user_id'] ?? null;
        if (!$other_user_id) {
            sendJson(['status' => 'error', 'message' => 'الطرف الآخر غير محدد']);
        }

        try {
            $pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?")
                ->execute([$other_user_id, $user_id]);

            $stmt = $pdo->prepare("
                SELECT sender_id, content as text, created_at
                FROM messages
                WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
                ORDER BY created_at ASC
            ");
            $stmt->execute([$user_id, $other_user_id, $other_user_id, $user_id]);
            $messages = $stmt->fetchAll();

            $formatted_messages = [];
            foreach ($messages as $m) {
                $formatted_messages[] = [
                    'text' => $m['text'],
                    'sender_id' => $m['sender_id'],
                    'time' => date('h:i A', strtotime($m['created_at']))
                ];
            }

            sendJson(['status' => 'success', 'messages' => $formatted_messages]);
        } catch (Exception $e) {
            sendJson(['status' => 'error', 'message' => 'خطأ أثناء جلب الرسائل']);
        }
        break;

    // 3. إرسال رسالة جديدة
    case 'send_message':
        $receiver_id = $postData['receiver_id'] ?? null;
        $content = $postData['content'] ?? null;

        if (!$receiver_id || !$content) {
            sendJson(['status' => 'error', 'message' => 'بيانات الرسالة غير مكتملة']);
        }

        try {
            $now = date('Y-m-d H:i:s');
            $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, content, created_at) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $receiver_id, $content, $now])) {
                sendJson([
                    'status' => 'success', 
                    'message' => 'تم الإرسال',
                    'time' => date('h:i A', strtotime($now))
                ]);
            } else {
                sendJson(['status' => 'error', 'message' => 'فشل إرسال الرسالة']);
            }
        } catch (Exception $e) {
            sendJson(['status' => 'error', 'message' => 'خطأ أثناء الإرسال']);
        }
        break;

    default:
        sendJson(['status' => 'error', 'message' => 'طلب غير معروف']);
        break;
}
?>