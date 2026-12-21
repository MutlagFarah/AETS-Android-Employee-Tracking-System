<?php
// config_lang.php
$lang = [
    'ar' => [
        'title' => 'لوحة التحكم | ' . SYSTEM_NAME_AR,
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
        'role_admin' => 'مدير',
        'role_supervisor' => 'مشرف',
        'overview' => 'نظرة عامة',
        'total_workers' => 'إجمالي العمال',
        'today_attendance' => 'حضور اليوم',
        'completed_tasks' => 'مهام مكتملة',
        'in_progress_tasks' => 'جاري التنفيذ',
        'pending_tasks' => 'المهام المعلقة',
        'tasks_status_chart' => 'حالة المهام الكلية',
        'recent_tasks' => 'أحدث المهام الميدانية',
        'view_all' => 'عرض الكل',
        'no_tasks' => 'لا توجد مهام حالياً',
        'th_id' => '#',
        'th_task' => 'المهمة',
        'th_employee' => 'الموظف المسؤول',
        'th_date' => 'تاريخ الإسناد',
        'th_status' => 'الحالة',
        'status_pending' => 'قيد الانتظار',
        'status_in_progress' => 'جاري التنفيذ',
        'status_completed' => 'مكتملة',
        'status_issue' => 'مشكلة',
        'chart_labels' => ['قيد الانتظار', 'جاري التنفيذ', 'مكتملة', 'مشاكل'],
        'live_map_title' => 'خريطة الحضور اليوم (مباشر)',
        'live_map_empty' => 'لا توجد سجلات حضور اليوم لعرضها على الخريطة بعد.',
        'live_map_checkin' => 'وقت الحضور',
        'live_map_status' => 'الحالة',
        'live_map_site' => 'الموقع',
        'status_present' => 'حاضر (في الموعد)',
        'status_late' => 'متأخر',
        'status_absent' => 'غائب',
        'lang_switch' => 'English',
        'direction' => 'rtl',
        'refresh_map' => 'تحديث الخريطة',
        'total_locations' => 'إجمالي المواقع',
    ],
    'en' => [
        'title' => 'Dashboard | ' . SYSTEM_NAME_EN,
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
        'role_admin' => 'Admin',
        'role_supervisor' => 'Supervisor',
        'overview' => 'Overview',
        'total_workers' => 'Total Workers',
        'today_attendance' => "Today's Attendance",
        'completed_tasks' => 'Completed Tasks',
        'in_progress_tasks' => 'In Progress',
        'pending_tasks' => 'Pending Tasks',
        'tasks_status_chart' => 'Overall Tasks Status',
        'recent_tasks' => 'Recent Field Tasks',
        'view_all' => 'View All',
        'no_tasks' => 'No tasks yet',
        'th_id' => '#',
        'th_task' => 'Task',
        'th_employee' => 'Assigned Employee',
        'th_date' => 'Assignment Date',
        'th_status' => 'Status',
        'status_pending' => 'Pending',
        'status_in_progress' => 'In Progress',
        'status_completed' => 'Completed',
        'status_issue' => 'Issue',
        'chart_labels' => ['Pending', 'In Progress', 'Completed', 'Issues'],
        'live_map_title' => "Today's Attendance Map (Live)",
        'live_map_empty' => 'No attendance records today to show on the map yet.',
        'live_map_checkin' => 'Check-in time',
        'live_map_status' => 'Status',
        'live_map_site' => 'Site',
        'status_present' => 'Present (On Time)',
        'status_late' => 'Late',
        'status_absent' => 'Absent',
        'lang_switch' => 'عربي',
        'direction' => 'ltr',
        'refresh_map' => 'Refresh Map',
        'total_locations' => 'Total Locations',
    ],
];

$available_langs = ['ar', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: index.php");
    exit;
}

$lang_code = 'ar';
if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $available_langs)) {
    $lang_code = $_SESSION['lang'];
}

$t = $lang[$lang_code];
?>