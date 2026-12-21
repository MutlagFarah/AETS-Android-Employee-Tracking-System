<?php
session_start();
require_once 'config.php';

// ========== إعداد اللغة ==========
$available_langs = ['ar', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: attendance.php");
    exit;
}

$lang_code = 'ar';
if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $available_langs)) {
    $lang_code = $_SESSION['lang'];
}

// ========== قاموس الترجمة ==========
$lang = [
    'ar' => [
        'title' => 'سجل الحضور | ' . SYSTEM_NAME_AR,
        'sidebar_brand' => SYSTEM_NAME_AR,
        'nav_home' => 'الرئيسية',
        'nav_employees' => 'إدارة الموظفين',
        'nav_tasks' => 'إدارة المهام',
        'nav_attendance' => 'سجل الحضور',
        'nav_messages' => 'الرسائل والتواصل',
        'nav_locations' => 'المواقع والفروع',
        'nav_settings' => 'الإعدادات',
        'nav_logout' => 'تسجيل الخروج',
        'welcome' => 'مرحباً،',
        'page_heading' => 'سجل الحضور والانصراف',
        'filter_date' => 'بحث بالتاريخ',
        'filter_employee' => 'بحث بالموظف',
        'filter_status' => 'الحالة',
        'all_employees' => 'جميع الموظفين',
        'all_statuses' => 'جميع الحالات',
        'status_present' => 'حاضر (في الموعد)',
        'status_late' => 'متأخر',
        'status_absent' => 'غائب',
        'filter_btn' => 'تصفية النتائج',
        'clear_filters' => 'مسح الفلاتر',
        'table_date' => 'التاريخ',
        'table_employee' => 'اسم الموظف',
        'table_checkin' => 'وقت الحضور',
        'table_checkout' => 'وقت الانصراف',
        'table_checkin_required' => 'وقت الحضور المطلوب',
        'table_checkout_required' => 'وقت الانصراف المطلوب',
        'table_attendance_location' => 'موقع البصمة',
        'table_location_site' => 'موقع المقر',
        'table_distance' => 'المسافة / الحالة',
        'table_status' => 'حالة الحضور',
        'status_text_present' => 'حاضر',
        'status_text_late' => 'متأخر',
        'status_text_absent' => 'غائب',
        'not_checked_out' => 'لم ينصرف',
        'view_map' => 'عرض',
        'na' => 'غير متوفر',
        'within_range' => 'داخل النطاق',
        'out_of_range' => 'خارج النطاق',
        'meters' => 'متر',
        'print_btn' => 'طباعة التقرير',
        'no_records' => 'لا توجد سجلات مطابقة للبحث',
        'lang_switch' => 'English',
        'direction' => 'rtl',
        'edit_schedule_btn' => 'تعديل مواعيد العمل',
        'modal_schedule_title' => 'تعديل مواعيد العمل الرسمية',
        'label_check_in' => 'وقت الحضور المطلوب',
        'label_check_out' => 'وقت الانصراف المطلوب',
        'label_late_threshold' => 'حد التأخير (دقائق)',
        'cancel' => 'إلغاء',
        'save' => 'حفظ التغييرات',
        'success_schedule_updated' => 'تم تحديث مواعيد العمل بنجاح!',
        'error_schedule_update' => 'حدث خطأ أثناء تحديث المواعيد: %s',
    ],
    'en' => [
        'title' => 'Attendance | ' . SYSTEM_NAME_EN,
        'sidebar_brand' => SYSTEM_NAME_EN,
        'nav_home' => 'Home',
        'nav_employees' => 'Employees',
        'nav_tasks' => 'Tasks',
        'nav_attendance' => 'Attendance',
        'nav_messages' => 'Messages',
        'nav_locations' => 'Locations',
        'nav_settings' => 'Settings',
        'nav_logout' => 'Logout',
        'welcome' => 'Welcome,',
        'page_heading' => 'Attendance & Time Records',
        'filter_date' => 'Search by Date',
        'filter_employee' => 'Search by Employee',
        'filter_status' => 'Status',
        'all_employees' => 'All Employees',
        'all_statuses' => 'All Statuses',
        'status_present' => 'Present (On Time)',
        'status_late' => 'Late',
        'status_absent' => 'Absent',
        'filter_btn' => 'Filter Results',
        'clear_filters' => 'Clear Filters',
        'table_date' => 'Date',
        'table_employee' => 'Employee Name',
        'table_checkin' => 'Check-in Time',
        'table_checkout' => 'Check-out Time',
        'table_checkin_required' => 'Required Check-in',
        'table_checkout_required' => 'Required Check-out',
        'table_attendance_location' => 'Attendance GPS',
        'table_location_site' => 'Site Location',
        'table_distance' => 'Distance / Status',
        'table_status' => 'Attendance Status',
        'status_text_present' => 'Present',
        'status_text_late' => 'Late',
        'status_text_absent' => 'Absent',
        'not_checked_out' => 'Not checked out',
        'view_map' => 'View',
        'na' => 'N/A',
        'within_range' => 'Within Range',
        'out_of_range' => 'Out of Range',
        'meters' => 'm',
        'print_btn' => 'Print Report',
        'no_records' => 'No records match the search',
        'lang_switch' => 'عربي',
        'direction' => 'ltr',
        'edit_schedule_btn' => 'Edit Work Schedule',
        'modal_schedule_title' => 'Edit Official Work Schedule',
        'label_check_in' => 'Required Check-in Time',
        'label_check_out' => 'Required Check-out Time',
        'label_late_threshold' => 'Late Threshold (minutes)',
        'cancel' => 'Cancel',
        'save' => 'Save Changes',
        'success_schedule_updated' => 'Work schedule updated successfully!',
        'error_schedule_update' => 'Error updating schedule: %s',
    ],
];

$t = $lang[$lang_code];

// ========== دوال مساعدة ==========
function haversineDistance($lat1, $lng1, $lat2, $lng2, $earthRadius = 6371000) {
    $latFrom = deg2rad($lat1);
    $lngFrom = deg2rad($lng1);
    $latTo   = deg2rad($lat2);
    $lngTo   = deg2rad($lng2);

    $latDelta = $latTo - $latFrom;
    $lngDelta = $lngTo - $lngFrom;

    $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
        cos($latFrom) * cos($latTo) * pow(sin($lngDelta / 2), 2)));
    return $angle * $earthRadius;
}

function calculateStatus($check_in_time, $check_in_required, $late_threshold) {
    if (empty($check_in_time)) {
        return 'absent';
    }
    $time_part = date('H:i:s', strtotime($check_in_time));
    $check_in_seconds = strtotime($time_part);
    $required_seconds = strtotime($check_in_required);
    $diff_seconds = $check_in_seconds - $required_seconds;
    
    if ($diff_seconds <= $late_threshold * 60) {
        return 'present';
    } else {
        return 'late';
    }
}

// ========== التحقق من الجلسة والصلاحيات ==========
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = $_SESSION['user_id'];
$current_user_role = $_SESSION['user_role'];

// ========== اتصال قاعدة البيانات ==========
$stmt_loc = $pdo->prepare("SELECT location_id FROM users WHERE id = ?");
$stmt_loc->execute([$current_user_id]);
$user_location_id = $stmt_loc->fetchColumn();

// ========== إعدادات الشركة ==========
$createSettingsTable = "
    CREATE TABLE IF NOT EXISTS company_settings (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        check_in_time TIME NOT NULL DEFAULT '08:00:00',
        check_out_time TIME NOT NULL DEFAULT '17:00:00',
        late_threshold_minutes INT(11) NOT NULL DEFAULT 15,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
$pdo->exec($createSettingsTable);

$stmt = $pdo->query("SELECT COUNT(*) FROM company_settings");
if ($stmt->fetchColumn() == 0) {
    $pdo->exec("INSERT INTO company_settings (check_in_time, check_out_time, late_threshold_minutes) VALUES ('08:00:00', '17:00:00', 15)");
}

$settings = $pdo->query("SELECT check_in_time, check_out_time, late_threshold_minutes FROM company_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$check_in_required = $settings['check_in_time'];
$check_out_required = $settings['check_out_time'];
$late_threshold = (int)$settings['late_threshold_minutes'];

// ========== معالجة تحديث الإعدادات (للمدير فقط) ==========
$schedule_success = '';
$schedule_error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_schedule']) && $current_user_role === 'admin') {
    $new_check_in = $_POST['check_in_time'];
    $new_check_out = $_POST['check_out_time'];
    $new_threshold = (int)$_POST['late_threshold'];

    try {
        $stmt = $pdo->prepare("UPDATE company_settings SET check_in_time = ?, check_out_time = ?, late_threshold_minutes = ? WHERE id = 1");
        $stmt->execute([$new_check_in, $new_check_out, $new_threshold]);
        $schedule_success = $t['success_schedule_updated'];
        $check_in_required = $new_check_in;
        $check_out_required = $new_check_out;
        $late_threshold = $new_threshold;
    } catch (PDOException $e) {
        $schedule_error = sprintf($t['error_schedule_update'], $e->getMessage());
    }
}

// ========== معالجة فلاتر البحث وجلب البيانات ==========
$filter_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : '';
$filter_user = isset($_GET['filter_user']) ? $_GET['filter_user'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';

$query = "
    SELECT a.*, u.name as employee_name, u.role,
           l.latitude as site_lat, l.longitude as site_lng, l.name as site_name
    FROM attendance a
    JOIN users u ON a.user_id = u.id
    LEFT JOIN locations l ON u.location_id = l.id
    WHERE 1=1
";
$params = [];

if ($current_user_role === 'supervisor') {
    $query .= " AND u.location_id = ?";
    $params[] = $user_location_id;
}

if (!empty($filter_date)) {
    $query .= " AND a.date = ?";
    $params[] = $filter_date;
}
if (!empty($filter_user)) {
    $query .= " AND a.user_id = ?";
    $params[] = $filter_user;
}

$query .= " ORDER BY a.date DESC, a.check_in_time DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$attendance_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($current_user_role === 'admin') {
    $employees = $pdo->query("SELECT id, name FROM users WHERE role = 'employee' ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt_emp = $pdo->prepare("SELECT id, name FROM users WHERE role = 'employee' AND location_id = ? ORDER BY name ASC");
    $stmt_emp->execute([$user_location_id]);
    $employees = $stmt_emp->fetchAll(PDO::FETCH_ASSOC);
}

if (!empty($filter_status)) {
    $attendance_records = array_filter($attendance_records, function($record) use ($filter_status, $check_in_required, $late_threshold) {
        $actual_status = calculateStatus($record['check_in_time'], $check_in_required, $late_threshold);
        return $actual_status == $filter_status;
    });
}

$allowed_radius = 100;
?>
<!DOCTYPE html>
<html lang="<?= $lang_code ?>" dir="<?= $t['direction'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['title'] ?></title>
    <?php if ($lang_code == 'ar'): ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Cairo', sans-serif; overflow-x: hidden; }
        .sidebar {
            height: 100vh;
            background-color: #2c3e50;
            color: #fff;
            position: fixed;
            top: 0;
            width: 250px;
            padding-top: 20px;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            font-size: 16px;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active { background-color: #34495e; }
        .sidebar.rtl-active a.active { border-right: 4px solid #34d8db; }
        .sidebar.ltr-active a.active { border-left: 4px solid #3498db; }
        .sidebar.rtl-active a i { margin-left: 10px; }
        .sidebar.ltr-active a i { margin-right: 10px; }
        .main-content { padding: 20px; }
        .navbar-top {
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            border-radius: 12px;
            padding: 15px 25px;
            margin-bottom: 25px;
        }
        .card-custom {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .badge-present { background-color: #2ecc71; color: #fff; }
        .badge-late { background-color: #f39c12; color: #fff; }
        .badge-absent { background-color: #e74c3c; color: #fff; }
        .filter-section {
            background-color: #fcfcfc;
            border-radius: 10px;
            padding: 18px;
            border: 1px solid #edf0f2;
        }
        .lang-btn {
            background: none;
            border: 1px solid #3498db;
            color: #3498db;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
        }
        .lang-btn:hover { background: #3498db; color: #fff; }
        .within-range { color: #2ecc71; font-weight: bold; }
        .out-of-range { color: #e74c3c; font-weight: bold; }
        .map-link { font-size: 12px; text-decoration: none; }
        .map-link i { margin-right: 3px; }
        .schedule-info {
            background-color: #f0f7fc;
            border-radius: 8px;
            padding: 8px 15px;
            font-size: 0.88rem;
            border: 1px solid #d1e3f3;
            display: inline-block;
        }
        .schedule-info i { margin-left: 5px; }
        .edit-schedule-btn { white-space: nowrap; border-radius: 20px; }
        
        /* Toast Notification Container Styles */
        .toast-container {
            position: fixed;
            bottom: 20px;
            <?= ($lang_code == 'ar') ? 'left: 20px;' : 'right: 20px;' ?>
            z-index: 1080;
        }
    </style>
</head>
<body>

    <div class="sidebar <?= ($lang_code == 'ar') ? 'rtl-active' : 'ltr-active' ?>" 
         style="<?= ($lang_code == 'ar') ? 'right: 0;' : 'left: 0;' ?>">
        <h4 class="text-center mb-4 border-bottom pb-3 fw-bold"><?= $t['sidebar_brand'] ?></h4>
        <a href="index.php" class="nav-link-loading"><i class="fas fa-home"></i> <?= $t['nav_home'] ?></a>
        <a href="employees.php" class="nav-link-loading"><i class="fas fa-users"></i> <?= $t['nav_employees'] ?></a>
        <a href="tasks.php" class="nav-link-loading"><i class="fas fa-tasks"></i> <?= $t['nav_tasks'] ?></a>
        <a href="attendance.php" class="active"><i class="fas fa-calendar-check"></i> <?= $t['nav_attendance'] ?></a>
        <a href="messages.php" class="nav-link-loading"><i class="fas fa-comments"></i> <?= $t['nav_messages'] ?></a>
        
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
        <a href="locations.php" class="nav-link-loading"><i class="fas fa-map-marker-alt"></i> <?= $t['nav_locations'] ?></a>
        <a href="settings.php" class="nav-link-loading"><i class="fas fa-cog"></i> <?= $t['nav_settings'] ?></a>
        <?php endif; ?>

        <a href="logout.php" class="text-danger mt-5 border-top pt-3"><i class="fas fa-sign-out-alt"></i> <?= $t['nav_logout'] ?></a>
    </div>

    <div class="main-content" style="<?= ($lang_code == 'ar') ? 'margin-right: 250px;' : 'margin-left: 250px;' ?>">
        
        <div class="navbar-top d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h4 class="m-0 fw-bold text-dark"><i class="fas fa-calendar-check text-primary me-2"></i> <?= $t['page_heading'] ?></h4>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="schedule-info text-secondary">
                    <i class="fas fa-clock text-primary"></i>
                    <?= $t['table_checkin_required'] ?>: <strong class="text-dark"><?= date('h:i A', strtotime($check_in_required)) ?></strong> |
                    <?= $t['table_checkout_required'] ?>: <strong class="text-dark"><?= date('h:i A', strtotime($check_out_required)) ?></strong> |
                    <?= $t['label_late_threshold'] ?>: <strong class="text-dark"><?= $late_threshold ?>m</strong>
                </div>
                
                <?php if ($current_user_role === 'admin'): ?>
                <button class="btn btn-outline-primary btn-sm edit-schedule-btn px-3" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                    <i class="fas fa-edit me-1"></i> <?= $t['edit_schedule_btn'] ?>
                </button>
                <?php endif; ?>

                <a href="?lang=<?= ($lang_code == 'ar') ? 'en' : 'ar' ?>" class="lang-btn">
                    <i class="fas fa-language me-1"></i> <?= $t['lang_switch'] ?>
                </a>
                <div class="user-profile d-flex align-items-center">
                    <span class="me-3 fw-semibold text-secondary"><?= $t['welcome'] ?> <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name']) ?>&background=3498db&color=fff&fontFamily=Cairo" class="rounded-circle shadow-sm" width="40" alt="User">
                </div>
            </div>
        </div>

        <div class="card-custom">
            <form action="attendance.php" method="GET" class="filter-section" id="filterForm">
                <div class="row align-items-end g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small"><?= $t['filter_date'] ?></label>
                        <input type="date" class="form-control" name="filter_date" value="<?= htmlspecialchars($filter_date) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small"><?= $t['filter_employee'] ?></label>
                        <select class="form-select" name="filter_user">
                            <option value=""><?= $t['all_employees'] ?></option>
                            <?php foreach($employees as $emp): ?>
                                <option value="<?= $emp['id'] ?>" <?= ($filter_user == $emp['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($emp['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small"><?= $t['filter_status'] ?></label>
                        <select class="form-select" name="filter_status">
                            <option value=""><?= $t['all_statuses'] ?></option>
                            <option value="present" <?= ($filter_status == 'present') ? 'selected' : '' ?>><?= $t['status_present'] ?></option>
                            <option value="late" <?= ($filter_status == 'late') ? 'selected' : '' ?>><?= $t['status_late'] ?></option>
                            <option value="absent" <?= ($filter_status == 'absent') ? 'selected' : '' ?>><?= $t['status_absent'] ?></option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 filter-submit-btn" id="filterBtn">
                            <i class="fas fa-search me-1"></i> <?= $t['filter_btn'] ?>
                        </button>
                    </div>
                </div>
                <?php if(!empty($filter_date) || !empty($filter_user) || !empty($filter_status)): ?>
                    <div class="mt-3 text-start">
                        <a href="attendance.php" class="text-danger text-decoration-none small fw-semibold">
                            <i class="fas fa-times me-1"></i> <?= $t['clear_filters'] ?>
                        </a>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0 fw-bold text-dark"><?= $t['page_heading'] ?></h5>
                <button class="btn btn-outline-secondary btn-sm px-3 rounded-pill" onclick="window.print();">
                    <i class="fas fa-print me-1"></i> <?= $t['print_btn'] ?>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><?= $t['table_date'] ?></th>
                            <th><?= $t['table_employee'] ?></th>
                            <th><?= $t['table_checkin'] ?></th>
                            <th><?= $t['table_checkout'] ?></th>
                            <th><?= $t['table_checkin_required'] ?></th>
                            <th><?= $t['table_checkout_required'] ?></th>
                            <th><?= $t['table_attendance_location'] ?></th>
                            <th><?= $t['table_location_site'] ?></th>
                            <th><?= $t['table_distance'] ?></th>
                            <th><?= $t['table_status'] ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($attendance_records)): ?>
                            <tr><td colspan="10" class="text-center text-muted py-5"><?= $t['no_records'] ?></td></tr>
                        <?php else: ?>
                            <?php foreach($attendance_records as $record): 
                                $hasAttendanceGPS = !empty($record['lat']) && !empty($record['lng']);
                                $hasSiteGPS = !empty($record['site_lat']) && !empty($record['site_lng']);
                                $distanceText = $t['na'];
                                $rangeClass = '';
                                $rangeLabel = '';
                                
                                if ($hasAttendanceGPS && $hasSiteGPS) {
                                    $distance = haversineDistance($record['lat'], $record['lng'], $record['site_lat'], $record['site_lng']);
                                    $distanceText = round($distance, 1) . ' ' . $t['meters'];
                                    if ($distance <= $allowed_radius) {
                                        $rangeLabel = $t['within_range'];
                                        $rangeClass = 'within-range';
                                    } else {
                                        $rangeLabel = $t['out_of_range'];
                                        $rangeClass = 'out-of-range';
                                    }
                                }

                                $actual_status = calculateStatus($record['check_in_time'], $check_in_required, $late_threshold);
                                $status_class = '';
                                $status_text = '';
                                $status_icon = '';
                                switch($actual_status) {
                                    case 'present': 
                                        $status_class = 'badge-present'; 
                                        $status_text = $t['status_text_present']; 
                                        $status_icon = 'fa-check';
                                        break;
                                    case 'late': 
                                        $status_class = 'badge-late'; 
                                        $status_text = $t['status_text_late']; 
                                        $status_icon = 'fa-clock';
                                        break;
                                    case 'absent': 
                                        $status_class = 'badge-absent'; 
                                        $status_text = $t['status_text_absent']; 
                                        $status_icon = 'fa-times';
                                        break;
                                }
                            ?>
                                <tr>
                                    <td class="fw-semibold text-secondary" dir="ltr"><?= date('Y-m-d', strtotime($record['date'])) ?></td>
                                    <td class="fw-semibold text-start"><i class="fas fa-user-circle text-muted me-1"></i> <?= htmlspecialchars($record['employee_name']) ?></td>
                                    <td dir="ltr" class="text-success fw-bold">
                                        <?= !empty($record['check_in_time']) ? date('h:i A', strtotime($record['check_in_time'])) : '-' ?>
                                    </td>
                                    <td dir="ltr" class="text-danger fw-bold">
                                        <?= !empty($record['check_out_time']) ? date('h:i A', strtotime($record['check_out_time'])) : '<span class="text-muted small">'.$t['not_checked_out'].'</span>' ?>
                                    </td>
                                    <td dir="ltr" class="text-primary fw-semibold"><?= date('h:i A', strtotime($check_in_required)) ?></td>
                                    <td dir="ltr" class="text-primary fw-semibold"><?= date('h:i A', strtotime($check_out_required)) ?></td>
                                    <td dir="ltr">
                                        <?php if($hasAttendanceGPS): ?>
                                            <a href="https://www.google.com/maps?q=<?= $record['lat'] ?>,<?= $record['lng'] ?>" target="_blank" class="map-link text-primary fw-semibold" title="<?= $t['view_map'] ?>">
                                                <i class="fas fa-map-marker-alt"></i> <?= $t['view_map'] ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small"><?= $t['na'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td dir="ltr">
                                        <?php if($hasSiteGPS): ?>
                                            <a href="https://www.google.com/maps?q=<?= $record['site_lat'] ?>,<?= $record['site_lng'] ?>" target="_blank" class="map-link text-success fw-semibold" title="<?= htmlspecialchars($record['site_name']) ?>">
                                                <i class="fas fa-building"></i> <?= $t['view_map'] ?>
                                            </a>
                                            <br><small class="text-muted"><?= htmlspecialchars($record['site_name']) ?></small>
                                        <?php else: ?>
                                            <span class="text-muted small"><?= $t['na'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td dir="ltr">
                                        <?php if($hasAttendanceGPS && $hasSiteGPS): ?>
                                            <span class="<?= $rangeClass ?>"><?= $rangeLabel ?></span>
                                            <br><small class="text-muted"><?= $distanceText ?></small>
                                        <?php else: ?>
                                            <span class="text-muted small"><?= $t['na'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $status_class ?> rounded-pill px-3 py-1">
                                            <i class="fas <?= $status_icon ?> me-1"></i> <?= $status_text ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($current_user_role === 'admin'): ?>
    <!-- مودال تعديل مواعيد العمل (للمدير فقط) -->
    <div class="modal fade" id="scheduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="font-family: 'Cairo', sans-serif; border-radius: 12px;">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-clock text-primary me-2"></i> <?= $t['modal_schedule_title'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="attendance.php" method="POST" id="scheduleForm">
                    <input type="hidden" name="update_schedule" value="1">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['label_check_in'] ?></label>
                            <input type="time" class="form-control" name="check_in_time" value="<?= $check_in_required ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['label_check_out'] ?></label>
                            <input type="time" class="form-control" name="check_out_time" value="<?= $check_out_required ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['label_late_threshold'] ?></label>
                            <input type="number" class="form-control" name="late_threshold" value="<?= $late_threshold ?>" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pb-4 px-4">
                        <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"><?= $t['cancel'] ?></button>
                        <button type="submit" class="btn btn-primary px-4 rounded-pill" id="saveScheduleBtn">
                            <i class="fas fa-save me-1"></i> <?= $t['save'] ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Toast Notification HTML -->
    <div class="toast-container">
        <div id="actionToast" class="toast align-items-center text-bg-dark border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">
                    جاري التحديث...
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // تأثير حالات التحميل (Loading States) عند استخدام الفلتر أو الحفظ
        const filterForm = document.getElementById('filterForm');
        if(filterForm) {
            filterForm.addEventListener('submit', function() {
                const btn = document.getElementById('filterBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري البحث...';
                
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري تصفية السجلات...');
            });
        }

        const scheduleForm = document.getElementById('scheduleForm');
        if(scheduleForm) {
            scheduleForm.addEventListener('submit', function() {
                const btn = document.getElementById('saveScheduleBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الحفظ...';
                
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري تحديث مواعيد العمل...');
            });
        }

        // إظهار إشعارات الـ Toast برمجياً
        function showToast(message, duration = 3000) {
            const toastEl = document.getElementById('actionToast');
            document.getElementById('toastMessage').innerHTML = message;
            const toast = new bootstrap.Toast(toastEl, { delay: duration });
            toast.show();
        }

        // تأثير تحميل الروابط الجانبية
        document.querySelectorAll('.nav-link-loading').forEach(link => {
            link.addEventListener('click', function(e) {
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري الانتقال...');
            });
        });

        // إذا تم تحديث المواعيد بنجاح عبر PHP، إظهار Toast بالنجاح
        <?php if(!empty($schedule_success)): ?>
        window.addEventListener('DOMContentLoaded', function() {
            showToast('<i class="fas fa-check-circle me-2 text-success"></i> <?= $schedule_success ?>', 4000);
        });
        <?php endif; ?>
        <?php if(!empty($schedule_error)): ?>
        window.addEventListener('DOMContentLoaded', function() {
            showToast('<i class="fas fa-exclamation-triangle me-2 text-danger"></i> <?= addslashes($schedule_error) ?>', 4000);
        });
        <?php endif; ?>
    </script>

    <style>
        @media print {
            body { background-color: #fff; }
            .sidebar, .navbar-top, .filter-section, button, a, .schedule-info, .toast-container { display: none !important; }
            .main-content { margin: 0 !important; padding: 0 !important; width: 100% !important; }
            .card-custom { box-shadow: none !important; border: none !important; margin: 0 !important; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #000 !important; padding: 8px !important; }
            .badge { color: #000 !important; border: 1px solid #000; padding: 2px 5px !important; }
            .badge-present, .badge-late, .badge-absent { background-color: transparent !important; }
            .map-link { color: #000 !important; }
        }
    </style>
</body>
</html>