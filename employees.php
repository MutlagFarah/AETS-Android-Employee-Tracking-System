<?php
session_start();
require_once 'config.php';

// ========== إعداد اللغة ==========
$available_langs = ['ar', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: employees.php");
    exit;
}

$lang_code = 'ar';
if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $available_langs)) {
    $lang_code = $_SESSION['lang'];
}

// ========== قاموس الترجمة ==========
$lang = [
    'ar' => [
        'title' => 'إدارة الموظفين | ' . SYSTEM_NAME_AR,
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
        'page_heading' => 'إدارة الموظفين',
        'add_employee_btn' => 'إضافة موظف جديد',
        'employees_list' => 'قائمة الموظفين',
        'th_id' => '#',
        'th_name' => 'الاسم',
        'th_email' => 'البريد الإلكتروني',
        'th_role' => 'الصلاحية',
        'th_supervisor' => 'المشرف المسؤول',
        'th_location' => 'موقع العمل',
        'th_join_date' => 'تاريخ الانضمام',
        'th_actions' => 'إجراءات',
        'no_employees' => 'لا يوجد موظفين مسجلين حالياً',
        'role_admin' => 'مدير',
        'role_supervisor' => 'مشرف',
        'role_employee' => 'عامل/موظف',
        'no_supervisor' => '-',
        'no_location' => 'غير محدد',
        'confirm_delete' => 'هل أنت متأكد من حذف الموظف (%s)؟',
        'edit_title' => 'تعديل بيانات الموظف',
        'add_title' => 'إضافة موظف جديد',
        'full_name' => 'الاسم الكامل',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور الافتراضية',
        'password_optional' => 'كلمة المرور الجديدة (اتركه فارغاً إن لم ترغب بتغييرها)',
        'role_label' => 'صلاحية النظام',
        'supervisor_label' => 'المشرف المسؤول',
        'location_label' => 'موقع العمل',
        'no_supervisor_option' => 'بدون مشرف',
        'no_location_option' => 'غير محدد',
        'role_employee_option' => 'عامل / موظف ميداني',
        'role_supervisor_option' => 'مشرف',
        'role_admin_option' => 'مدير نظام',
        'cancel' => 'إلغاء',
        'save_employee' => 'حفظ الموظف',
        'save_changes' => 'حفظ التعديلات',
        'fill_all_fields' => 'يرجى تعبئة جميع الحقول الأساسية.',
        'email_exists' => 'البريد الإلكتروني مسجل مسبقاً.',
        'add_error' => 'حدث خطأ أثناء الإضافة: %s',
        'name_email_required' => 'الاسم والبريد الإلكتروني مطلوبان.',
        'update_success' => 'تم تحديث بيانات الموظف بنجاح!',
        'update_error' => 'حدث خطأ أثناء التحديث: %s',
        'email_used' => 'البريد الإلكتروني مستخدم بالفعل لموظف آخر.',
        'self_delete' => 'لا يمكنك حذف حسابك الحالي.',
        'delete_success' => 'تم حذف الموظف بنجاح!',
        'delete_error' => 'فشل حذف الموظف (قد يكون مرتبطاً ببيانات أخرى): %s',
        'add_success' => 'تم إضافة الموظف بنجاح!',
        'lang_switch' => 'English',
        'direction' => 'rtl',
        'unauthorized_action' => 'عذراً، ليس لديك صلاحية لإجراء هذا التعديل على هذا الفرع.',
    ],
    'en' => [
        'title' => 'Employees | ' . SYSTEM_NAME_EN,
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
        'page_heading' => 'Employees Management',
        'add_employee_btn' => 'Add New Employee',
        'employees_list' => 'Employees List',
        'th_id' => '#',
        'th_name' => 'Name',
        'th_email' => 'Email',
        'th_role' => 'Role',
        'th_supervisor' => 'Supervisor',
        'th_location' => 'Work Location',
        'th_join_date' => 'Join Date',
        'th_actions' => 'Actions',
        'no_employees' => 'No employees registered yet',
        'role_admin' => 'Admin',
        'role_supervisor' => 'Supervisor',
        'role_employee' => 'Employee',
        'no_supervisor' => '-',
        'no_location' => 'Not specified',
        'confirm_delete' => 'Are you sure you want to delete employee (%s)?',
        'edit_title' => 'Edit Employee Data',
        'add_title' => 'Add New Employee',
        'full_name' => 'Full Name',
        'email' => 'Email',
        'password' => 'Default Password',
        'password_optional' => 'New Password (leave blank to keep unchanged)',
        'role_label' => 'System Role',
        'supervisor_label' => 'Supervisor',
        'location_label' => 'Work Location',
        'no_supervisor_option' => 'No Supervisor',
        'no_location_option' => 'Not specified',
        'role_employee_option' => 'Employee',
        'role_supervisor_option' => 'Supervisor',
        'role_admin_option' => 'Admin',
        'cancel' => 'Cancel',
        'save_employee' => 'Save Employee',
        'save_changes' => 'Save Changes',
        'fill_all_fields' => 'Please fill in all required fields.',
        'email_exists' => 'Email already registered.',
        'add_error' => 'Error adding employee: %s',
        'name_email_required' => 'Name and email are required.',
        'update_success' => 'Employee data updated successfully!',
        'update_error' => 'Error updating employee: %s',
        'email_used' => 'Email already used by another employee.',
        'self_delete' => 'You cannot delete your own account.',
        'delete_success' => 'Employee deleted successfully!',
        'delete_error' => 'Failed to delete employee (may be linked to other data): %s',
        'add_success' => 'Employee added successfully!',
        'lang_switch' => 'عربي',
        'direction' => 'ltr',
        'unauthorized_action' => 'Sorry, you are not authorized to perform this action on this branch.',
    ],
];

$t = $lang[$lang_code];

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// جلب رقم الفرع (location_id) للمستخدم الحالي
$stmt_loc = $pdo->prepare("SELECT location_id FROM users WHERE id = ?");
$stmt_loc->execute([$user_id]);
$user_location_id = $stmt_loc->fetchColumn();

// استرجاع رسائل الجلسة
$success_msg = '';
$error_msg = '';
if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $error_msg = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}

// ================== معالجة إضافة موظف ==================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_employee'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $role = $_POST['role'];
    $supervisor_id = !empty($_POST['supervisor_id']) ? $_POST['supervisor_id'] : NULL;
    $location_id = !empty($_POST['location_id']) ? $_POST['location_id'] : NULL;

    // حماية للمشرف: لا يمكنه إضافة موظف لفرع آخر
    if ($user_role === 'supervisor' && $location_id != $user_location_id) {
        $_SESSION['error_msg'] = $t['unauthorized_action'];
        header("Location: employees.php");
        exit;
    }

    if (empty($name) || empty($email) || empty($pass)) {
        $_SESSION['error_msg'] = $t['fill_all_fields'];
    } else {
        try {
            $password_hash = password_hash($pass, PASSWORD_DEFAULT);
            $api_token = bin2hex(random_bytes(16));
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, api_token, supervisor_id, location_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $password_hash, $role, $api_token, $supervisor_id, $location_id]);
            $_SESSION['success_msg'] = $t['add_success'];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $_SESSION['error_msg'] = $t['email_exists'];
            } else {
                $_SESSION['error_msg'] = sprintf($t['add_error'], $e->getMessage());
            }
        }
    }
    header("Location: employees.php");
    exit;
}

// ================== معالجة تحديث موظف ==================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_employee'])) {
    $id = intval($_POST['employee_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $supervisor_id = !empty($_POST['supervisor_id']) ? $_POST['supervisor_id'] : NULL;
    $location_id = !empty($_POST['location_id']) ? $_POST['location_id'] : NULL;
    $new_password = trim($_POST['password'] ?? '');

    // التحقق من صلاحية المشرف للتعديل
    if ($user_role === 'supervisor') {
        $check_emp = $pdo->prepare("SELECT location_id FROM users WHERE id = ?");
        $check_emp->execute([$id]);
        $emp_current_loc = $check_emp->fetchColumn();

        if ($emp_current_loc != $user_location_id || $location_id != $user_location_id) {
            $_SESSION['error_msg'] = $t['unauthorized_action'];
            header("Location: employees.php");
            exit;
        }
    }

    if (empty($name) || empty($email)) {
        $_SESSION['error_msg'] = $t['name_email_required'];
    } else {
        try {
            if (!empty($new_password)) {
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, role=?, password_hash=?, supervisor_id=?, location_id=? WHERE id=?");
                $stmt->execute([$name, $email, $role, $password_hash, $supervisor_id, $location_id, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, role=?, supervisor_id=?, location_id=? WHERE id=?");
                $stmt->execute([$name, $email, $role, $supervisor_id, $location_id, $id]);
            }
            $_SESSION['success_msg'] = $t['update_success'];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $_SESSION['error_msg'] = $t['email_used'];
            } else {
                $_SESSION['error_msg'] = sprintf($t['update_error'], $e->getMessage());
            }
        }
    }
    header("Location: employees.php");
    exit;
}

// ================== معالجة حذف موظف ==================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_employee'])) {
    $id = intval($_POST['employee_id']);
    
    if ($user_role === 'supervisor') {
        $check_emp = $pdo->prepare("SELECT location_id FROM users WHERE id = ?");
        $check_emp->execute([$id]);
        $emp_current_loc = $check_emp->fetchColumn();

        if ($emp_current_loc != $user_location_id) {
            $_SESSION['error_msg'] = $t['unauthorized_action'];
            header("Location: employees.php");
            exit;
        }
    }

    if ($id == $_SESSION['user_id']) {
        $_SESSION['error_msg'] = $t['self_delete'];
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
            $stmt->execute([$id]);
            $_SESSION['success_msg'] = $t['delete_success'];
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = sprintf($t['delete_error'], $e->getMessage());
        }
    }
    header("Location: employees.php");
    exit;
}

// ================== جلب البيانات للعرض ==================
if ($user_role === 'admin') {
    $query = "
        SELECT u.id, u.name, u.email, u.role, u.created_at, 
               s.name as supervisor_name, 
               l.name as location_name,
               u.supervisor_id, u.location_id
        FROM users u
        LEFT JOIN users s ON u.supervisor_id = s.id
        LEFT JOIN locations l ON u.location_id = l.id
        ORDER BY u.id DESC
    ";
    $employees = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
    
    $supervisors = $pdo->query("SELECT id, name FROM users WHERE role IN ('admin', 'supervisor')")->fetchAll(PDO::FETCH_ASSOC);
    $locations = $pdo->query("SELECT id, name FROM locations")->fetchAll(PDO::FETCH_ASSOC);

} else {
    $query = "
        SELECT u.id, u.name, u.email, u.role, u.created_at, 
               s.name as supervisor_name, 
               l.name as location_name,
               u.supervisor_id, u.location_id
        FROM users u
        LEFT JOIN users s ON u.supervisor_id = s.id
        LEFT JOIN locations l ON u.location_id = l.id
        WHERE u.location_id = ?
        ORDER BY u.id DESC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$user_location_id]);
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt_sup = $pdo->prepare("SELECT id, name FROM users WHERE role IN ('admin', 'supervisor') AND location_id = ?");
    $stmt_sup->execute([$user_location_id]);
    $supervisors = $stmt_sup->fetchAll(PDO::FETCH_ASSOC);

    $stmt_loc = $pdo->prepare("SELECT id, name FROM locations WHERE id = ?");
    $stmt_loc->execute([$user_location_id]);
    $locations = $stmt_loc->fetchAll(PDO::FETCH_ASSOC);
}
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
        body {
            background-color: #f4f6f9;
            font-family: 'Cairo', sans-serif;
            overflow-x: hidden;
        }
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
        .sidebar a:hover, .sidebar a.active {
            background-color: #34495e;
        }
        .sidebar.rtl-active a.active {
            border-right: 4px solid #3498db;
        }
        .sidebar.ltr-active a.active {
            border-left: 4px solid #3498db;
        }
        .sidebar.rtl-active a i {
            margin-left: 10px;
        }
        .sidebar.ltr-active a i {
            margin-right: 10px;
        }
        .sidebar a i {
            width: 20px;
            text-align: center;
        }
        .main-content {
            padding: 20px;
        }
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
        }
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        .badge-role-admin { background-color: #853980; color: #fff; }
        .badge-role-supervisor { background-color: #ae8645; color: #fff; }
        .badge-role-employee { background-color: #2980b9; color: #fff; }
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
        .lang-btn:hover {
            background: #3498db;
            color: #fff;
        }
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

    <!-- الشريط الجانبي -->
    <div class="sidebar <?= ($lang_code == 'ar') ? 'rtl-active' : 'ltr-active' ?>" 
         style="<?= ($lang_code == 'ar') ? 'right: 0;' : 'left: 0;' ?>">
        <h4 class="text-center mb-4 border-bottom pb-3 fw-bold"><?= $t['sidebar_brand'] ?></h4>
        <a href="index.php" class="nav-link-loading"><i class="fas fa-home"></i> <?= $t['nav_home'] ?></a>
        <a href="employees.php" class="active"><i class="fas fa-users"></i> <?= $t['nav_employees'] ?></a>
        <a href="tasks.php" class="nav-link-loading"><i class="fas fa-tasks"></i> <?= $t['nav_tasks'] ?></a>
        <a href="attendance.php" class="nav-link-loading"><i class="fas fa-calendar-check"></i> <?= $t['nav_attendance'] ?></a>
        <a href="messages.php" class="nav-link-loading"><i class="fas fa-comments"></i> <?= $t['nav_messages'] ?></a>
        
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
        <a href="locations.php" class="nav-link-loading"><i class="fas fa-map-marker-alt"></i> <?= $t['nav_locations'] ?></a>
        <a href="settings.php" class="nav-link-loading"><i class="fas fa-cog"></i> <?= $t['nav_settings'] ?></a>
        <?php endif; ?>
        
        <a href="logout.php" class="text-danger mt-5 border-top pt-3"><i class="fas fa-sign-out-alt"></i> <?= $t['nav_logout'] ?></a>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="main-content" style="<?= ($lang_code == 'ar') ? 'margin-right: 250px;' : 'margin-left: 250px;' ?>">
        
        <div class="navbar-top d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h4 class="m-0 fw-bold text-dark"><i class="fas fa-users text-primary me-2"></i> <?= $t['page_heading'] ?></h4>
            <div class="d-flex align-items-center gap-3">
                <a href="?lang=<?= ($lang_code == 'ar') ? 'en' : 'ar' ?>" class="lang-btn">
                    <i class="fas fa-language me-1"></i> <?= $t['lang_switch'] ?>
                </a>
                <div class="user-profile d-flex align-items-center">
                    <span class="me-3 fw-semibold text-secondary"><?= $t['welcome'] ?> <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name']) ?>&background=3498db&color=fff&fontFamily=Cairo" class="rounded-circle shadow-sm" width="40" alt="User">
                </div>
            </div>
        </div>

        <div class="card-custom mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="m-0 fw-bold text-dark"><?= $t['employees_list'] ?></h5>
                <button class="btn btn-primary px-4 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                    <i class="fas fa-plus me-1"></i> <?= $t['add_employee_btn'] ?>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><?= $t['th_id'] ?></th>
                            <th><?= $t['th_name'] ?></th>
                            <th><?= $t['th_email'] ?></th>
                            <th><?= $t['th_role'] ?></th>
                            <th><?= $t['th_supervisor'] ?></th>
                            <th><?= $t['th_location'] ?></th>
                            <th><?= $t['th_join_date'] ?></th>
                            <th><?= $t['th_actions'] ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($employees)): ?>
                            <tr><td colspan="8" class="text-center py-5 text-muted"><?= $t['no_employees'] ?></td></tr>
                        <?php else: ?>
                            <?php foreach($employees as $emp): ?>
                                <tr>
                                    <td class="fw-bold text-secondary"><?= $emp['id'] ?></td>
                                    <td class="fw-semibold text-start"><i class="fas fa-user-circle text-muted me-1"></i> <?= htmlspecialchars($emp['name']) ?></td>
                                    <td class="text-muted" dir="ltr"><?= htmlspecialchars($emp['email']) ?></td>
                                    <td>
                                        <?php
                                            $role_class = '';
                                            $role_name = '';
                                            switch($emp['role']) {
                                                case 'admin': $role_class = 'badge-role-admin'; $role_name = $t['role_admin']; break;
                                                case 'supervisor': $role_class = 'badge-role-supervisor'; $role_name = $t['role_supervisor']; break;
                                                case 'employee': $role_class = 'badge-role-employee'; $role_name = $t['role_employee']; break;
                                            }
                                        ?>
                                        <span class="badge <?= $role_class ?> rounded-pill px-3 py-1"><?= $role_name ?></span>
                                    </td>
                                    <td>
                                        <?= $emp['supervisor_name'] ? '<i class="fas fa-user-tie text-muted me-1"></i> ' . htmlspecialchars($emp['supervisor_name']) : '<span class="text-muted">'.$t['no_supervisor'].'</span>' ?>
                                    </td>
                                    <td>
                                        <?= $emp['location_name'] ? '<i class="fas fa-map-marker-alt text-danger me-1"></i> ' . htmlspecialchars($emp['location_name']) : '<span class="text-muted">'.$t['no_location'].'</span>' ?>
                                    </td>
                                    <td dir="ltr" class="text-muted"><?= date('Y-m-d', strtotime($emp['created_at'])) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-info rounded-circle me-1" title="<?= $t['edit_title'] ?>"
                                                onclick='openEditModal(
                                                    <?= $emp['id'] ?>,
                                                    <?= json_encode($emp['name'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                                                    <?= json_encode($emp['email'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                                                    <?= json_encode($emp['role'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                                                    <?= json_encode($emp['supervisor_id'] ?? '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                                                    <?= json_encode($emp['location_id'] ?? '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
                                                )'>
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form method="post" style="display:inline;" onsubmit="return confirm('<?= sprintf($t['confirm_delete'], htmlspecialchars($emp['name'], ENT_QUOTES)) ?>');">
                                            <input type="hidden" name="delete_employee" value="1">
                                            <input type="hidden" name="employee_id" value="<?= $emp['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle delete-btn" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- نافذة إضافة موظف جديد -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="font-family: 'Cairo', sans-serif; border-radius: 12px;">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark" id="addEmployeeModalLabel"><i class="fas fa-user-plus text-primary me-2"></i> <?= $t['add_title'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="employees.php" method="POST" id="addEmpForm">
                        <input type="hidden" name="add_employee" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['full_name'] ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required placeholder="<?= $t['full_name'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['email'] ?> <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required placeholder="example@company.com">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['password'] ?> <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" required placeholder="<?= $t['password'] ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['role_label'] ?> <span class="text-danger">*</span></label>
                            <select class="form-select" name="role" required>
                                <option value="employee" selected><?= $t['role_employee_option'] ?></option>
                                <?php if($user_role === 'admin'): ?>
                                <option value="supervisor"><?= $t['role_supervisor_option'] ?></option>
                                <option value="admin"><?= $t['role_admin_option'] ?></option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['supervisor_label'] ?></label>
                            <select class="form-select" name="supervisor_id">
                                <option value=""><?= $t['no_supervisor_option'] ?></option>
                                <?php foreach($supervisors as $sup): ?>
                                    <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['location_label'] ?></label>
                            <select class="form-select" name="location_id" required>
                                <?php if($user_role === 'admin'): ?>
                                    <option value=""><?= $t['no_location_option'] ?></option>
                                <?php endif; ?>
                                
                                <?php foreach($locations as $loc): ?>
                                    <option value="<?= $loc['id'] ?>" <?= ($user_role === 'supervisor') ? 'selected' : '' ?>><?= htmlspecialchars($loc['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"><?= $t['cancel'] ?></button>
                    <button type="submit" form="addEmpForm" class="btn btn-primary px-4 rounded-pill" id="saveAddBtn">
                        <i class="fas fa-save me-1"></i> <?= $t['save_employee'] ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- نافذة تعديل موظف -->
    <div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-labelledby="editEmployeeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="font-family: 'Cairo', sans-serif; border-radius: 12px;">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark" id="editEmployeeModalLabel"><i class="fas fa-user-edit text-success me-2"></i> <?= $t['edit_title'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="employees.php" method="POST" id="editEmpForm">
                        <input type="hidden" name="update_employee" value="1">
                        <input type="hidden" name="employee_id" id="edit_employee_id">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['full_name'] ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="edit_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['email'] ?> <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="edit_email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['password_optional'] ?></label>
                            <input type="password" class="form-control" name="password" placeholder="<?= $t['password_optional'] ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['role_label'] ?> <span class="text-danger">*</span></label>
                            <select class="form-select" name="role" id="edit_role" required>
                                <option value="employee"><?= $t['role_employee_option'] ?></option>
                                <?php if($user_role === 'admin'): ?>
                                <option value="supervisor"><?= $t['role_supervisor_option'] ?></option>
                                <option value="admin"><?= $t['role_admin_option'] ?></option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['supervisor_label'] ?></label>
                            <select class="form-select" name="supervisor_id" id="edit_supervisor_id">
                                <option value=""><?= $t['no_supervisor_option'] ?></option>
                                <?php foreach($supervisors as $sup): ?>
                                    <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['location_label'] ?></label>
                            <select class="form-select" name="location_id" id="edit_location_id" required>
                                <?php if($user_role === 'admin'): ?>
                                    <option value=""><?= $t['no_location_option'] ?></option>
                                <?php endif; ?>
                                
                                <?php foreach($locations as $loc): ?>
                                    <option value="<?= $loc['id'] ?>"><?= htmlspecialchars($loc['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"><?= $t['cancel'] ?></button>
                    <button type="submit" form="editEmpForm" class="btn btn-success px-4 rounded-pill" id="saveEditBtn">
                        <i class="fas fa-check me-1"></i> <?= $t['save_changes'] ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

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
        function openEditModal(id, name, email, role, supervisorId, locationId) {
            document.getElementById('edit_employee_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            
            var roleSelect = document.getElementById('edit_role');
            roleSelect.value = role;
            
            var supSelect = document.getElementById('edit_supervisor_id');
            if (supervisorId === null || supervisorId === '' || supervisorId === 'null') {
                supSelect.value = '';
            } else {
                supSelect.value = supervisorId;
            }
            
            var locSelect = document.getElementById('edit_location_id');
            if (locationId === null || locationId === '' || locationId === 'null') {
                locSelect.value = '';
            } else {
                locSelect.value = locationId;
            }
            
            var editModal = new bootstrap.Modal(document.getElementById('editEmployeeModal'));
            editModal.show();
        }

        // تأثير حالات التحميل (Loading States) وإظهار الـ Toast
        const addEmpForm = document.getElementById('addEmpForm');
        if(addEmpForm) {
            addEmpForm.addEventListener('submit', function() {
                const btn = document.getElementById('saveAddBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الحفظ...';
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري إضافة الموظف الجديد...');
            });
        }

        const editEmpForm = document.getElementById('editEmpForm');
        if(editEmpForm) {
            editEmpForm.addEventListener('submit', function() {
                const btn = document.getElementById('saveEditBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الحفظ...';
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري تحديث بيانات الموظف...');
            });
        }

        // إشعار حذف موظف
        document.querySelectorAll('form[onsubmit]').forEach(form => {
            form.addEventListener('submit', function(e) {
                if(this.querySelector('input[name="delete_employee"]')) {
                    showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري حذف الموظف...');
                }
            });
        });

        // دوال عرض الـ Toast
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

        // رسائل النجاح والخطأ القادمة من الـ Session عبر الـ Toast
        <?php if(!empty($success_msg)): ?>
        window.addEventListener('DOMContentLoaded', function() {
            showToast('<i class="fas fa-check-circle me-2 text-success"></i> <?= $success_msg ?>', 4000);
        });
        <?php endif; ?>
        <?php if(!empty($error_msg)): ?>
        window.addEventListener('DOMContentLoaded', function() {
            showToast('<i class="fas fa-exclamation-triangle me-2 text-danger"></i> <?= addslashes($error_msg) ?>', 4000);
        });
        <?php endif; ?>
    </script>
</body>
</html>