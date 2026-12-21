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

// ================= قراءة المتغيرات =================
$action  = $_GET['action'] ?? '';
$rawInput = file_get_contents('php://input');
$postData = json_decode($rawInput, true);
if (!is_array($postData)) {
    $postData = [];
}

// The caller is identified by the bearer token, never by a user_id in the URL.
$auth_user = requireAuthUser($pdo);
if ($auth_user === null) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}
$user_id = (int) $auth_user['id'];


switch ($action) {
    // 1. جلب مهام الموظف
    case 'get_tasks':
        $stmt = $pdo->prepare("SELECT id, title, description, status, worker_report, task_image, created_at FROM tasks WHERE assigned_to = ? ORDER BY id DESC");
        $stmt->execute([$user_id]);
        $tasks = $stmt->fetchAll();

        // استخراج الرابط الأساسي ديناميكياً بناءً على مكان ملف الـ PHP الحالي تماماً
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        $baseUrl = $protocol . '://' . $_SERVER['HTTP_HOST'] . ($scriptDir === '/' ? '' : $scriptDir);

        foreach ($tasks as &$task) {
            if (!empty($task['task_image'])) {
                // تنظيف أي تكرار قديم للمسارات في قاعدة البيانات
                $cleanPath = str_replace('uploads/tasks/uploads/tasks/', 'uploads/tasks/', $task['task_image']);
                
                // إذا كان المسار مخزناً كاملاً مسبقاً نتأكد من عدم ربطه بالـ baseUrl مرتين
                if (strpos($cleanPath, 'http://') === 0 || strpos($cleanPath, 'https://') === 0) {
                    $task['task_image'] = $cleanPath;
                } else {
                    if (strpos($cleanPath, 'uploads/tasks/') !== 0) {
                        $cleanPath = 'uploads/tasks/' . basename($cleanPath);
                    }
                    $task['task_image'] = $baseUrl . '/' . $cleanPath;
                }
            } else {
                $task['task_image'] = null;
            }
        }
        unset($task);

        echo json_encode(['status' => 'success', 'tasks' => $tasks]);
        break;

    // 2. تحديث حالة المهمة والتقرير (+ صورة إثبات اختيارية)
    case 'update_task':
        $task_id = $_POST['task_id'] ?? $postData['task_id'] ?? null;
        $status  = $_POST['status']  ?? $postData['status']  ?? null;
        $report  = $_POST['worker_report'] ?? $postData['worker_report'] ?? '';

        if (!$task_id || !$status) {
            echo json_encode(['status' => 'error', 'message' => 'بيانات المهمة غير مكتملة']);
            exit;
        }

        // التأكد من أن المهمة تابعة لهذا الموظف لتجنب التلاعب
        $checkStmt = $pdo->prepare("SELECT id FROM tasks WHERE id = ? AND assigned_to = ?");
        $checkStmt->execute([$task_id, $user_id]);
        if (!$checkStmt->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'ليس لديك صلاحية لتعديل هذه المهمة']);
            exit;
        }

        // ================= معالجة رفع صورة الإثبات (اختياري) =================
        $image_path = null;
        if (isset($_FILES['task_image']) && $_FILES['task_image']['error'] === UPLOAD_ERR_OK) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $_FILES['task_image']['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowedMimes)) {
                echo json_encode(['status' => 'error', 'message' => 'صيغة الصورة غير مدعومة (JPG, PNG, WEBP فقط)']);
                exit;
            }

            if ($_FILES['task_image']['size'] > 5 * 1024 * 1024) { // 5MB
                echo json_encode(['status' => 'error', 'message' => 'حجم الصورة كبير جدًا (الحد الأقصى 5 ميجابايت)']);
                exit;
            }

            $uploadDir = __DIR__ . '/uploads/tasks/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES['task_image']['name'], PATHINFO_EXTENSION));
            $fileName = 'task_' . $task_id . '_' . time() . '.' . $ext;
            $destPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['task_image']['tmp_name'], $destPath)) {
                $image_path = 'uploads/tasks/' . $fileName;
            } else {
                echo json_encode(['status' => 'error', 'message' => 'فشل حفظ الصورة على السيرفر']);
                exit;
            }
        } elseif (isset($_FILES['task_image']) && $_FILES['task_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء رفع الصورة']);
            exit;
        }

        // ================= تحديث قاعدة البيانات =================
        if ($image_path !== null) {
            $updateStmt = $pdo->prepare("UPDATE tasks SET status = ?, worker_report = ?, task_image = ? WHERE id = ?");
            $ok = $updateStmt->execute([$status, $report, $image_path, $task_id]);
        } else {
            $updateStmt = $pdo->prepare("UPDATE tasks SET status = ?, worker_report = ? WHERE id = ?");
            $ok = $updateStmt->execute([$status, $report, $task_id]);
        }

        if ($ok) {
            echo json_encode(['status' => 'success', 'message' => 'تم تحديث المهمة بنجاح']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'فشل تحديث المهمة']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'طلب غير معروف']);
        break;
}
?>