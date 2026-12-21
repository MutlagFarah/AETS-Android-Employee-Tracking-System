<?php
session_start();
require_once 'config.php';
require_once 'config_lang.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'supervisor'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

$stmt_loc = $pdo->prepare("SELECT location_id FROM users WHERE id = ?");
$stmt_loc->execute([$user_id]);
$user_location_id = $stmt_loc->fetchColumn();

if ($user_role === 'admin') {
    $emp_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'employee'")->fetchColumn();
    $today_attendance = $pdo->query("SELECT COUNT(*) FROM attendance WHERE date = CURDATE() AND status IN ('present', 'late')")->fetchColumn();
    $tasks_query = $pdo->query("SELECT status, COUNT(*) as count FROM tasks GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
    $locations_count = $pdo->query("SELECT COUNT(*) FROM locations")->fetchColumn();
    
    $stmt_recent = $pdo->query("
        SELECT t.id, t.title, t.status, t.created_at, u.name as worker_name 
        FROM tasks t 
        JOIN users u ON t.assigned_to = u.id 
        ORDER BY t.created_at DESC LIMIT 5
    ");
    $recent_tasks = $stmt_recent->fetchAll(PDO::FETCH_ASSOC);

} else {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'employee' AND location_id = ?");
    $stmt->execute([$user_location_id]);
    $emp_count = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("
        SELECT COUNT(a.id) 
        FROM attendance a 
        JOIN users u ON a.user_id = u.id 
        WHERE a.date = CURDATE() AND a.status IN ('present', 'late') AND u.location_id = ?
    ");
    $stmt->execute([$user_location_id]);
    $today_attendance = $stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT t.status, COUNT(t.id) as count 
        FROM tasks t 
        JOIN users u ON t.assigned_to = u.id 
        WHERE u.location_id = ? 
        GROUP BY t.status
    ");
    $stmt->execute([$user_location_id]);
    $tasks_query = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    $stmt_recent = $pdo->prepare("
        SELECT t.id, t.title, t.status, t.created_at, u.name as worker_name 
        FROM tasks t 
        JOIN users u ON t.assigned_to = u.id 
        WHERE u.location_id = ?
        ORDER BY t.created_at DESC LIMIT 5
    ");
    $stmt_recent->execute([$user_location_id]);
    $recent_tasks = $stmt_recent->fetchAll(PDO::FETCH_ASSOC);
    
    // For supervisors, fetch locations count or set it appropriately
    $locations_count = 1; 
}

$completed_tasks = $tasks_query['completed'] ?? 0;
$issue_tasks = $tasks_query['issue'] ?? 0;
$in_progress_tasks = $tasks_query['in_progress'] ?? 0;
$pending_tasks = $tasks_query['pending'] ?? 0;

$status_labels = [
    'pending' => ['text' => $t['status_pending'], 'class' => 'badge-pending'],
    'in_progress' => ['text' => $t['status_in_progress'], 'class' => 'badge-in_progress'],
    'completed' => ['text' => $t['status_completed'], 'class' => 'badge-completed'],
    'issue' => ['text' => $t['status_issue'], 'class' => 'badge-issue'],
];

if ($user_role === 'admin') {
    $stmt_map = $pdo->query("
        SELECT a.lat, a.lng, a.check_in_time, a.status,
               u.name AS employee_name,
               l.name AS site_name
        FROM attendance a
        JOIN users u ON a.user_id = u.id
        LEFT JOIN locations l ON u.location_id = l.id
        WHERE a.date = CURDATE() 
          AND a.lat IS NOT NULL 
          AND a.lng IS NOT NULL 
          AND (a.check_out_time IS NULL OR a.check_out_time = '00:00:00')
    ");
    $map_records = $stmt_map->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt_map = $pdo->prepare("
        SELECT a.lat, a.lng, a.check_in_time, a.status,
               u.name AS employee_name,
               l.name AS site_name
        FROM attendance a
        JOIN users u ON a.user_id = u.id
        LEFT JOIN locations l ON u.location_id = l.id
        WHERE a.date = CURDATE() 
          AND a.lat IS NOT NULL 
          AND a.lng IS NOT NULL 
          AND (a.check_out_time IS NULL OR a.check_out_time = '00:00:00')
          AND u.location_id = ?
    ");
    $stmt_map->execute([$user_location_id]);
    $map_records = $stmt_map->fetchAll(PDO::FETCH_ASSOC);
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
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Cairo', sans-serif;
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
        .sidebar.rtl-active a.active { border-right: 4px solid #34d8db; }
        .sidebar.ltr-active a.active { border-left: 4px solid #3498db; }
        .sidebar.rtl-active a i { margin-left: 10px; }
        .sidebar.ltr-active a i { margin-right: 10px; }
        .sidebar a i { width: 20px; text-align: center; }
        
        .main-content {
            padding: 20px;
        }
        .stat-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(201, 13, 13, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #fff;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 15px rgba(154, 11, 11, 0.08);
        }
        .icon-box {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .navbar-top {
            background-color: #ffffff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            border-radius: 12px;
            padding: 15px 25px;
            margin-bottom: 25px;
        }
        .badge-pending { background-color: #f1c40f; color: #fff; }
        .badge-in_progress { background-color: #3498db; color: #fff; }
        .badge-completed { background-color: #2ecc71; color: #fff; }
        .badge-issue { background-color: #e74c3c; color: #fff; }
        
        .lang-btn {
            background: none;
            border: 1px solid #3498db;
            color: #3498db;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            transition: 0.3s;
            cursor: pointer;
        }
        .lang-btn:hover {
            background: #3498db;
            color: #fff;
        }
        #liveAttendanceMap { height: 350px; border-radius: 10px; z-index: 1; }
        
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
        <a href="index.php" class="active"><i class="fas fa-home"></i> <?= $t['nav_home'] ?></a>
        <a href="employees.php" class="nav-link-loading"><i class="fas fa-users"></i> <?= $t['nav_employees'] ?></a>
        <a href="tasks.php" class="nav-link-loading"><i class="fas fa-tasks"></i> <?= $t['nav_tasks'] ?></a>
        <a href="attendance.php" class="nav-link-loading"><i class="fas fa-calendar-check"></i> <?= $t['nav_attendance'] ?></a>
        <a href="messages.php" class="nav-link-loading"><i class="fas fa-comments"></i> <?= $t['nav_messages'] ?></a>
        
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
        <a href="locations.php" class="nav-link-loading"><i class="fas fa-map-marker-alt"></i> <?= $t['nav_locations'] ?></a>
        <a href="settings.php" class="nav-link-loading"><i class="fas fa-cog"></i> <?= $t['nav_settings'] ?></a>
        <?php endif; ?>
        
        <a href="logout.php" class="text-danger mt-5 border-top pt-3"><i class="fas fa-sign-out-alt"></i> <?= $t['nav_logout'] ?></a>
    </div>

    <div class="main-content" style="<?= ($lang_code == 'ar') ? 'margin-right: 250px;' : 'margin-left: 250px;' ?>">
        
        <div class="navbar-top d-flex justify-content-between align-items-center">
            <h4 class="m-0 fw-bold text-dark"><?= $t['overview'] ?></h4>
            <div class="d-flex align-items-center gap-3">
                <a href="?lang=<?= ($lang_code == 'ar') ? 'en' : 'ar' ?>" class="lang-btn text-decoration-none">
                    <i class="fas fa-language me-1"></i> <?= $t['lang_switch'] ?>
                </a>
                <div class="user-profile d-flex align-items-center">
                    <span class="me-3 fw-semibold text-secondary">
                        <?= $t['welcome'] ?> <?= htmlspecialchars($_SESSION['user_name']) ?>
                        <span class="badge bg-light text-dark border ms-1"><?= $_SESSION['user_role'] == 'admin' ? $t['role_admin'] : $t['role_supervisor'] ?></span>
                    </span>
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name']) ?>&background=3498db&color=fff&fontFamily=Cairo" class="rounded-circle shadow-sm" width="40" alt="User">
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg col-md-6">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1"><?= $t['total_workers'] ?></h6>
                            <h3 class="m-0 fw-bold text-dark"><?= $emp_count ?></h3>
                        </div>
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-hard-hat"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg col-md-6">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1"><?= $t['today_attendance'] ?></h6>
                            <h3 class="m-0 fw-bold text-success"><?= $today_attendance ?></h3>
                        </div>
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1"><?= $t['pending_tasks'] ?></h6>
                            <h3 class="m-0 fw-bold text-warning"><?= $pending_tasks ?></h3>
                        </div>
                        <div class="icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1"><?= $t['in_progress_tasks'] ?></h6>
                            <h3 class="m-0 fw-bold text-primary"><?= $in_progress_tasks ?></h3>
                        </div>
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1"><?= $t['completed_tasks'] ?></h6>
                            <h3 class="m-0 fw-bold text-info"><?= $completed_tasks ?></h3>
                        </div>
                        <div class="icon-box bg-info bg-opacity-10 text-info">
                            <i class="fas fa-check-double"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Locations</h6>
                            <h3 class="m-0 fw-bold text-info"><?= $locations_count ?></h3>
                        </div>
                        <div class="icon-box bg-info bg-opacity-10 text-info">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card stat-card p-4 h-100">
                    <h5 class="mb-4 fw-bold text-dark"><?= $t['tasks_status_chart'] ?></h5>
                    <div style="height: 280px; display: flex; justify-content: center;">
                        <canvas id="tasksChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-7 mb-4">
                <div class="card stat-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="m-0 fw-bold text-dark"><?= $t['recent_tasks'] ?></h5>
                        <a href="tasks.php" class="btn btn-sm btn-outline-primary px-3 rounded-pill nav-link-loading"><?= $t['view_all'] ?></a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th><?= $t['th_id'] ?></th>
                                    <th><?= $t['th_task'] ?></th>
                                    <th><?= $t['th_employee'] ?></th>
                                    <th><?= $t['th_date'] ?></th>
                                    <th><?= $t['th_status'] ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($recent_tasks)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4"><?= $t['no_tasks'] ?></td></tr>
                                <?php else: ?>
                                    <?php foreach($recent_tasks as $task): ?>
                                        <tr>
                                            <td class="fw-bold text-secondary">#<?= $task['id'] ?></td>
                                            <td class="text-start fw-semibold"><?= htmlspecialchars($task['title']) ?></td>
                                            <td><span class="text-muted"><i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($task['worker_name']) ?></span></td>
                                            <td><span dir="ltr" class="text-muted small"><?= date('Y-m-d', strtotime($task['created_at'])) ?></span></td>
                                            <td>
                                                <span class="badge <?= $status_labels[$task['status']]['class'] ?> rounded-pill px-3 py-1">
                                                    <?= $status_labels[$task['status']]['text'] ?>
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
        </div>

        <div class="row">
            <div class="col-12 mb-4">
                <div class="card stat-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="m-0 fw-bold text-dark">
                            <i class="fas fa-map-marked-alt text-primary me-2"></i>
                            <?= $t['live_map_title'] ?>
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm btn-light border" id="refreshMapBtn" title="<?= $t['refresh_map'] ?>">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                                <i class="fas fa-circle me-1" style="font-size:7px;"></i> Live
                            </span>
                        </div>
                    </div>
                    <?php if (empty($map_records)): ?>
                        <p class="text-muted text-center mb-0 py-5"><?= $t['live_map_empty'] ?></p>
                    <?php else: ?>
                        <div id="liveAttendanceMap"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-container">
        <div id="actionToast" class="toast align-items-center text-bg-dark border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const chartLabels = <?= json_encode($t['chart_labels']) ?>;
        const ctx = document.getElementById('tasksChart').getContext('2d');
        const tasksChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: chartLabels,
                datasets: [{
                    data: [<?= $pending_tasks ?>, <?= $in_progress_tasks ?>, <?= $completed_tasks ?>, <?= $issue_tasks ?>],
                    backgroundColor: ['#f1c40f', '#3498db', '#2ecc71', '#e74c3c'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { family: "'Cairo', sans-serif", size: 13 },
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                }
            }
        });

        document.querySelectorAll('.nav-link-loading').forEach(link => {
            link.addEventListener('click', function(e) {
                const toastEl = document.getElementById('actionToast');
                document.getElementById('toastMessage').innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> جاري الانتقال...';
                const toast = new bootstrap.Toast(toastEl, { delay: 2000 });
                toast.show();
            });
        });

        const refreshBtn = document.getElementById('refreshMapBtn');
        if(refreshBtn) {
            refreshBtn.addEventListener('click', function() {
                location.reload();
            });
        }
    </script>

    <?php if (!empty($map_records)): ?>
    <script>
        const attendancePoints = <?= json_encode(array_map(function($r) use ($t) {
            $statusKey = 'status_' . $r['status'];
            return [
                'lat'      => (float) $r['lat'],
                'lng'      => (float) $r['lng'],
                'name'     => $r['employee_name'],
                'site'     => $r['site_name'] ?? '-',
                'time'     => date('h:i A', strtotime($r['check_in_time'])),
                'status'   => $t[$statusKey] ?? $r['status'],
                'statusRaw'=> $r['status'],
            ];
        }, $map_records), JSON_UNESCAPED_UNICODE) ?>;

        const statusColors = { present: '#2ecc71', late: '#f39c12', absent: '#e74c3c' };

        const liveMap = L.map('liveAttendanceMap');
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(liveMap);

        const markerBounds = [];
        attendancePoints.forEach(function(p) {
            const color = statusColors[p.statusRaw] || '#3498db';
            const marker = L.circleMarker([p.lat, p.lng], {
                radius: 10,
                color: '#ffffff',
                weight: 2,
                fillColor: color,
                fillOpacity: 0.95
            }).addTo(liveMap);

            marker.bindPopup(
                '<div style="font-family: \'Cairo\', sans-serif;">' +
                '<strong>' + p.name + '</strong><br>' +
                '<?= $t["live_map_site"] ?>: ' + p.site + '<br>' +
                '<?= $t["live_map_checkin"] ?>: ' + p.time + '<br>' +
                '<?= $t["live_map_status"] ?>: ' + p.status +
                '</div>'
            );
            markerBounds.push([p.lat, p.lng]);
        });

        if (markerBounds.length === 1) {
            liveMap.setView(markerBounds[0], 15);
        } else if (markerBounds.length > 1) {
            liveMap.fitBounds(markerBounds, { padding: [40, 40] });
        } else {
            liveMap.setView([15.5007, 32.5599], 6);
        }
    </script>
    <?php endif; ?>
</body>
</html>