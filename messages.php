<?php
session_start();
require_once 'config.php';

// ========== إعداد اللغة ==========
$available_langs = ['ar', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    // منع إعادة التوجيه إذا كان الطلب من نوع POST (حتى لا تُفقد بيانات الرسالة)
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        header("Location: messages.php" . (isset($_GET['user']) ? "?user=" . intval($_GET['user']) : ""));
        exit;
    }
}

$lang_code = 'ar';
if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $available_langs)) {
    $lang_code = $_SESSION['lang'];
}

// قاموس الترجمة
$lang = [
    'ar' => [
        'title' => 'الرسائل والتواصل | ' . SYSTEM_NAME_AR,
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
        'page_heading' => 'الرسائل والتواصل المباشر',
        'contacts_heading' => 'جهات الاتصال',
        'no_users' => 'لا يوجد مستخدمين متاحين.',
        'role_employee' => 'عامل/موظف',
        'role_supervisor' => 'مشرف',
        'role_admin' => 'مدير',
        'role_field_worker' => 'عامل ميداني',
        'management_supervision' => 'إدارة/إشراف',
        'no_messages' => 'لا توجد رسائل سابقة. ابدأ المحادثة الآن!',
        'welcome_title' => 'مرحباً بك في نظام الرسائل',
        'welcome_text' => 'اختر جهة اتصال من القائمة الجانبية لبدء المحادثة وإرسال التعليمات للموظفين.',
        'placeholder_message' => 'اكتب رسالتك هنا...',
        'send_btn_title' => 'إرسال',
        'error_empty_message' => 'لا يمكن إرسال رسالة فارغة.',
        'error_send_failed' => 'حدث خطأ أثناء إرسال الرسالة: %s',
        'error_not_allowed' => 'عذراً، لا تملك صلاحية مراسلة هذا المستخدم.',
        'success_message_sent' => 'تم إرسال الرسالة بنجاح!',
        'lang_switch' => 'English',
        'direction' => 'rtl',
    ],
    'en' => [
        'title' => 'Messages | ' . SYSTEM_NAME_EN,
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
        'page_heading' => 'Messages & Direct Communication',
        'contacts_heading' => 'Contacts',
        'no_users' => 'No users available.',
        'role_employee' => 'Employee',
        'role_supervisor' => 'Supervisor',
        'role_admin' => 'Admin',
        'role_field_worker' => 'Field Worker',
        'management_supervision' => 'Management / Supervision',
        'no_messages' => 'No previous messages. Start the conversation now!',
        'welcome_title' => 'Welcome to the Messaging System',
        'welcome_text' => 'Select a contact from the side list to start chatting and send instructions to employees.',
        'placeholder_message' => 'Type your message here...',
        'send_btn_title' => 'Send',
        'error_empty_message' => 'Cannot send an empty message.',
        'error_send_failed' => 'Error sending message: %s',
        'error_not_allowed' => 'Sorry, you are not allowed to message this user.',
        'success_message_sent' => 'Message sent successfully!',
        'lang_switch' => 'عربي',
        'direction' => 'ltr',
    ],
];

$t = $lang[$lang_code];

// التحقق من الجلسة والصلاحيات
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = $_SESSION['user_id'];
$current_user_role = $_SESSION['user_role'];

// جلب رقم الفرع للمستخدم الحالي
$stmt_loc = $pdo->prepare("SELECT location_id FROM users WHERE id = ?");
$stmt_loc->execute([$current_user_id]);
$user_location_id = $stmt_loc->fetchColumn();

// استرجاع رسائل الجلسة (للـ Toast)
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

// ========== معالجة إرسال رسالة ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $receiver_id = $_POST['receiver_id'] ?? null;
    $content = trim($_POST['content'] ?? '');

    if (!empty($content) && !empty($receiver_id)) {
        
        $can_send = true;
        
        // إذا كان الراسل مشرف، نتأكد أن المستقبل في نفس الفرع، أو أنه مدير
        if ($current_user_role === 'supervisor') {
            $check_receiver = $pdo->prepare("SELECT role, location_id FROM users WHERE id = ?");
            $check_receiver->execute([$receiver_id]);
            $receiver_data = $check_receiver->fetch(PDO::FETCH_ASSOC);

            if ($receiver_data) {
                if ($receiver_data['role'] !== 'admin' && $receiver_data['location_id'] != $user_location_id) {
                    $can_send = false;
                }
            } else {
                $can_send = false;
            }
        }

        if ($can_send) {
            try {
                $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)");
                $stmt->execute([$current_user_id, $receiver_id, $content]);
                
                $_SESSION['success_msg'] = $t['success_message_sent'];
                // إعادة توجيه لمنع إعادة إرسال النموذج عند تحديث الصفحة (Post/Redirect/Get)
                header("Location: messages.php?user=" . intval($receiver_id));
                exit;
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = sprintf($t['error_send_failed'], $e->getMessage());
            }
        } else {
            $_SESSION['error_msg'] = $t['error_not_allowed'];
        }
    } else {
        $_SESSION['error_msg'] = $t['error_empty_message'];
    }
    header("Location: messages.php" . ($receiver_id ? "?user=" . intval($receiver_id) : ""));
    exit;
}

// ========== جلب قائمة جهات الاتصال مع عدد الرسائل غير المقروءة ==========
if ($current_user_role === 'admin') {
    $users_query = "
        SELECT u.id, u.name, u.role,
        (SELECT COUNT(*) FROM messages WHERE sender_id = u.id AND receiver_id = ? AND is_read = 0) as unread_count
        FROM users u WHERE u.id != ? ORDER BY role, name";
    $stmt = $pdo->prepare($users_query);
    $stmt->execute([$current_user_id, $current_user_id]);
} else {
    $users_query = "
        SELECT u.id, u.name, u.role,
        (SELECT COUNT(*) FROM messages WHERE sender_id = u.id AND receiver_id = ? AND is_read = 0) as unread_count
        FROM users u WHERE u.id != ? AND (u.location_id = ? OR u.role = 'admin') ORDER BY role, name";
    $stmt = $pdo->prepare($users_query);
    $stmt->execute([$current_user_id, $current_user_id, $user_location_id]);
}
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========== جلب المحادثة النشطة ==========
$active_user_id = isset($_GET['user']) ? $_GET['user'] : null;
$chat_messages = [];
$active_user_details = null;

if ($active_user_id) {
    // التحقق مرة أخرى من الصلاحية
    $can_view = true;
    if ($current_user_role === 'supervisor') {
        $check_view = $pdo->prepare("SELECT role, location_id FROM users WHERE id = ?");
        $check_view->execute([$active_user_id]);
        $view_data = $check_view->fetch(PDO::FETCH_ASSOC);

        if ($view_data && $view_data['role'] !== 'admin' && $view_data['location_id'] != $user_location_id) {
            $can_view = false;
        }
    }

    if ($can_view) {
        $stmt = $pdo->prepare("SELECT name, role FROM users WHERE id = ?");
        $stmt->execute([$active_user_id]);
        $active_user_details = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($active_user_details) {
            // تحديث حالة القراءة
            $update_read = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?");
            $update_read->execute([$active_user_id, $current_user_id]);

            // جلب رسائل المحادثة
            $chat_query = "
                SELECT m.*, u_sender.name as sender_name 
                FROM messages m
                JOIN users u_sender ON m.sender_id = u_sender.id
                WHERE (m.sender_id = ? AND m.receiver_id = ?) 
                   OR (m.sender_id = ? AND m.receiver_id = ?)
                ORDER BY m.created_at ASC
            ";
            $stmt = $pdo->prepare($chat_query);
            $stmt->execute([$current_user_id, $active_user_id, $active_user_id, $current_user_id]);
            $chat_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } else {
        $error_msg = $t['error_not_allowed'];
        $active_user_id = null;
    }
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
        .sidebar.rtl-active a.active { border-right: 4px solid #3498db; }
        .sidebar.ltr-active a.active { border-left: 4px solid #3498db; }
        .sidebar.rtl-active a i { margin-left: 10px; }
        .sidebar.ltr-active a i { margin-right: 10px; }
        .sidebar a i { width: 20px; text-align: center; }
        
        .main-content {
            padding: 20px;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-top {
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            border-radius: 12px;
            padding: 15px 25px;
            margin-bottom: 20px;
            flex-shrink: 0;
        }
        .chat-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            height: calc(100vh - 130px);
            overflow: hidden;
        }
        .contacts-sidebar {
            width: 320px;
            background: #fdfdfd;
            display: flex;
            flex-direction: column;
        }
        .rtl-contacts { border-left: 1px solid #e9ecef; }
        .ltr-contacts { border-right: 1px solid #e9ecef; }
        .contacts-header {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
            background: #f8f9fa;
        }
        .contact-list {
            overflow-y: auto;
            flex-grow: 1;
        }
        .contact-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f1f1;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: inherit;
        }
        .contact-item:hover, .contact-item.active {
            background-color: #e3f2fd;
        }
        .contact-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: #3498db;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .rtl-avatar { margin-left: 15px; }
        .ltr-avatar { margin-right: 15px; }
        
        .chat-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            background: #f4f6f9;
        }
        .chat-header {
            padding: 15px 25px;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
        }
        .chat-messages {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .message-row {
            display: flex;
            margin-bottom: 15px;
            width: 100%;
        }
        .message-row.sent { justify-content: flex-end; }
        .message-row.received { justify-content: flex-start; }
        .message-bubble {
            max-width: 70%;
            padding: 12px 18px;
            border-radius: 20px;
            position: relative;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        .message-row.sent .message-bubble {
            background-color: #3498db;
            color: #fff;
        }
        .rtl-bubble-sent { border-bottom-left-radius: 5px; }
        .ltr-bubble-sent { border-bottom-right-radius: 5px; }
        
        .message-row.received .message-bubble {
            background-color: #fff;
            color: #333;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
        }
        .rtl-bubble-received { border-bottom-right-radius: 5px; }
        .ltr-bubble-received { border-bottom-left-radius: 5px; }
        
        .message-time {
            font-size: 0.75rem;
            opacity: 0.7;
            margin-top: 5px;
            display: block;
        }
        .chat-input-area {
            padding: 15px 25px;
            background: #fff;
            border-top: 1px solid #e9ecef;
        }
        .chat-input-group {
            display: flex;
            align-items: center;
        }
        .chat-input-group textarea {
            flex-grow: 1;
            border-radius: 25px;
            padding: 12px 20px;
            resize: none;
            border: 1px solid #ddd;
            outline: none;
            background: #f8f9fa;
        }
        .chat-input-group textarea:focus {
            border-color: #3498db;
            background: #fff;
        }
        .btn-send {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #3498db;
            color: #fff;
            border: none;
            transition: 0.2s;
            flex-shrink: 0;
            margin: 0 10px;
        }
        .btn-send:hover { background-color: #2980b9; }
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
        <a href="employees.php" class="nav-link-loading"><i class="fas fa-users"></i> <?= $t['nav_employees'] ?></a>
        <a href="tasks.php" class="nav-link-loading"><i class="fas fa-tasks"></i> <?= $t['nav_tasks'] ?></a>
        <a href="attendance.php" class="nav-link-loading"><i class="fas fa-calendar-check"></i> <?= $t['nav_attendance'] ?></a>
        <a href="messages.php" class="active"><i class="fas fa-comments"></i> <?= $t['nav_messages'] ?></a>
        
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
        <a href="locations.php" class="nav-link-loading"><i class="fas fa-map-marker-alt"></i> <?= $t['nav_locations'] ?></a>
        <a href="settings.php" class="nav-link-loading"><i class="fas fa-cog"></i> <?= $t['nav_settings'] ?></a>
        <?php endif; ?>

        <a href="logout.php" class="text-danger mt-5 border-top pt-3"><i class="fas fa-sign-out-alt"></i> <?= $t['nav_logout'] ?></a>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="main-content" style="<?= ($lang_code == 'ar') ? 'margin-right: 250px;' : 'margin-left: 250px;' ?>">
        
        <div class="navbar-top d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h4 class="m-0 fw-bold"><i class="fas fa-comments text-primary me-2"></i> <?= $t['page_heading'] ?></h4>
            <div class="d-flex align-items-center gap-3">
                <a href="?lang=<?= ($lang_code == 'ar') ? 'en' : 'ar' ?><?= isset($active_user_id) ? '&user='.$active_user_id : '' ?>" class="lang-btn">
                    <i class="fas fa-language me-1"></i> <?= $t['lang_switch'] ?>
                </a>
                <div class="user-profile d-flex align-items-center">
                    <span class="me-3 fw-semibold text-secondary"><?= $t['welcome'] ?> <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name']) ?>&background=3498db&color=fff&fontFamily=Cairo" class="rounded-circle shadow-sm" width="40" alt="User">
                </div>
            </div>
        </div>

        <div class="chat-container">
            
            <div class="contacts-sidebar <?= ($lang_code == 'ar') ? 'rtl-contacts' : 'ltr-contacts' ?>">
                <div class="contacts-header">
                    <h6 class="m-0 fw-bold text-secondary"><i class="fas fa-address-book me-2 text-primary"></i> <?= $t['contacts_heading'] ?></h6>
                </div>
                <div class="contact-list">
                    <?php if(empty($contacts)): ?>
                        <div class="p-4 text-center text-muted small"><?= $t['no_users'] ?></div>
                    <?php else: ?>
                        <?php foreach($contacts as $contact): 
                            $is_active = ($active_user_id == $contact['id']) ? 'active' : '';
                            if ($contact['role'] == 'employee') {
                                $role_icon = 'fa-hard-hat';
                                $role_name = $t['role_employee'];
                            } elseif ($contact['role'] == 'supervisor') {
                                $role_icon = 'fa-user-tie';
                                $role_name = $t['role_supervisor'];
                            } else {
                                $role_icon = 'fa-user-shield';
                                $role_name = $t['role_admin'];
                            }
                        ?>
                            <a href="messages.php?user=<?= $contact['id'] ?>" class="contact-item <?= $is_active ?> nav-link-loading">
                                <div class="contact-avatar <?= ($lang_code == 'ar') ? 'rtl-avatar' : 'ltr-avatar' ?>">
                                    <?= mb_substr($contact['name'], 0, 1, 'UTF-8') ?>
                                </div>
                                <div class="w-100 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="m-0 fw-bold text-dark"><?= htmlspecialchars($contact['name']) ?></h6>
                                        <small class="text-muted"><i class="fas <?= $role_icon ?> me-1"></i> <?= $role_name ?></small>
                                    </div>
                                    <!-- إشعار الرسائل غير المقروءة -->
                                    <?php if($contact['unread_count'] > 0): ?>
                                        <span class="badge bg-danger rounded-pill"><?= $contact['unread_count'] ?></span>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="chat-area">
                <?php if($active_user_id && $active_user_details): ?>
                    
                    <div class="chat-header">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($active_user_details['name']) ?>&background=random&color=fff&fontFamily=Cairo" class="rounded-circle shadow-sm <?= ($lang_code == 'ar') ? 'ms-3' : 'me-3' ?>" width="45" alt="User">
                        <div>
                            <h5 class="m-0 fw-bold text-dark"><?= htmlspecialchars($active_user_details['name']) ?></h5>
                            <span class="badge bg-secondary mt-1 fw-normal">
                                <?= $active_user_details['role'] == 'employee' ? $t['role_field_worker'] : $t['management_supervision'] ?>
                            </span>
                        </div>
                    </div>

                    <div class="chat-messages" id="chatMessages">
                        <?php if(empty($chat_messages)): ?>
                            <div class="text-center text-muted my-auto">
                                <i class="fas fa-comments fa-3x mb-3 text-secondary opacity-50"></i>
                                <p><?= $t['no_messages'] ?></p>
                            </div>
                        <?php else: ?>
                            <?php foreach($chat_messages as $msg): 
                                $is_sent = ($msg['sender_id'] == $current_user_id);
                            ?>
                                <div class="message-row <?= $is_sent ? 'sent' : 'received' ?>">
                                    <div class="message-bubble shadow-sm <?= $is_sent ? (($lang_code == 'ar') ? 'rtl-bubble-sent' : 'ltr-bubble-sent') : (($lang_code == 'ar') ? 'rtl-bubble-received' : 'ltr-bubble-received') ?>">
                                        <?= nl2br(htmlspecialchars($msg['content'])) ?>
                                        <span class="message-time" dir="ltr">
                                            <?= date('h:i A', strtotime($msg['created_at'])) ?>
                                            <?php if($is_sent): ?>
                                                <i class="fas fa-check-double ms-1 <?= $msg['is_read'] ? 'text-warning' : 'text-light opacity-75' ?>"></i>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="chat-input-area">
                        <form action="messages.php?user=<?= $active_user_id ?>" method="POST" class="chat-input-group" id="messageForm">
                            <input type="hidden" name="send_message" value="1">
                            <input type="hidden" name="receiver_id" value="<?= $active_user_id ?>">
                            <textarea name="content" id="messageContent" rows="1" placeholder="<?= $t['placeholder_message'] ?>" required oninput="this.style.height = '';this.style.height = this.scrollHeight + 'px'"></textarea>
                            <button type="submit" class="btn-send shadow-sm" id="sendBtn" title="<?= $t['send_btn_title'] ?>">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>

                <?php else: ?>
                    <div class="text-center text-muted my-auto p-5">
                        <i class="fas fa-comment-dots fa-5x mb-4 opacity-25"></i>
                        <h4 class="fw-bold text-dark"><?= $t['welcome_title'] ?></h4>
                        <p class="text-muted"><?= $t['welcome_text'] ?></p>
                    </div>
                <?php endif; ?>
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
        document.addEventListener("DOMContentLoaded", function() {
            var chatBox = document.getElementById("chatMessages");
            if (chatBox) {
                // التمرير التلقائي لأسفل المحادثة
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        });

        // تأثير حالات التحميل (Loading States) وإظهار الـ Toast عند إرسال الرسالة
        const messageForm = document.getElementById('messageForm');
        if(messageForm) {
            messageForm.addEventListener('submit', function(e) {
                const content = document.getElementById('messageContent').value.trim();
                if(content !== '') {
                    const sendBtn = document.getElementById('sendBtn');
                    sendBtn.disabled = true;
                    sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري إرسال الرسالة...');
                }
            });
        }

        // دوال عرض الـ Toast
        function showToast(message, duration = 3000) {
            const toastEl = document.getElementById('actionToast');
            document.getElementById('toastMessage').innerHTML = message;
            const toast = new bootstrap.Toast(toastEl, { delay: duration });
            toast.show();
        }

        // تأثير تحميل الروابط الجانبية وجهات الاتصال
        document.querySelectorAll('.nav-link-loading').forEach(link => {
            link.addEventListener('click', function(e) {
                showToast('<i class="fas fa-spinner fa-spin me-2"></i> جاري التحميل...');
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