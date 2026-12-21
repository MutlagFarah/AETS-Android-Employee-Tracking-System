<?php
session_start();
require_once 'config.php';

// ========== إعداد اللغة ==========
$available_langs = ['ar', 'en'];
if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    $redirect_to = strtok($_SERVER["REQUEST_URI"], '?');
    header("Location: " . ($redirect_to ? $redirect_to : 'login.php'));
    exit;
}
$lang_code = $_SESSION['lang'] ?? 'ar';

$lang = [
    'ar' => [
        'title' => 'تسجيل الدخول | ' . SYSTEM_NAME_AR,
        'system_name' => SYSTEM_NAME_AR,
        'login_title' => 'تسجيل الدخول للوحة التحكم',
        'email_label' => 'البريد الإلكتروني',
        'email_placeholder' => 'name@example.com',
        'password_label' => 'كلمة المرور',
        'password_placeholder' => 'أدخل كلمة المرور',
        'login_btn' => 'تسجيل الدخول',
        'error_fill_fields' => 'يرجى إدخال البريد الإلكتروني وكلمة المرور.',
        'error_not_authorized' => 'عذراً، هذه اللوحة مخصصة للإدارة والمدراء والمشرفين فقط.',
        'error_wrong_credentials' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        'error_db_connection' => 'فشل الاتصال بقاعدة البيانات. يرجى المحاولة لاحقاً.',
        'lang_switch' => 'English',
        'direction' => 'rtl',
    ],
    'en' => [
        'title' => 'Login | ' . SYSTEM_NAME_EN,
        'system_name' => SYSTEM_NAME_EN,
        'login_title' => 'Sign in to Dashboard',
        'email_label' => 'Email Address',
        'email_placeholder' => 'name@example.com',
        'password_label' => 'Password',
        'password_placeholder' => 'Enter password',
        'login_btn' => 'Sign In',
        'error_fill_fields' => 'Please enter your email and password.',
        'error_not_authorized' => 'Sorry, this dashboard is for admins, managers, and supervisors only.',
        'error_wrong_credentials' => 'Invalid email or password.',
        'error_db_connection' => 'Database connection failed. Please try again later.',
        'lang_switch' => 'عربي',
        'direction' => 'ltr',
    ],
];

$t = $lang[$lang_code];

if (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
    $current_role = strtolower(trim($_SESSION['user_role']));
    $admin_roles = ['admin', 'manager', 'supervisor', 'ادمن', 'مدير', 'مشرف', 'سوبر فايزر'];
    if (in_array($current_role, $admin_roles)) {
        header("Location: index.php");
        exit;
    }
}

$error = '';

// ========== معالجة تسجيل الدخول ==========
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = $t['error_fill_fields'];
    } else {
        try {
            // البحث عن المستخدم بالبريد الإلكتروني
            $stmt = $pdo->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // التحقق من صحة كلمة المرور
            if ($user && password_verify($password, $user['password_hash'])) {
                
                $allowed_roles = ['admin', 'manager', 'supervisor', 'ادمن', 'مدير', 'مشرف', 'سوبر فايزر'];
                $user_role = strtolower(trim($user['role']));
                
                // السماح فقط للإدمن والمدير والمشرف بالدخول
                if (in_array($user_role, $allowed_roles)) {
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    header("Location: index.php");
                    exit;
                } else {
                    // المستخدم موظف عادي (ليس له صلاحية دخول لوحة التحكم الرئيسية)
                    $error = $t['error_not_authorized'];
                }
            } else {
                $error = $t['error_wrong_credentials'];
            }
        } catch (PDOException $e) {
            $error = $t['error_db_connection'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang_code ?>" dir="<?= $t['direction'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['title'] ?></title>
    <?php if ($lang_code === 'ar'): ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef3f8 0%, #425262 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cairo', sans-serif;
            margin: 0;
        }
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 15px;
            animation: fadeInUp 0.5s ease;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .lang-selector {
            text-align: <?= ($lang_code === 'ar') ? 'left' : 'right' ?>;
            margin-bottom: 15px;
        }
        .lang-btn {
            background: none;
            border: 1px solid #3498db;
            color: #fff;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .lang-btn:hover {
            background: #3498db;
            color: #fff;
        }
        .login-card {
            background-color: #fff;
            padding: 2.5rem 2rem;
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(44, 62, 80, 0.12);
        }
        .login-card h3 {
            font-weight: 700;
            color: #191a1b;
        }
        .login-card .input-group-text {
            background-color: #f8f9fa;
        }
        .login-card .form-control {
            padding-top: 10px;
            padding-bottom: 10px;
        }
        .login-card .form-control:focus {
            box-shadow: none;
            border-color: #3498db;
        }
        .btn-login {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(52, 152, 219, 0.35);
        }
        .system-icon {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- زر تغيير اللغة -->
        <div class="lang-selector">
            <a href="?lang=<?= ($lang_code === 'ar') ? 'en' : 'ar' ?>" class="lang-btn">
                <i class="fas fa-language me-1"></i> <?= $t['lang_switch'] ?>
            </a>
        </div>

        <div class="login-card text-center">
            <div class="system-icon">
                <i class="fas fa-users-cog"></i>
            </div>
            <h3 class="mb-1"><?= $t['system_name'] ?></h3>
            <p class="text-muted mb-4"><?= $t['login_title'] ?></p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-start" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3 text-start">
                    <label for="email" class="form-label fw-bold"><?= $t['email_label'] ?></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" class="form-control" id="email" name="email"
                               placeholder="<?= $t['email_placeholder'] ?>" required autofocus>
                    </div>
                </div>

                <div class="mb-4 text-start">
                    <label for="password" class="form-label fw-bold"><?= $t['password_label'] ?></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="<?= $t['password_placeholder'] ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100">
                    <i class="fas fa-sign-in-alt me-2"></i> <?= $t['login_btn'] ?>
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>