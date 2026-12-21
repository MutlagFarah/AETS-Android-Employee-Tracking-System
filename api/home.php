<?php
error_reporting(0);
ini_set("display_errors", "0");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

include_once 'db.php';
include_once 'auth_helper.php';

$token = getBearerToken();

if (empty($token)) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

$user_query = $conn->prepare("SELECT id, name, location_id FROM users WHERE api_token = :token");
$user_query->execute(['token' => $token]);
if ($user_query->rowCount() == 0) {
    echo json_encode(["status" => "error", "message" => "Invalid token"]);
    exit();
}
$user = $user_query->fetch(PDO::FETCH_ASSOC);
$user_id = $user['id'];
$today = date('Y-m-d');

// حالة الحضور اليوم
$att = $conn->prepare("SELECT check_in_time, check_out_time, status FROM attendance WHERE user_id = :user_id AND date = :date");
$att->execute(['user_id' => $user_id, 'date' => $today]);
$attendance_today = $att->fetch(PDO::FETCH_ASSOC) ?: null;

// عدد المهام حسب الحالة
$counts = $conn->prepare("
    SELECT status, COUNT(*) as total
    FROM tasks
    WHERE assigned_to = :user_id
    GROUP BY status
");
$counts->execute(['user_id' => $user_id]);
$task_counts = ["pending" => 0, "in_progress" => 0, "completed" => 0];
foreach ($counts->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $key = strtolower($row['status']);
    if (isset($task_counts[$key])) {
        $task_counts[$key] = (int) $row['total'];
    }
}

echo json_encode([
    "status" => "success",
    "data" => [
        "user_name" => $user['name'],
        "attendance_today" => $attendance_today,
        "task_counts" => $task_counts
    ]
]);
?>