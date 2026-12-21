import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

import '../config/api_config.dart';

class ApiService {
  static String get baseUrl => '${ApiConfig.baseUrl}/';
  static String? authToken;

  static Future<Map<String, String>> _getHeaders() async {
    if (authToken == null) {
      await loadSavedSession();
    }
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (authToken != null) 'Authorization': 'Bearer $authToken',
    };
  }

  static Future<bool> loadSavedSession() async {
    final prefs = await SharedPreferences.getInstance();
    final saved = prefs.getString('api_token');
    if (saved != null && saved.isNotEmpty) {
      authToken = saved;
      return true;
    }
    return false;
  }

  static Future<void> _saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('api_token', token);
  }

  /// يحفظ بيانات المستخدم (الاسم، الإيميل...) محليًا عشان تظهر بالملف الشخصي
  /// حتى بعد إغلاق التطبيق وإعادة فتحه
  static Future<void> _saveUserData(Map<String, dynamic> userData) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('user_name', userData['name']?.toString() ?? '');
    await prefs.setString('user_email', userData['email']?.toString() ?? '');
    await prefs.setString(
        'user_branch',
        userData['location_name']?.toString() ??
            userData['branch']?.toString() ??
            '');
  }

  static Future<Map<String, String>> getSavedUser() async {
    final prefs = await SharedPreferences.getInstance();
    return {
      'name': prefs.getString('user_name') ?? '',
      'email': prefs.getString('user_email') ?? '',
      'branch': prefs.getString('user_branch') ?? '',
    };
  }

  static Future<void> logout() async {
    authToken = null;
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('api_token');
    await prefs.remove('user_name');
    await prefs.remove('user_email');
    await prefs.remove('user_branch');
  }

  static Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    try {
      final response = await http.post(
        Uri.parse("${baseUrl}login.php"),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: jsonEncode({'email': email, 'password': password}),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['status'] == 'success' &&
            data['data'] != null &&
            data['data']['api_token'] != null) {
          authToken = data['data']['api_token'];
          await _saveToken(authToken!);
          await _saveUserData(Map<String, dynamic>.from(data['data']));
        }
        return data;
      } else {
        return {
          'status': 'error',
          'message': 'خطأ في الاتصال بالسيرفر: ${response.statusCode}',
        };
      }
    } catch (e) {
      return {'status': 'error', 'message': 'حدث خطأ: $e'};
    }
  }

  static Future<Map<String, dynamic>> getTasks() async {
    try {
      final response = await http.get(
        Uri.parse("${baseUrl}tasks.php"),
        headers: await _getHeaders(),
      );
      return _handleResponse(response);
    } catch (e) {
      return {'status': 'error', 'message': 'حدث خطأ: $e'};
    }
  }

  static Future<Map<String, dynamic>> updateTask({
    required int taskId,
    required String status,
    required String workerReport,
  }) async {
    try {
      final response = await http.post(
        Uri.parse("${baseUrl}tasks.php"),
        headers: await _getHeaders(),
        body: jsonEncode({
          'task_id': taskId,
          'status': status,
          'worker_report': workerReport,
        }),
      );
      return _handleResponse(response);
    } catch (e) {
      return {'status': 'error', 'message': 'حدث خطأ: $e'};
    }
  }

  static Future<Map<String, dynamic>> sendAttendance({
    required String action,
    double? lat,
    double? lng,
  }) async {
    try {
      final body = <String, dynamic>{'action': action};
      if (lat != null) body['lat'] = lat;
      if (lng != null) body['lng'] = lng;

      final response = await http.post(
        Uri.parse("${baseUrl}attendance.php"),
        headers: await _getHeaders(),
        body: jsonEncode(body),
      );
      return _handleResponse(response);
    } catch (e) {
      return {'status': 'error', 'message': 'حدث خطأ: $e'};
    }
  }

  static Future<Map<String, dynamic>> getAttendanceStatus() {
    return sendAttendance(action: 'status');
  }

  static Future<Map<String, dynamic>> getHomeSummary() async {
    try {
      final response = await http.get(
        Uri.parse("${baseUrl}home.php"),
        headers: await _getHeaders(),
      );
      return _handleResponse(response);
    } catch (e) {
      return {'status': 'error', 'message': 'حدث خطأ: $e'};
    }
  }

  // ==================== دوال الرسائل (Messages) المحدثة ====================

  /// جلب قائمة جهات الاتصال المتاحة للمراسلة (الأدمن، المشرفين، الموظفين)
  static Future<Map<String, dynamic>> getContacts() async {
    try {
      final response = await http.get(
        Uri.parse("${baseUrl}get_contacts.php"),
        headers: await _getHeaders(),
      );
      return _handleResponse(response);
    } catch (e) {
      return {'status': 'error', 'message': 'حدث خطأ: $e'};
    }
  }

  /// جلب الرسائل الخاصة بمستخدم معين (مع استقبال الـ receiverId الاختياري)
  static Future<Map<String, dynamic>> getMessages({int? receiverId}) async {
    try {
      String url = "${baseUrl}messages.php";
      if (receiverId != null) {
        url += "?receiver_id=$receiverId";
      }
      final response = await http.get(
        Uri.parse(url),
        headers: await _getHeaders(),
      );
      return _handleResponse(response);
    } catch (e) {
      return {'status': 'error', 'message': 'حدث خطأ: $e'};
    }
  }

  /// إرسال رسالة جديدة مع تحديد معرف الطرف الآخر
  static Future<Map<String, dynamic>> sendMessage({
    required String message,
    int? receiverId,
  }) async {
    try {
      final body = <String, dynamic>{'message': message};
      if (receiverId != null) body['receiver_id'] = receiverId;

      final response = await http.post(
        Uri.parse("${baseUrl}messages.php"),
        headers: await _getHeaders(),
        body: jsonEncode(body),
      );
      return _handleResponse(response);
    } catch (e) {
      return {'status': 'error', 'message': 'حدث خطأ: $e'};
    }
  }
  // ======================================================================

  static Map<String, dynamic> _handleResponse(http.Response response) {
    if (response.statusCode == 200) {
      return jsonDecode(response.body);
    } else {
      return {
        'status': 'error',
        'message': 'خطأ في السيرفر: ${response.statusCode}'
      };
    }
  }
}
