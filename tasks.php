<?php
session_start();
require_once 'config.php';

$available_langs = ['ar', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        header("Location: tasks.php");
        exit;
    }
}

$lang_code = 'ar';
if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $available_langs)) {
    $lang_code = $_SESSION['lang'];
}

$lang = [
    'ar' => [
        'title' => 'إدارة المهام | ' . SYSTEM_NAME_AR,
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
        'page_heading' => 'إدارة المهام الميدانية',
        'tasks_list' => 'قائمة المهام',
        'add_task_btn' => 'إسناد مهمة جديدة',
        'th_id' => '#',
        'th_title' => 'عنوان المهمة',
        'th_employee' => 'الموظف الموكل إليه',
        'th_role' => 'الدور',
        'th_assigned_by' => 'بواسطة',
        'th_date_assigned' => 'وقت الإسناد',
        'th_date_updated' => 'آخر تحديث (استلام/إنهاء)',
        'th_status' => 'الحالة',
        'th_actions' => 'إجراءات / تقرير',
        'no_tasks' => 'لا توجد مهام مسجلة حالياً',
        'status_pending' => 'قيد الانتظار',
        'status_in_progress' => 'جاري التنفيذ',
        'status_completed' => 'مكتملة',
        'status_issue' => 'يوجد مشكلة',
        'no_report' => 'لا يوجد تقرير',
        'view_report' => 'عرض التقرير والإثبات',
        'delete_btn' => 'حذف',
        'confirm_delete' => 'هل أنت متأكد من حذف هذه المهمة نهائياً؟',
        'modal_add_title' => 'إسناد مهمة جديدة',
        'task_title_label' => 'عنوان المهمة',
        'description_label' => 'الوصف والتعليمات',
        'assign_to_label' => 'إسناد إلى الموظف',
        'choose_employee' => 'اختر الموظف...',
        'cancel' => 'إلغاء',
        'send_task' => 'إرسال المهمة',
        'modal_report_title' => 'تقرير إنجاز المهمة والإثبات',
        'task_label' => 'المهمة:',
        'close' => 'إغلاق',
        'error_fill_fields' => 'يرجى تعبئة عنوان المهمة واختيار الموظف.',
        'error_add_failed' => 'حدث خطأ أثناء إضافة المهمة: %s',
        'error_not_allowed' => 'لا تملك صلاحية إسناد أو تعديل مهمة لهذا الموظف.',
        'success_task_added' => 'تم إسناد المهمة بنجاح!',
        'success_task_deleted' => 'تم حذف المهمة بنجاح!',
        'success_task_updated' => 'تم تحديث حالة المهمة بنجاح!',
        'error_delete_failed' => 'حدث خطأ أثناء حذف المهمة: %s',
        'error_update_failed' => 'حدث خطأ أثناء تحديث المهمة: %s',
        'unauthorized_action' => 'عذراً، ليس لديك صلاحية لإجراء هذا التعديل.',
        'lang_switch' => 'English',
        'direction' => 'rtl',
        'role_supervisor' => 'مشرف',
        'role_employee' => 'عامل',
        'role_admin' => 'مدير',
        'action_receive' => 'استلام والبدء',
        'action_complete' => 'إنهاء ورفع تقرير',
        'modal_complete_title' => 'إنهاء المهمة ورفع الإثبات',
        'worker_report_label' => 'تقرير الإنجاز (اختياري)',
        'task_image_label' => 'صورة إثبات الإنجاز',
        'submit_report' => 'اعتماد وإنهاء',
    ],
    'en' => [
        'title' => 'Tasks | ' . SYSTEM_NAME_EN,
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
        'page_heading' => 'Field Tasks Management',
        'tasks_list' => 'Tasks List',
        'add_task_btn' => 'Assign New Task',
        'th_id' => '#',
        'th_title' => 'Task Title',
        'th_employee' => 'Assigned Employee',
        'th_role' => 'Role',
        'th_assigned_by' => 'Assigned By',
        'th_date_assigned' => 'Assigned At',
        'th_date_updated' => 'Last Updated (Received/Done)',
        'th_status' => 'Status',
        'th_actions' => 'Actions / Report',
        'no_tasks' => 'No tasks registered yet',
        'status_pending' => 'Pending',
        'status_in_progress' => 'In Progress',
        'status_completed' => 'Completed',
        'status_issue' => 'Issue',
        'no_report' => 'No report',
        'view_report' => 'View Report & Proof',
        'delete_btn' => 'Delete',
        'confirm_delete' => 'Are you sure you want to permanently delete this task?',
        'modal_add_title' => 'Assign New Task',
        'task_title_label' => 'Task Title',
        'description_label' => 'Description & Instructions',
        'assign_to_label' => 'Assign to Employee',
        'choose_employee' => 'Choose employee...',
        'cancel' => 'Cancel',
        'send_task' => 'Send Task',
        'modal_report_title' => 'Task Completion Report & Proof',
        'task_label' => 'Task:',
        'close' => 'Close',
        'error_fill_fields' => 'Please fill in the task title and choose an employee.',
        'error_add_failed' => 'Error adding task: %s',
        'error_not_allowed' => 'You are not allowed to assign or edit a task for this employee.',
        'success_task_added' => 'Task assigned successfully!',
        'success_task_deleted' => 'Task deleted successfully!',
        'success_task_updated' => 'Task status updated successfully!',
        'error_delete_failed' => 'Error deleting task: %s',
        'error_update_failed' => 'Error updating task: %s',
        'unauthorized_action' => 'Sorry, you are not authorized to perform this action.',
        'lang_switch' => 'عربي',
        'direction' => 'ltr',
        'role_supervisor' => 'Supervisor',
        'role_employee' => 'Employee',
        'role_admin' => 'Admin',
        'action_receive' => 'Receive & Start',
        'action_complete' => 'Complete & Report',
        'modal_complete_title' => 'Complete Task & Upload Proof',
        'worker_report_label' => 'Completion Report (Optional)',
        'task_image_label' => 'Proof Image',
        'submit_report' => 'Submit & Complete',
    ],
];

$t = $lang[$lang_code];

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = $_SESSION['user_id'];
$current_user_role = $_SESSION['user_role'];

$stmt_loc = $pdo->prepare("SELECT location_id FROM users WHERE id = ?");
$stmt_loc->execute([$current_user_id]);
$user_location_id = $stmt_loc->fetchColumn();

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

$allowed_assignees = [];
if ($current_user_role == 'admin') {
    $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE role IN ('supervisor', 'employee') ORDER BY name ASC");
    $stmt->execute();
    $allowed_assignees = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($current_user_role == 'supervisor') {
    $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE role = 'employee' AND location_id = ? ORDER BY name ASC");
    $stmt->execute([$user_location_id]);
    $allowed_assignees = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_task'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $assigned_to = $_POST['assigned_to'];
    $assigned_by = $current_user_id;

    if (empty($title) || empty($assigned_to)) {
        $_SESSION['error_msg'] = $t['error_fill_fields'];
    } else {
        $allowed_ids = array_column($allowed_assignees, 'id');
        if (!in_array($assigned_to, $allowed_ids)) {
            $_SESSION['error_msg'] = $t['error_not_allowed'];
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO tasks (title, description, assigned_to, assigned_by, status) VALUES (?, ?, ?, ?, 'pending')");
                $stmt->execute([$title, $description, $assigned_to, $assigned_by]);
                $_SESSION['success_msg'] = $t['success_task_added'];
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = sprintf($t['error_add_failed'], $e->getMessage());
            }
        }
    }
    header("Location: tasks.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $task_id = $_POST['task_id'];
    $new_status = $_POST['new_status'];
    $worker_report = isset($_POST['worker_report']) ? trim($_POST['worker_report']) : null;
    
    $check_stmt = $pdo->prepare("SELECT assigned_to FROM tasks WHERE id = ?");
    $check_stmt->execute([$task_id]);
    $task_owner = $check_stmt->fetchColumn();

    if ($task_owner == $current_user_id) {
        try {
            $image_name = null;
            if (isset($_FILES['task_image']) && $_FILES['task_image']['error'] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['task_image']['tmp_name'];
                $file_ext = strtolower(pathinfo($_FILES['task_image']['name'], PATHINFO_EXTENSION));
                $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($file_ext, $allowed_exts)) {
                    $upload_dir = 'uploads/tasks/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    $image_name = 'task_' . $task_id . '_' . time() . '.' . $file_ext;
                    move_uploaded_file($file_tmp, $upload_dir . $image_name);
                }
            }

            if ($new_status === 'completed') {
                if ($image_name) {
                    $stmt = $pdo->prepare("UPDATE tasks SET status = ?, worker_report = ?, task_image = ? WHERE id = ?");
                    $stmt->execute([$new_status, $worker_report, $image_name, $task_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE tasks SET status = ?, worker_report = ? WHERE id = ?");
                    $stmt->execute([$new_status, $worker_report, $task_id]);
                }
            } else {
                $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
                $stmt->execute([$new_status, $task_id]);
            }
            $_SESSION['success_msg'] = $t['success_task_updated'];
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = sprintf($t['error_update_failed'], $e->getMessage());
        }
    } else {
        $_SESSION['error_msg'] = $t['unauthorized_action'];
    }
    header("Location: tasks.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_task'])) {
    $task_id = $_POST['task_id'];
    $can_delete = true;

    if ($current_user_role === 'supervisor') {
        $check_stmt = $pdo->prepare("SELECT assigned_by, assigned_to FROM tasks WHERE id = ?");
        $check_stmt->execute([$task_id]);
        $task_info = $check_stmt->fetch(PDO::FETCH_ASSOC);

        if ($task_info['assigned_by'] != $current_user_id) {
            $can_delete = false;
            $_SESSION['error_msg'] = $t['unauthorized_action'];
        }
    }

    if ($can_delete) {
        try {
            $img_stmt = $pdo->prepare("SELECT task_image FROM tasks WHERE id = ?");
            $img_stmt->execute([$task_id]);
            $img_file = $img_stmt->fetchColumn();
            if ($img_file && file_exists('uploads/tasks/' . $img_file)) {
                unlink('uploads/tasks/' . $img_file);
            }

            $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
            $stmt->execute([$task_id]);
            $_SESSION['success_msg'] = $t['success_task_deleted'];
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = sprintf($t['error_delete_failed'], $e->getMessage());
        }
    }
    header("Location: tasks.php");
    exit;
}

if ($current_user_role === 'admin') {
    $query = "
        SELECT t.*, 
               w.name as worker_name, w.role as worker_role,
               s.name as supervisor_name 
        FROM tasks t
        JOIN users w ON t.assigned_to = w.id
        JOIN users s ON t.assigned_by = s.id
        ORDER BY t.created_at DESC
    ";
    $tasks = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
} else {
    $query = "
        SELECT t.*, 
               w.name as worker_name, w.role as worker_role,
               s.name as supervisor_name 
        FROM tasks t
        JOIN users w ON t.assigned_to = w.id
        JOIN users s ON t.assigned_by = s.id
        WHERE w.location_id = ? OR t.assigned_to = ?
        ORDER BY t.created_at DESC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$user_location_id, $current_user_id]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$status_labels = [
    'pending'    => ['text' => $t['status_pending'],    'class' => 'badge-pending',    'icon' => 'fa-clock'],
    'in_progress'=> ['text' => $t['status_in_progress'],'class' => 'badge-in_progress','icon' => 'fa-spinner fa-spin'],
    'completed'  => ['text' => $t['status_completed'],  'class' => 'badge-completed',  'icon' => 'fa-check'],
    'issue'      => ['text' => $t['status_issue'],      'class' => 'badge-issue',      'icon' => 'fa-exclamation-triangle'],
];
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
            height: 100vh; background-color: #2c3e50; color: #fff;
            position: fixed; top: 0; width: 250px; padding-top: 20px; z-index: 1000;
            transition: all 0.3s ease;
        }
        .sidebar a { color: #ecf0f1; text-decoration: none; padding: 15px 20px; display: block; font-size: 16px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background-color: #34495e; }
        .sidebar.rtl-active a.active { border-right: 4px solid #3498db; }
        .sidebar.ltr-active a.active { border-left: 4px solid #3498db; }
        .sidebar.rtl-active a i { margin-left: 10px; }
        .sidebar.ltr-active a i { margin-right: 10px; }
        .sidebar a i { width: 20px; text-align: center; }
        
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
        }
        
        .badge-pending { background-color: #f1c40f; color: #fff; }
        .badge-in_progress { background-color: #3498db; color: #fff; }
        .badge-completed { background-color: #2ecc71; color: #fff; }
        .badge-issue { background-color: #e74c3c; color: #fff; }
        .task-desc { max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .lang-btn { background: none; border: 1px solid #3498db; color: #3498db; padding: 6px 16px; border-radius: 20px; font-size: 14px; transition: 0.3s; cursor: pointer; text-decoration: none; }
        .lang-btn:hover { background: #3498db; color: #fff; }
        .role-badge { font-size: 0.7rem; padding: 3px 8px; border-radius: 12px; }
        .role-supervisor { background-color: #ae8645; color: #fff; }
        .role-employee { background-color: #2980b9; color: #fff; }
        .role-admin { background-color: #853980; color: #fff; }
        .time-box { font-size: 0.85rem; }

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
        <a href="tasks.php" class="active"><i class="fas fa-tasks"></i> <?= $t['nav_tasks'] ?></a>
        <a href="attendance.php" class="nav-link-loading"><i class="fas fa-calendar-check"></i> <?= $t['nav_attendance'] ?></a>
        <a href="messages.php" class="nav-link-loading"><i class="fas fa-comments"></i> <?= $t['nav_messages'] ?></a>
        
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
        <a href="locations.php" class="nav-link-loading"><i class="fas fa-map-marker-alt"></i> <?= $t['nav_locations'] ?></a>
        <a href="settings.php" class="nav-link-loading"><i class="fas fa-cog"></i> <?= $t['nav_settings'] ?></a>
        <?php endif; ?>

        <a href="logout.php" class="text-danger mt-5 border-top pt-3"><i class="fas fa-sign-out-alt"></i> <?= $t['nav_logout'] ?></a>
    </div>

    <div class="main-content" style="<?= ($lang_code == 'ar') ? 'margin-right: 250px;' : 'margin-left: 250px;' ?>">
        
        <div class="navbar-top d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h4 class="m-0 fw-bold"><i class="fas fa-tasks text-primary me-2"></i> <?= $t['page_heading'] ?></h4>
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
                <h5 class="m-0 fw-bold text-dark"><?= $t['tasks_list'] ?></h5>
                <button class="btn btn-primary px-4 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                    <i class="fas fa-plus me-1"></i> <?= $t['add_task_btn'] ?>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><?= $t['th_id'] ?></th>
                            <th><?= $t['th_title'] ?></th>
                            <th><?= $t['th_employee'] ?></th>
                            <th><?= $t['th_assigned_by'] ?></th>
                            <th><?= $t['th_date_assigned'] ?></th>
                            <th><?= $t['th_date_updated'] ?></th>
                            <th><?= $t['th_status'] ?></th>
                            <th><?= $t['th_actions'] ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($tasks)): ?>
                            <tr><td colspan="8" class="text-center py-5 text-muted"><?= $t['no_tasks'] ?></td></tr>
                        <?php else: ?>
                            <?php foreach($tasks as $task): 
                                $is_my_task = ($task['assigned_to'] == $current_user_id);
                            ?>
                                <tr>
                                    <td class="fw-bold text-secondary"><?= $task['id'] ?></td>
                                    <td class="text-start">
                                        <div class="fw-semibold <?= $is_my_task ? 'text-primary' : 'text-dark' ?>"><?= htmlspecialchars($task['title']) ?></div>
                                        <div class="text-muted small task-desc" title="<?= htmlspecialchars($task['description'] ?? '') ?>">
                                            <?= htmlspecialchars($task['description'] ?? '') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-user text-muted me-1"></i> <?= htmlspecialchars($task['worker_name']) ?>
                                        <br>
                                        <?php 
                                            if($task['worker_role'] == 'supervisor') { $r_lbl = $t['role_supervisor']; $r_cls = 'role-supervisor'; }
                                            elseif($task['worker_role'] == 'admin') { $r_lbl = $t['role_admin']; $r_cls = 'role-admin'; }
                                            else { $r_lbl = $t['role_employee']; $r_cls = 'role-employee'; }
                                        ?>
                                        <span class="role-badge <?= $r_cls ?>"><?= $r_lbl ?></span>
                                    </td>
                                    <td class="text-secondary"><i class="fas fa-user-tie text-muted me-1"></i> <?= htmlspecialchars($task['supervisor_name']) ?></td>
                                    
                                    <td class="time-box text-muted">
                                        <div dir="ltr"><?= date('Y-m-d', strtotime($task['created_at'])) ?></div>
                                        <div class="small" dir="ltr"><?= date('h:i A', strtotime($task['created_at'])) ?></div>
                                    </td>
                                    
                                    <td class="time-box">
                                        <?php if($task['updated_at'] != $task['created_at']): ?>
                                            <div dir="ltr" class="text-success"><?= date('Y-m-d', strtotime($task['updated_at'])) ?></div>
                                            <div class="small text-muted" dir="ltr"><?= date('h:i A', strtotime($task['updated_at'])) ?></div>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php $status = $status_labels[$task['status']]; ?>
                                        <span class="badge <?= $status['class'] ?> rounded-pill px-3 py-1">
                                            <i class="fas <?= $status['icon'] ?> me-1"></i> <?= $status['text'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center gap-1">
                                            <?php if($is_my_task): ?>
                                                <?php if($task['status'] == 'pending'): ?>
                                                    <form action="tasks.php" method="POST" class="d-inline">
                                                        <input type="hidden" name="update_status" value="1">
                                                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                                        <input type="hidden" name="new_status" value="in_progress">
                                                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-2 status-action-btn" title="<?= $t['action_receive'] ?>">
                                                            <i class="fas fa-play"></i>
                                                        </button>
                                                    </form>
                                                <?php elseif($task['status'] == 'in_progress'): ?>
                                                    <button class="btn btn-sm btn-success rounded-pill px-2" onclick="openCompleteModal(<?= $task['id'] ?>)" title="<?= $t['action_complete'] ?>">
                                                        <i class="fas fa-check-double"></i>
                                                    </button>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if(!empty($task['worker_report']) || !empty($task['task_image'])): ?>
                                                <button class="btn btn-sm btn-outline-info rounded-circle" onclick="viewReport(`<?= htmlspecialchars(addslashes($task['worker_report'] ?? '')) ?>`, `<?= htmlspecialchars(addslashes($task['title'])) ?>`, `<?= htmlspecialchars($task['task_image'] ?? '') ?>`)" title="<?= $t['view_report'] ?>">
                                                    <i class="fas fa-file-alt"></i>
                                                </button>
                                            <?php endif; ?>
                                            
                                            <?php if($task['assigned_by'] == $current_user_id || $current_user_role == 'admin'): ?>
                                            <form action="tasks.php" method="POST" class="d-inline" onsubmit="return confirm('<?= $t['confirm_delete'] ?>');">
                                                <input type="hidden" name="delete_task" value="1">
                                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle delete-task-btn" title="<?= $t['delete_btn'] ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="font-family: 'Cairo', sans-serif; border-radius: 12px;">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-plus-circle text-primary me-2"></i> <?= $t['modal_add_title'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="tasks.php" method="POST" id="addTaskForm">
                        <input type="hidden" name="add_task" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['task_title_label'] ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" required placeholder="<?= $t['task_title_label'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['description_label'] ?></label>
                            <textarea class="form-control" name="description" rows="3" placeholder="<?= $t['description_label'] ?>"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['assign_to_label'] ?> <span class="text-danger">*</span></label>
                            <select class="form-select" name="assigned_to" required>
                                <option value="" selected disabled><?= $t['choose_employee'] ?></option>
                                <?php foreach($allowed_assignees as $assignee): ?>
                                    <option value="<?= $assignee['id'] ?>">
                                        <?= htmlspecialchars($assignee['name']) ?> 
                                        (<?= ($assignee['role'] == 'supervisor') ? $t['role_supervisor'] : $t['role_employee'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(empty($allowed_assignees)): ?>
                                <small class="text-danger mt-1 d-block"><?= $t['error_not_allowed'] ?></small>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"><?= $t['cancel'] ?></button>
                    <button type="submit" form="addTaskForm" class="btn btn-primary px-4 rounded-pill" id="saveTaskBtn" <?= empty($allowed_assignees) ? 'disabled' : '' ?>>
                        <i class="fas fa-paper-plane me-1"></i> <?= $t['send_task'] ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="completeTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="font-family: 'Cairo', sans-serif; border-radius: 12px;">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-success"><i class="fas fa-check-circle text-success me-2"></i> <?= $t['modal_complete_title'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="tasks.php" method="POST" id="completeTaskForm" enctype="multipart/form-data">
                        <input type="hidden" name="update_status" value="1">
                        <input type="hidden" name="new_status" value="completed">
                        <input type="hidden" name="task_id" id="complete_task_id" value="">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><?= $t['worker_report_label'] ?></label>
                            <textarea class="form-control" name="worker_report" rows="3" placeholder="..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small"><i class="fas fa-image text-primary me-1"></i> <?= $t['task_image_label'] ?></label>
                            <input type="file" class="form-control" name="task_image" accept="image/*">
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"><?= $t['cancel'] ?></button>
                    <button type="submit" form="completeTaskForm" class="btn btn-success px-4 rounded-pill" id="saveCompleteBtn">
                        <i class="fas fa-check-double me-1"></i> <?= $t['submit_report'] ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewReportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="font-family: 'Cairo', sans-serif; border-radius: 12px;">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-file-invoice text-info me-2"></i> <?= $t['modal_report_title'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <h6 class="text-primary mb-3 fw-bold" id="reportTaskTitle"></h6>
                    <div class="p-3 bg-light border-0 rounded-3 mb-3 text-secondary">
                        <p id="reportContent" class="m-0" style="white-space: pre-wrap;"></p>
                    </div>
                    <div id="reportImageContainer" class="text-center" style="display: none;">
                        <hr class="text-muted opacity-25">
                        <label class="form-label fw-semibold text-secondary small mb-2"><?= $t['task_image_label'] ?>:</label>
                        <div>
                            <img id="reportImage" src="" alt="Proof Image" class="img-fluid rounded shadow-sm border" style="max-height: 350px; cursor: pointer;" onclick="window.open(this.src, '_blank')">
                        </div>
                        <small class="text-muted d-block mt-2 small">اضغط على الصورة لعرضها بالحجم الكامل</small>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"><?= $t['close'] ?></button>
                </div>
            </div>
        </div>
    </div>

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
        function viewReport(reportText, taskTitle, imageName) {
            document.getElementById('reportTaskTitle').innerText = '<?= $t['task_label'] ?> ' + taskTitle;
            document.getElementById('reportContent').innerText = reportText ? reportText : '<?= $t['no_report'] ?>';
            
            var imgContainer = document.getElementById('reportImageContainer');
            var imgElement = document.getElementById('reportImage');
            
            if (imageName && imageName.trim() !== '') {
                let cleanImgPath = imageName.trim();
                
                if (cleanImgPath.startsWith('http://') || cleanImgPath.startsWith('https://')) {
                    imgElement.src = cleanImgPath;
                } else {
                    cleanImgPath = cleanImgPath.replace(/^(uploads\/tasks\/)+/, '');
                    imgElement.src = 'uploads/tasks/' + cleanImgPath;
                }
                
                imgContainer.style.display = 'block';
            } else {
                imgContainer.style.display = 'none';
                imgElement.src = '';
            }

            var myModal = new bootstrap.Modal(document.getElementById('viewReportModal'));
            myModal.show();
        }

        function openCompleteModal(taskId) {
            document.getElementById('complete_task_id').value = taskId;
            var myModal = new bootstrap.Modal(document.getElementById('completeTaskModal'));
            myModal.show();
        }

        const addTaskForm = document.getElementById('addTaskForm');
        if(addTaskForm) {
            addTaskForm.addEventListener('submit', function() {
                const btn = document.getElementById('saveTaskBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الإرسال...';
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري إسناد المهمة الجديدة...');
            });
        }

        const completeTaskForm = document.getElementById('completeTaskForm');
        if(completeTaskForm) {
            completeTaskForm.addEventListener('submit', function() {
                const btn = document.getElementById('saveCompleteBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الاعتماد...';
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري رفع التقرير وإنهاء المهمة...');
            });
        }

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                if(this.querySelector('input[name="new_status"][value="in_progress"]')) {
                    showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري تحديث حالة المهمة...');
                }
                if(this.querySelector('input[name="delete_task"]')) {
                    showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري حذف المهمة...');
                }
            });
        });

        function showToast(message, duration = 3000) {
            const toastEl = document.getElementById('actionToast');
            document.getElementById('toastMessage').innerHTML = message;
            const toast = new bootstrap.Toast(toastEl, { delay: duration });
            toast.show();
        }

        document.querySelectorAll('.nav-link-loading').forEach(link => {
            link.addEventListener('click', function(e) {
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري الانتقال...');
            });
        });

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