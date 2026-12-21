<?php
session_start();
require_once 'config.php';

// ========== إعداد اللغة ==========
$available_langs = ['ar', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: locations.php");
    exit;
}

$lang_code = 'ar';
if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $available_langs)) {
    $lang_code = $_SESSION['lang'];
}

// قاموس الترجمة
$lang = [
    'ar' => [
        'title' => 'المواقع والفروع | ' . SYSTEM_NAME_AR,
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
        'page_heading' => 'إدارة مواقع ومشاريع البناء',
        'add_location_btn' => 'إضافة موقع جديد عبر الخريطة',
        'loc_name' => 'اسم الموقع / المشروع',
        'loc_address' => 'العنوان / الوصف',
        'loc_radius' => 'نطاق الأمان (متر)',
        'actions' => 'الإجراءات',
        'save_btn' => 'حفظ الموقع',
        'success_added' => 'تم إضافة الموقع وإحداثياته بنجاح.',
        'success_deleted' => 'تم حذف الموقع بنجاح.',
        'error_fill' => 'يرجى ملء جميع الحقول المطلوبة وتحديد الموقع على الخريطة.',
        'lang_switch' => 'English',
        'direction' => 'rtl',
    ],
    'en' => [
        'title' => 'Locations & Sites | ' . SYSTEM_NAME_EN,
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
        'page_heading' => 'Construction Sites Management',
        'add_location_btn' => 'Add New Site via Map',
        'loc_name' => 'Site / Project Name',
        'loc_address' => 'Address / Description',
        'loc_radius' => 'Safety Radius (meters)',
        'actions' => 'Actions',
        'save_btn' => 'Save Site',
        'success_added' => 'Site and coordinates added successfully.',
        'success_deleted' => 'Site deleted successfully.',
        'error_fill' => 'Please fill in all required fields and pick a location on the map.',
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

$success_msg = '';
$error_msg = '';

// معالجة النموذج (إضافة موقع أو حذف)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_location'])) {
        $name = trim($_POST['name']);
        $address = trim($_POST['address']);
        $latitude = !empty($_POST['latitude']) ? floatval($_POST['latitude']) : null;
        $longitude = !empty($_POST['longitude']) ? floatval($_POST['longitude']) : null;
        $radius = intval($_POST['radius']);

        if (empty($name) || empty($address) || !$latitude || !$longitude) {
            $_SESSION['error_msg'] = $t['error_fill'];
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO locations (name, address, latitude, longitude, radius) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $address, $latitude, $longitude, $radius]);
                $_SESSION['success_msg'] = $t['success_added'];
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = 'Error: ' . $e->getMessage();
            }
        }
        header("Location: locations.php");
        exit;
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM locations WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_msg'] = $t['success_deleted'];
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = 'Error deleting record.';
    }
    header("Location: locations.php");
    exit;
}

// استرجاع رسائل الجلسة
if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $error_msg = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}

// جلب المواقع من قاعدة البيانات
$stmt = $pdo->query("SELECT * FROM locations ORDER BY id DESC");
$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    
    <!-- استدعاء ملفات CSS الخاصة بمكتبة الخرائط والبحث -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    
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
        .sidebar a i { width: 20px; text-align: center; <?= ($lang_code == 'ar') ? 'margin-left: 10px;' : 'margin-right: 10px;' ?> }
        .main-content { padding: 20px; }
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
        /* تصميم خريطة اختيار الموقع */
        #map-picker {
            width: 100%;
            height: 300px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            margin-bottom: 15px;
            z-index: 1;
        }
        .lang-btn {
            background: none;
            border: 1px solid #3498db;
            color: #3498db;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            transition: 0.3s;
            text-decoration: none;
        }
        .lang-btn:hover { background: #3498db; color: #fff; }
        .toast-container {
            position: fixed;
            bottom: 20px;
            <?= ($lang_code == 'ar') ? 'left: 20px;' : 'right: 20px;' ?>
            z-index: 1080;
        }
    </style>
</head>
<body>

    <div class="sidebar <?= ($lang_code == 'ar') ? 'rtl-active' : 'ltr-active' ?>" style="<?= ($lang_code == 'ar') ? 'right: 0;' : 'left: 0;' ?>">
        <h4 class="text-center mb-4 border-bottom pb-3 fw-bold"><?= $t['sidebar_brand'] ?></h4>
        <a href="index.php"><i class="fas fa-home"></i> <?= $t['nav_home'] ?></a>
        <a href="employees.php"><i class="fas fa-users"></i> <?= $t['nav_employees'] ?></a>
        <a href="tasks.php"><i class="fas fa-tasks"></i> <?= $t['nav_tasks'] ?></a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> <?= $t['nav_attendance'] ?></a>
        <a href="messages.php"><i class="fas fa-comments"></i> <?= $t['nav_messages'] ?></a>
        <a href="locations.php" class="active"><i class="fas fa-map-marker-alt"></i> <?= $t['nav_locations'] ?></a>
        <a href="settings.php"><i class="fas fa-cog"></i> <?= $t['nav_settings'] ?></a>
        <a href="logout.php" class="text-danger mt-5 border-top pt-3"><i class="fas fa-sign-out-alt"></i> <?= $t['nav_logout'] ?></a>
    </div>

    <div class="main-content" style="<?= ($lang_code == 'ar') ? 'margin-right: 250px;' : 'margin-left: 250px;' ?>">
        
        <div class="navbar-top d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h4 class="m-0 fw-bold"><i class="fas fa-map-marker-alt text-primary me-2"></i> <?= $t['page_heading'] ?></h4>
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
            <!-- نموذج إضافة موقع مع خريطة Leaflet المحسنة -->
            <div class="col-md-5">
                <div class="card-custom">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-plus-circle text-success me-2"></i> <?= $t['add_location_btn'] ?></h5>
                    <form action="locations.php" method="POST">
                        <input type="hidden" name="add_location" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><?= $t['loc_name'] ?></label>
                            <input type="text" class="form-control" name="name" required placeholder="مثال: مشروع برج العاصمة">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><?= $t['loc_address'] ?></label>
                            <textarea class="form-control" name="address" rows="2" required placeholder="وصف موقع العمل أو العنوان"></textarea>
                        </div>

                        <!-- عنصر الخريطة التفاعلية -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">حدد الموقع (ابحث، انقر، أو اسحب الدبوس):</label>
                            <div id="map-picker"></div>
                            <input type="hidden" id="latitude" name="latitude">
                            <input type="hidden" id="longitude" name="longitude">
                            <small class="text-muted" id="coord-status">لم يتم تحديد موقع بعد.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"><?= $t['loc_radius'] ?></label>
                            <input type="number" class="form-control" name="radius" value="100" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                            <i class="fas fa-save me-1"></i> <?= $t['save_btn'] ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- جدول عرض المواقع -->
            <div class="col-md-7">
                <div class="card-custom">
                    <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-list text-primary me-2"></i> قائمة مشاريع ومواقع البناء</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th><?= $t['loc_name'] ?></th>
                                    <th>الإحداثيات</th>
                                    <th><?= $t['loc_radius'] ?></th>
                                    <th><?= $t['actions'] ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($locations) > 0): ?>
                                    <?php foreach($locations as $index => $loc): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($loc['name']) ?></td>
                                        <td>
                                            <?php if($loc['latitude'] && $loc['longitude']): ?>
                                                <a href="https://maps.google.com/?q=<?= $loc['latitude'] ?>,<?= $loc['longitude'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                    <i class="fas fa-map-marker-alt text-danger"></i> عرض
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">غير متوفر</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-info text-dark"><?= $loc['radius'] ?? 100 ?> م</span></td>
                                        <td>
                                            <a href="locations.php?delete=<?= $loc['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الموقع؟');">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">لا توجد مواقع مسجلة حتى الآن.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Toast Notification -->
    <div class="toast-container">
        <div id="actionToast" class="toast align-items-center text-bg-dark border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">تنبيه</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- استدعاء مكتبات الـ JS (Leaflet و Geocoder و Bootstrap) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // تهيئة الخريطة بإحداثيات افتراضية
        const map = L.map('map-picker').setView([30.0444, 31.2357], 13);

        // إضافة طبقة العرض من OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker;

        // دالة مركزية لتحديث الإحداثيات والدبوس بشكل سلس
        function updateCoordinates(lat, lng) {
            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                
                // تحديث الإحداثيات عند سحب الدبوس وإفلاته في المكان الدقيق
                marker.on('dragend', function(e) {
                    const pos = marker.getLatLng();
                    setLatLngFields(pos.lat, pos.lng);
                });
            }
            map.setView([lat, lng], 16);
            setLatLngFields(lat, lng);
        }

        function setLatLngFields(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            document.getElementById('coord-status').innerHTML = `<span class="text-success fw-semibold"><i class="fas fa-check-circle"></i> تم التحديد: (${lat.toFixed(4)}, ${lng.toFixed(4)}) - يمكنك سحب الدبوس لتعديل بدقة</span>`;
        }

        // 1. النقر على الخريطة لتثبيت الدبوس
        map.on('click', function(e) {
            updateCoordinates(e.latlng.lat, e.latlng.lng);
        });

        // 2. إضافة شريط بحث عن المدن والأماكن فوق الخريطة
        const geocoder = L.Control.geocoder({
            defaultMarkGeocode: false,
            placeholder: "ابحث عن مكان، شارع، أو مدينة...",
            errorMessage: "لم يتم العثور على المكان المطلوبة."
        }).on('markgeocode', function(e) {
            const center = e.geocode.center;
            updateCoordinates(center.lat, center.lng);
        }).addTo(map);

        // 3. إضافة زر لتحديد موقعك الحالي بضغطة زر
        const LocateControl = L.Control.extend({
            options: { position: 'topleft' },
            onAdd: function (map) {
                const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-custom');
                container.style.backgroundColor = 'white';
                container.style.width = '32px';
                container.style.height = '32px';
                container.style.cursor = 'pointer';
                container.innerHTML = '<div title="موقعي الحالي" style="text-align:center; line-height:32px;"><i class="fas fa-crosshairs text-primary"></i></div>';
                
                container.onclick = function(){
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition((position) => {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            updateCoordinates(lat, lng);
                        }, () => {
                            showToast('<i class="fas fa-exclamation-triangle me-2 text-danger"></i> تعذر الوصول لموقعك الحالي.', 3000);
                        });
                    } else {
                        showToast('<i class="fas fa-exclamation-triangle me-2 text-danger"></i> المتصفح لا يدعم تحديد الموقع.', 3000);
                    }
                }
                return container;
            }
        });
        map.addControl(new LocateControl());

        function showToast(message, duration = 3000) {
            const toastEl = document.getElementById('actionToast');
            document.getElementById('toastMessage').innerHTML = message;
            const toast = new bootstrap.Toast(toastEl, { delay: duration });
            toast.show();
        }

        <?php if(!empty($success_msg)): ?>
        window.addEventListener('DOMContentLoaded', () => showToast('<i class="fas fa-check-circle me-2 text-success"></i> <?= $success_msg ?>', 4000));
        <?php endif; ?>
        <?php if(!empty($error_msg)): ?>
        window.addEventListener('DOMContentLoaded', () => showToast('<i class="fas fa-exclamation-triangle me-2 text-danger"></i> <?= addslashes($error_msg) ?>', 4000));
        <?php endif; ?>
    </script>
</body>
</html>