<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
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
    echo json_encode(['status' => 'error', 'message' => 'فشل الاتصال بقاعدة البيانات']);
    exit;
}

// ================= قراءة المتغيرات من الرابط والطلب =================
$action = $_GET['action'] ?? '';
$postData = json_decode(file_get_contents('php://input'), true);

// The caller is identified by the bearer token, never by a user_id in the URL.
$auth_user = requireAuthUser($pdo);
if ($auth_user === null) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}
$user_id = (int) $auth_user['id'];


// ================= إعدادات الوقت =================
date_default_timezone_set('Africa/Khartoum');
$today = date('Y-m-d');
$now = date('Y-m-d H:i:s'); 

switch ($action) {
    // جلب حالة الحضور لليوم الحالي
    case 'today':
        $stmt = $pdo->prepare("SELECT check_in_time, check_out_time FROM attendance WHERE user_id = ? AND date = ? LIMIT 1");
        $stmt->execute([$user_id, $today]);
        $record = $stmt->fetch();

        if ($record) {
            echo json_encode([
                'status' => 'success',
                'checked_in' => true,
                'check_in_time' => date('h:i A', strtotime($record['check_in_time'])),
                'checked_out' => !empty($record['check_out_time']),
                'check_out_time' => !empty($record['check_out_time']) ? date('h:i A', strtotime($record['check_out_time'])) : null
            ]);
        } else {
            echo json_encode(['status' => 'success', 'checked_in' => false, 'checked_out' => false]);
        }
        break;

    // جلب سجل آخر 7 أيام
    case 'history':
        $stmt = $pdo->prepare("SELECT date, check_in_time, check_out_time, status FROM attendance WHERE user_id = ? ORDER BY date DESC LIMIT 7");
        $stmt->execute([$user_id]);
        $records = $stmt->fetchAll();

        $history = [];
        foreach ($records as $row) {
            $history[] = [
                'date' => $row['date'],
                'check_in' => date('h:i A', strtotime($row['check_in_time'])),
                'check_out' => !empty($row['check_out_time']) ? date('h:i A', strtotime($row['check_out_time'])) : null,
                'status' => $row['status']
            ];
        }
        echo json_encode(['status' => 'success', 'history' => $history]);
        break;

    // تسجيل الحضور
    case 'check_in':
        $stmt = $pdo->prepare("SELECT id FROM attendance WHERE user_id = ? AND date = ? LIMIT 1");
        $stmt->execute([$user_id, $today]);
        if ($stmt->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'لقد قمت بتسجيل الحضور مسبقاً اليوم']);
            exit;
        }

        $lat = $postData['lat'] ?? null;
        $lng = $postData['lng'] ?? null;

        if ($lat === null || $lng === null) {
            echo json_encode(['status' => 'error', 'message' => 'تعذر تحديد موقعك الحالي (GPS)']);
            exit;
        }

        // جلب موقع العمل (location) المُسند للموظف من قاعدة البيانات
        $siteStmt = $pdo->prepare("
            SELECT l.id, l.name, l.latitude, l.longitude, l.radius
            FROM users u
            JOIN locations l ON l.id = u.location_id
            WHERE u.id = ?
            LIMIT 1
        ");
        $siteStmt->execute([$user_id]);
        $site = $siteStmt->fetch();

        if (!$site) {
            echo json_encode(['status' => 'error', 'message' => 'لا يوجد موقع عمل مُسند لهذا الموظف']);
            exit;
        }

        if ($site['latitude'] === null || $site['longitude'] === null) {
            echo json_encode(['status' => 'error', 'message' => 'إحداثيات موقع العمل غير محددة، راجع الإدارة']);
            exit;
        }

        $company_lat = (float) $site['latitude'];
        $company_lng = (float) $site['longitude'];
        $allowed_radius_meters = (float) ($site['radius'] ?? 100);

        $earth_radius = 6371000; 
        $dLat = deg2rad($lat - $company_lat);
        $dLon = deg2rad($lng - $company_lng);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($company_lat)) * cos(deg2rad($lat)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earth_radius * $c;

        if ($distance > $allowed_radius_meters) {
            echo json_encode([
                'status' => 'error',
                'code' => 'outside_geofence',
                'site_name' => $site['name'],
                'message' => 'You are outside the allowed work range(' . round($distance) . ' متر) - الموقع: ' . $site['name']
            ]);
            exit;
        }

        $stmtSettings = $pdo->query("SELECT check_in_time, late_threshold_minutes FROM company_settings LIMIT 1");
        $settings = $stmtSettings->fetch();
        
        $attendance_status = 'present';
        if ($settings) {
            $expected_time = strtotime($today . ' ' . $settings['check_in_time']);
            $actual_time = strtotime($now);
            $late_threshold = $settings['late_threshold_minutes'] * 60;
            
            if (($actual_time - $expected_time) > $late_threshold) {
                $attendance_status = 'late';
            }
        }

        $insertStmt = $pdo->prepare("INSERT INTO attendance (user_id, date, check_in_time, lat, lng, status) VALUES (?, ?, ?, ?, ?, ?)");
        if ($insertStmt->execute([$user_id, $today, $now, $lat, $lng, $attendance_status])) {
            echo json_encode([
                'status' => 'success', 
                'time' => date('h:i A', strtotime($now)),
                'attendance_status' => $attendance_status
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء حفظ البيانات']);
        }
        break;

    // تسجيل الانصراف
    case 'check_out':
        $stmt = $pdo->prepare("SELECT id, check_out_time FROM attendance WHERE user_id = ? AND date = ? LIMIT 1");
        $stmt->execute([$user_id, $today]);
        $record = $stmt->fetch();

        if (!$record) {
            echo json_encode(['status' => 'error', 'message' => 'يجب تسجيل الحضور أولاً']);
            exit;
        }
        if (!empty($record['check_out_time'])) {
            echo json_encode(['status' => 'error', 'message' => 'لقد قمت بتسجيل الانصراف مسبقاً']);
            exit;
        }

        $updateStmt = $pdo->prepare("UPDATE attendance SET check_out_time = ? WHERE id = ?");
        if ($updateStmt->execute([$now, $record['id']])) {
            echo json_encode([
                'status' => 'success', 
                'time' => date('h:i A', strtotime($now))
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء الحفظ']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'طلب غير معروف']);
        break;
}
?>