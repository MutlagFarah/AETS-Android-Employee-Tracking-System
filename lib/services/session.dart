import 'package:shared_preferences/shared_preferences.dart';

/// The API token the app received at login, sent on every call that needs it.
class Session {
  /// Request headers for the API: JSON, plus the bearer token when we have one.
  /// [fallbackToken] is used when the saved session has no token yet.
  static Future<Map<String, String>> authHeaders({String? fallbackToken}) async {
    final prefs = await SharedPreferences.getInstance();
    var token = prefs.getString('api_token') ?? '';
    if (token.isEmpty && fallbackToken != null) {
      token = fallbackToken;
    }
    return {
      'Content-Type': 'application/json',
      if (token.isNotEmpty) 'Authorization': 'Bearer $token',
    };
  }
}
