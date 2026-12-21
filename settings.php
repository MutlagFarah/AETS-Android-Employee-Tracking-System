<?php
session_start();
require_once 'config.php';

// ========== إعداد اللغة ==========
$available_langs = ['ar', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: settings.php");
    exit;
}

$lang_code = 'ar';
if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $available_langs)) {
    $lang_code = $_SESSION['lang'];
}

// قاموس الترجمة
$lang = [
    'ar' => [
        'title' => 'الإعدادات | ' . SYSTEM_NAME_AR,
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
        'page_heading' => 'إعدادات الحساب',
        'profile_section' => 'البيانات الشخصية',
        'role_admin' => 'مدير نظام',
        'role_supervisor' => 'مشرف',
        'full_name_label' => 'الاسم الكامل',
        'email_label' => 'البريد الإلكتروني',
        'save_profile_btn' => 'حفظ التعديلات',
        'password_section' => 'تغيير كلمة المرور',
        'old_password' => 'كلمة المرور الحالية',
        'new_password' => 'كلمة المرور الجديدة',
        'confirm_password' => 'تأكيد كلمة المرور الجديدة',
        'password_hint' => 'يفضل أن تحتوي على أرقام وحروف لزيادة الأمان.',
        'update_password_btn' => 'تحديث كلمة المرور',
        'error_fill_fields' => 'يرجى تعبئة جميع الحقول الأساسية.',
        'error_email_taken' => 'البريد الإلكتروني مستخدم بالفعل لحساب آخر.',
        'error_update_failed' => 'حدث خطأ أثناء التحديث: %s',
        'success_profile_updated' => 'تم تحديث البيانات الشخصية بنجاح.',
        'error_fill_password_fields' => 'يرجى تعبئة جميع حقول كلمة المرور.',
        'error_password_mismatch' => 'كلمة المرور الجديدة غير متطابقة مع التأكيد.',
        'error_wrong_old_password' => 'كلمة المرور الحالية غير صحيحة.',
        'success_password_changed' => 'تم تغيير كلمة المرور بنجاح.',
        'lang_switch' => 'English',
        'direction' => 'rtl',
    ],
    'en' => [
        'title' => 'Settings | ' . SYSTEM_NAME_EN,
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
        'page_heading' => 'Account Settings',
        'profile_section' => 'Personal Information',
        'role_admin' => 'System Admin',
        'role_supervisor' => 'Supervisor',
        'full_name_label' => 'Full Name',
        'email_label' => 'Email Address',
        'save_profile_btn' => 'Save Changes',
        'password_section' => 'Change Password',
        'old_password' => 'Current Password',
        'new_password' => 'New Password',
        'confirm_password' => 'Confirm New Password',
        'password_hint' => 'It is recommended to include numbers and letters for better security.',
        'update_password_btn' => 'Update Password',
        'error_fill_fields' => 'Please fill in all required fields.',
        'error_email_taken' => 'This email is already used by another account.',
        'error_update_failed' => 'Update error: %s',
        'success_profile_updated' => 'Profile updated successfully.',
        'error_fill_password_fields' => 'Please fill in all password fields.',
        'error_password_mismatch' => 'New password does not match the confirmation.',
        'error_wrong_old_password' => 'Current password is incorrect.',
        'success_password_changed' => 'Password changed successfully.',
        'lang_switch' => 'عربي',
        'direction' => 'ltr',
    ],
];

$t = $lang[$lang_code];

// التحقق من الجلسة
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);

        if (empty($name) || empty($email)) {
            $_SESSION['error_msg'] = $t['error_fill_fields'];
        } else {
            try {
                $check_stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                $check_stmt->execute([$email, $current_user_id]);
                if ($check_stmt->rowCount() > 0) {
                    $_SESSION['error_msg'] = $t['error_email_taken'];
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                    $stmt->execute([$name, $email, $current_user_id]);
                    $_SESSION['user_name'] = $name;
                    $_SESSION['success_msg'] = $t['success_profile_updated'];
                }
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = sprintf($t['error_update_failed'], $e->getMessage());
            }
        }
        header("Location: settings.php");
        exit;
    }

    if (isset($_POST['update_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
            $_SESSION['error_msg'] = $t['error_fill_password_fields'];
        } elseif ($new_password !== $confirm_password) {
            $_SESSION['error_msg'] = $t['error_password_mismatch'];
        } else {
            $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->execute([$current_user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (password_verify($old_password, $user['password_hash'])) {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $update_stmt->execute([$new_hash, $current_user_id]);
                $_SESSION['success_msg'] = $t['success_password_changed'];
            } else {
                $_SESSION['error_msg'] = $t['error_wrong_old_password'];
            }
        }
        header("Location: settings.php");
        exit;
    }
}

// استرجاع رسائل الجلسة للـ Toast
if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $error_msg = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}

$stmt = $pdo->prepare("SELECT name, email, role FROM users WHERE id = ?");
$stmt->execute([$current_user_id]);
$current_user = $stmt->fetch(PDO::FETCH_ASSOC);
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
            margin-bottom: 30px;
        }
        .card-custom {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            background: #fff;
            padding: 25px;
            margin-bottom: 20px;
        }
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }
        .rtl-avatar {
            margin-left: 20px;
        }
        .ltr-avatar {
            margin-right: 20px;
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
        .lang-btn:hover {
            background: #3498db;
            color: #fff;
        }
        /* Toast Notification Styles */
        .toast-container {
            position: fixed;
            bottom: 20px;
            <?= ($lang_code == 'ar') ? 'left: 20px;' : 'right: 20px;' ?>
            z-index: 1080;
        }
        /* مؤشر قوة كلمة المرور */
        .password-strength-bar {
            height: 5px;
            transition: all 0.3s ease;
            border-radius: 3px;
            margin-top: 5px;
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
        <a href="attendance.php" class="nav-link-loading"><i class="fas fa-calendar-check"></i> <?= $t['nav_attendance'] ?></a>
        <a href="messages.php" class="nav-link-loading"><i class="fas fa-comments"></i> <?= $t['nav_messages'] ?></a>
        <a href="locations.php" class="nav-link-loading"><i class="fas fa-map-marker-alt"></i> <?= $t['nav_locations'] ?></a>
        <a href="settings.php" class="active"><i class="fas fa-cog"></i> <?= $t['nav_settings'] ?></a>
        <a href="logout.php" class="text-danger mt-5 border-top pt-3"><i class="fas fa-sign-out-alt"></i> <?= $t['nav_logout'] ?></a>
    </div>

    <div class="main-content" style="<?= ($lang_code == 'ar') ? 'margin-right: 250px;' : 'margin-left: 250px;' ?>">
        
        <div class="navbar-top d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h4 class="m-0 fw-bold"><i class="fas fa-cog text-primary me-2"></i> <?= $t['page_heading'] ?></h4>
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

        <div class="row">
            <!-- نموذج تعديل البيانات الشخصية -->
            <div class="col-md-6">
                <div class="card-custom h-100">
                    <div class="profile-header">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($current_user['name']) ?>&background=3498db&color=fff&fontFamily=Cairo&size=150" 
                             class="profile-avatar <?= ($lang_code == 'ar') ? 'rtl-avatar' : 'ltr-avatar' ?> shadow-sm" alt="User">
                        <div>
                            <h4 class="m-0 fw-bold text-dark"><?= htmlspecialchars($current_user['name']) ?></h4>
                            <span class="badge bg-secondary mt-2 px-3 py-2 fw-normal">
                                <i class="fas <?= $current_user['role'] == 'admin' ? 'fa-user-shield' : 'fa-user-tie' ?> me-1"></i> 
                                <?= $current_user['role'] == 'admin' ? $t['role_admin'] : $t['role_supervisor'] ?>
                            </span>
                        </div>
                    </div>

                    <form action="settings.php" method="POST" id="profileForm">
                        <input type="hidden" name="update_profile" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold"><?= $t['full_name_label'] ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($current_user['name']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><?= $t['email_label'] ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($current_user['email']) ?>" required dir="ltr">
                            </div>
                        </div>

                        <button type="submit" id="saveProfileBtn" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> <?= $t['save_profile_btn'] ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- نموذج تغيير كلمة المرور -->
            <div class="col-md-6">
                <div class="card-custom h-100">
                    <h5 class="fw-bold mb-4 border-bottom pb-3 text-dark"><i class="fas fa-lock text-warning me-2"></i> <?= $t['password_section'] ?></h5>
                    
                    <form action="settings.php" method="POST" id="passwordForm">
                        <input type="hidden" name="update_password" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><?= $t['old_password'] ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-key text-muted"></i></span>
                                <input type="password" class="form-control" id="old_password" name="old_password" placeholder="<?= $t['old_password'] ?>" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="old_password"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"><?= $t['new_password'] ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-shield-alt text-muted"></i></span>
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="<?= $t['new_password'] ?>" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password"><i class="fas fa-eye"></i></button>
                            </div>
                            <div id="passwordStrengthBar" class="password-strength-bar w-0 bg-secondary"></div>
                            <div class="form-text mt-1"><?= $t['password_hint'] ?></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold"><?= $t['confirm_password'] ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-check-circle text-muted"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="<?= $t['confirm_password'] ?>" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="confirm_password"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>

                        <button type="submit" id="savePasswordBtn" class="btn btn-warning px-4 text-dark fw-bold shadow-sm">
                            <i class="fas fa-sync-alt me-1"></i> <?= $t['update_password_btn'] ?>
                        </button>
                    </form>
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
        // دالة عرض الـ Toast
        function showToast(message, duration = 3000) {
            const toastEl = document.getElementById('actionToast');
            document.getElementById('toastMessage').innerHTML = message;
            const toast = new bootstrap.Toast(toastEl, { delay: duration });
            toast.show();
        }

        // خاصية إظهار/إخفاء كلمة المرور
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });

        // مؤشر قوة كلمة المرور التفاعلي
        const newPasswordInput = document.getElementById('new_password');
        if(newPasswordInput) {
            newPasswordInput.addEventListener('input', function() {
                const val = this.value;
                const bar = document.getElementById('passwordStrengthBar');
                let strength = 0;
                if (val.length >= 6) strength++;
                if (val.match(/[0-9]/)) strength++;
                if (val.match(/[^a-zA-Z0-9]/)) strength++;

                bar.className = 'password-strength-bar';
                if (val.length === 0) {
                    bar.style.width = '0%';
                } else if (strength === 1) {
                    bar.style.width = '33%';
                    bar.classList.add('bg-danger');
                } else if (strength === 2) {
                    bar.style.width = '66%';
                    bar.classList.add('bg-warning');
                } else {
                    bar.style.width = '100%';
                    bar.classList.add('bg-success');
                }
            });
        }

        // حالات التحميل عند إرسال النماذج
        const profileForm = document.getElementById('profileForm');
        if(profileForm) {
            profileForm.addEventListener('submit', function() {
                const btn = document.getElementById('saveProfileBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الحفظ...';
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري تحديث البيانات الشخصية...');
            });
        }

        const passwordForm = document.getElementById('passwordForm');
        if(passwordForm) {
            passwordForm.addEventListener('submit', function() {
                const btn = document.getElementById('savePasswordBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري التحديث...';
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري تحديث كلمة المرور...');
            });
        }

        // تأثير تحميل الروابط الجانبية
        document.querySelectorAll('.nav-link-loading').forEach(link => {
            link.addEventListener('click', function(e) {
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري التحميل...');
            });
        });

        // إظهار رسائل الجلسة عبر الـ Toast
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