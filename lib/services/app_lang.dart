import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';

class AppLang {
  static String current = 'ar';

  static final ValueNotifier<String> notifier = ValueNotifier('ar');

  static Future<void> load() async {
    final prefs = await SharedPreferences.getInstance();
    current = prefs.getString('app_lang') ?? 'ar';
    notifier.value = current;
  }

  static Future<void> setLang(String lang) async {
    current = lang;
    notifier.value = lang;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('app_lang', lang);
  }

  static bool get isArabic => current == 'ar';

  static const Map<String, Map<String, String>> _values = {
    'ar': {
      'app_title': 'نظام تتبع الموظفين',
      'home': 'الرئيسية',
      'tasks': 'المهام',
      'my_tasks': 'مهامي',
      'attendance': 'الحضور والانصراف',
      'profile': 'الملف الشخصي',
      'logout': 'تسجيل الخروج',
      'active_employee': 'موظف ميداني نشط',
      'today_attendance': 'حضور اليوم',
      'task_statistics': 'إحصائيات المهام',
      'pending': 'قيد الانتظار',
      'in_progress': 'قيد التنفيذ',
      'completed': 'مكتملة',
      'recent_tasks': 'المهام الميدانية الأخيرة',
      'no_tasks': 'لا توجد مهام مسجلة حالياً',
      'supervisor': 'المشرف: ',
      'not_checked_in': 'لم يسجّل الحضور بعد',
      'checked_out': 'تم تسجيل الانصراف',
      'present': 'حاضر',
      'present_late': 'حاضر (متأخر)',
      'login_title': 'تسجيل دخول الموظفين',
      'email': 'البريد الإلكتروني',
      'password': 'كلمة المرور',
      'login_btn': 'دخول',
      'empty_error': 'الرجاء إدخال البريد الإلكتروني وكلمة المرور',
      'success': 'تم تسجيل الدخول بنجاح',
      'failed': 'فشل تسجيل الدخول',
      'error_prefix': 'حدث خطأ في الاتصال: ',
      'change_lang': 'English',
      'task_details': 'تفاصيل المهمة',
      'task_status_label': 'حالة المهمة',
      'worker_report_label': 'تقرير الموظف',
      'report_hint': 'اكتب ملاحظاتك أو تقرير سير العمل هنا...',
      'save_changes': 'حفظ التغييرات',
      'attendance_title': 'تسجيل الحضور والانصراف',
      'attendance_status_header': 'حالة الحضور اليوم',
      'location_title': 'الموقع الجغرافي الحالي',
      'latitude': 'خط العرض: ',
      'longitude': 'خط الطول: ',
      'update_location': 'تحديث الموقع',
      'location_not_set': 'لم يتم تحديد الموقع بعد',
      'loc_checking_permissions': 'جارٍ التحقق من الأذونات...',
      'loc_gps_disabled': 'يرجى تفعيل خدمة تحديد الموقع (GPS)',
      'loc_permission_denied': 'تم رفض إذن الوصول للموقع',
      'loc_permission_denied_forever':
          'تم رفض إذن الموقع بشكل دائم، يرجى تفعيله من الإعدادات',
      'loc_high_accuracy': 'جارٍ تحديد الموقع بدقة عالية...',
      'loc_medium_accuracy': 'جارٍ تحديد الموقع بدقة متوسطة...',
      'loc_last_known': 'جارٍ استخدام آخر موقع معروف...',
      'loc_failed': 'تعذّر تحديد الموقع، حاول مرة أخرى',
      'check_in_time_label': 'وقت الحضور: ',
      'check_out_time_label': 'وقت الانصراف: ',
      'check_in_btn': 'تسجيل حضور',
      'check_out_btn': 'تسجيل انصراف',
      'no_title': 'بدون عنوان',
      'branch_location': 'الموقع / الفرع',
      'messages': 'الرسائل',
      'no_messages': 'لا توجد رسائل حالياً',
      'type_message': 'اكتب رسالتك...',
      'no_contacts': 'لا توجد جهات اتصال',
      // ============ رسائل السيرفر المُترجمة (attendance.php) ============
      'unauthorized': 'الرجاء تسجيل الدخول مرة أخرى',
      'invalid_token': 'انتهت صلاحية الجلسة، الرجاء تسجيل الدخول مجددًا',
      'already_checked_in': 'لقد قمت بتسجيل الحضور مسبقاً لهذا اليوم',
      'missing_coordinates': 'لم يتم استلام إحداثيات الموقع',
      'no_assigned_location': 'لا يوجد موقع عمل مخصص لك، تواصل مع الإدارة',
      'outside_geofence': 'أنت خارج نطاق موقع العمل',
      'check_in_success': 'تم تسجيل الحضور بنجاح',
      'check_in_failed': 'حدث خطأ أثناء تسجيل الحضور',
      'check_out_success': 'تم تسجيل الانصراف بنجاح',
      'no_open_attendance': 'لم يتم العثور على سجل حضور مفتوح اليوم',
    },
    'en': {
      'app_title': 'Employee Tracking System',
      'home': 'Home',
      'tasks': 'Tasks',
      'my_tasks': 'My Tasks',
      'attendance': 'Attendance',
      'profile': 'Profile',
      'logout': 'Logout',
      'active_employee': 'Active Field Employee',
      'today_attendance': "Today's Attendance",
      'task_statistics': 'Task Statistics',
      'pending': 'Pending',
      'in_progress': 'In Progress',
      'completed': 'Completed',
      'recent_tasks': 'Recent Field Tasks',
      'no_tasks': 'No tasks currently',
      'supervisor': 'Supervisor: ',
      'not_checked_in': 'Not checked in yet',
      'checked_out': 'Checked out',
      'present': 'Present',
      'present_late': 'Present (late)',
      'login_title': 'Employee Login',
      'email': 'Email',
      'password': 'Password',
      'login_btn': 'Login',
      'empty_error': 'Please enter email and password',
      'success': 'Login successful',
      'failed': 'Login failed',
      'error_prefix': 'Connection error: ',
      'change_lang': 'عربي',
      'task_details': 'Task Details',
      'task_status_label': 'Task Status',
      'worker_report_label': "Worker's Report",
      'report_hint': 'Write your notes or workflow report here...',
      'save_changes': 'Save Changes',
      'attendance_title': 'Attendance & Check-in',
      'attendance_status_header': "Today's Attendance Status",
      'location_title': 'Current Location',
      'latitude': 'Latitude: ',
      'longitude': 'Longitude: ',
      'update_location': 'Update Location',
      'location_not_set': 'Location not set yet',
      'loc_checking_permissions': 'Checking permissions...',
      'loc_gps_disabled': 'Please enable location services (GPS)',
      'loc_permission_denied': 'Location permission denied',
      'loc_permission_denied_forever':
          'Location permission permanently denied, please enable it from settings',
      'loc_high_accuracy': 'Getting high-accuracy location...',
      'loc_medium_accuracy': 'Getting medium-accuracy location...',
      'loc_last_known': 'Using last known location...',
      'loc_failed': 'Could not get location, please try again',
      'check_in_time_label': 'Check-in time: ',
      'check_out_time_label': 'Check-out time: ',
      'check_in_btn': 'Check In',
      'check_out_btn': 'Check Out',
      'no_title': 'No title',
      'branch_location': 'Location / Branch',
      'messages': 'Messages',
      'no_messages': 'No messages currently',
      'type_message': 'Type your message...',
      'no_contacts': 'No contacts available',
      // ============ Server messages (attendance.php) ============
      'unauthorized': 'Please log in again',
      'invalid_token': 'Session expired, please log in again',
      'already_checked_in': 'You have already checked in today',
      'missing_coordinates': 'Location coordinates were not received',
      'no_assigned_location':
          'No work location is assigned to you, contact management',
      'outside_geofence': 'You are outside the work location range',
      'check_in_success': 'Check-in recorded successfully',
      'check_in_failed': 'An error occurred while recording check-in',
      'check_out_success': 'Check-out recorded successfully',
      'no_open_attendance': 'No open attendance record found for today',
    },
  };

  static String t(String key) => _values[current]?[key] ?? key;
}
