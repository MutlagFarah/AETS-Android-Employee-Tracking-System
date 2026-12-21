import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:http/http.dart' as http;
import '../../config/api_config.dart';
import '../../services/session.dart';

class AttendanceScreen extends StatefulWidget {
  final Map<String, dynamic> user;
  const AttendanceScreen({super.key, required this.user});

  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen> {
  final String _baseUrl = '${ApiConfig.baseUrl}/attendance.php';

  bool _isLoading = false;
  bool _isCheckedIn = false;
  bool _isCheckedOut = false;
  String? _checkInTime;
  String? _checkOutTime;
  List<Map<String, dynamic>> _history = [];

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => _isLoading = true);
    await Future.wait([_fetchTodayStatus(), _fetchHistory()]);
    if (mounted) setState(() => _isLoading = false);
  }

  Future<Map<String, String>> _getHeaders() {
    return Session.authHeaders(fallbackToken: widget.user['api_token']?.toString());
  }

  Future<Map<String, dynamic>> _getFromApi(String action) async {
    final userId = widget.user['id'];
    final uri = Uri.parse('$_baseUrl?action=$action&user_id=$userId');
    try {
      final response = await http.get(uri, headers: await _getHeaders());
      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      }
      return {
        'status': 'error',
        'message': 'Server error: ${response.statusCode}',
      };
    } catch (e) {
      return {'status': 'error', 'message': 'Could not connect to server'};
    }
  }

  Future<Map<String, dynamic>> _postToApi(
    String action, {
    Map<String, dynamic>? body,
  }) async {
    final userId = widget.user['id'];
    final uri = Uri.parse('$_baseUrl?action=$action&user_id=$userId');
    try {
      final response = await http.post(
        uri,
        headers: await _getHeaders(),
        body: jsonEncode(body ?? {}),
      );
      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      }
      return {
        'status': 'error',
        'message': 'Server error: ${response.statusCode}',
      };
    } catch (e) {
      return {'status': 'error', 'message': 'Could not connect to server'};
    }
  }

  Future<void> _fetchTodayStatus() async {
    final data = await _getFromApi('today');
    if (data['status'] == 'success') {
      if (mounted) {
        setState(() {
          _isCheckedIn = data['checked_in'] ?? false;
          _isCheckedOut = data['checked_out'] ?? false;
          _checkInTime = data['check_in_time'];
          _checkOutTime = data['check_out_time'];
        });
      }
    }
  }

  Future<void> _fetchHistory() async {
    final data = await _getFromApi('history');
    if (data['status'] == 'success') {
      if (mounted) {
        setState(() {
          _history = List<Map<String, dynamic>>.from(data['history'] ?? []);
        });
      }
    }
  }

  Future<Position> _getCurrentPosition() async {
    bool serviceEnabled = await Geolocator.isLocationServiceEnabled();
    if (!serviceEnabled) throw 'Location service (GPS) is disabled';

    LocationPermission permission = await Geolocator.checkPermission();
    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
      if (permission == LocationPermission.denied)
        throw 'Location permission denied';
    }
    if (permission == LocationPermission.deniedForever) {
      throw 'Location permission permanently denied';
    }

    return await Geolocator.getCurrentPosition();
  }

  Future<void> _checkIn() async {
    setState(() => _isLoading = true);
    try {
      final position = await _getCurrentPosition();
      final data = await _postToApi(
        'check_in',
        body: {'lat': position.latitude, 'lng': position.longitude},
      );

      if (data['status'] == 'success') {
        setState(() {
          _isCheckedIn = true;
          _checkInTime = data['time'];
          _isCheckedOut = false;
        });
        _fetchHistory();
        _showMessage('Check-in recorded successfully');
      } else {
        setState(() {
          _isCheckedIn = false;
        });
        _showMessage(data['message'] ?? 'Check-in failed');
      }
    } catch (e) {
      _showMessage('Error: $e');
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  Future<void> _checkOut() async {
    setState(() => _isLoading = true);
    try {
      Position? position;
      try {
        position = await _getCurrentPosition();
      } catch (_) {}

      final data = await _postToApi(
        'check_out',
        body: {'lat': position?.latitude, 'lng': position?.longitude},
      );

      if (data['status'] == 'success') {
        setState(() {
          _isCheckedOut = true;
          _checkOutTime = data['time'];
        });
        _fetchHistory();
        _showMessage('Check-out recorded successfully');
      } else {
        _showMessage(data['message'] ?? 'Check-out failed');
      }
    } catch (e) {
      _showMessage('Error: $e');
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  void _showMessage(String message) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(
          message,
          style: const TextStyle(
            fontFamily: 'Cairo',
            fontWeight: FontWeight.bold,
          ),
        ),
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        backgroundColor: const Color(0xFF1E2A38),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return RefreshIndicator(
      onRefresh: _loadData,
      color: const Color(0xFFF39C12), // Gold color for refresh indicator
      child: SingleChildScrollView(
        // Make the entire screen scrollable
        physics:
            const AlwaysScrollableScrollPhysics(), // Ensure pull-to-refresh always works
        padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // Main title with icon
            Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: const [
                Icon(
                  Icons.access_time_filled,
                  color: Color(0xFFF39C12),
                  size: 30,
                ),
                SizedBox(width: 10),
                Text(
                  'Daily Attendance Record',
                  style: TextStyle(
                    fontSize: 24,
                    fontWeight: FontWeight.bold,
                    fontFamily: 'Cairo',
                    color: Color(0xFF1E2A38),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 25),

            // Modern daily status card
            Container(
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(20),
                boxShadow: [
                  BoxShadow(
                    // ignore: deprecated_member_use
                    color: Colors.black.withOpacity(0.1),
                    blurRadius: 15,
                    offset: const Offset(0, 5),
                  ),
                ],
              ),
              child: Card(
                elevation: 0,
                margin: EdgeInsets.zero,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(20),
                ),
                color: _isCheckedIn && !_isCheckedOut
                    ? const Color(0xFF1E2A38) // Dark navy while working
                    : (_isCheckedOut ? Colors.green.shade700 : Colors.white),
                child: Padding(
                  padding: const EdgeInsets.all(25),
                  child: Column(
                    children: [
                      Container(
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color:
                              (_isCheckedIn && !_isCheckedOut) || _isCheckedOut
                              // ignore: deprecated_member_use
                              ? Colors.white.withOpacity(0.1)
                              // ignore: deprecated_member_use
                              : const Color(0xFFF39C12).withOpacity(0.1),
                          shape: BoxShape.circle,
                        ),
                        child: Icon(
                          _isCheckedOut
                              ? Icons.check_circle_outline
                              : (_isCheckedIn
                                    ? Icons.engineering
                                    : Icons.location_on_outlined),
                          size: 45,
                          color:
                              (_isCheckedIn && !_isCheckedOut) || _isCheckedOut
                              ? Colors.white
                              : const Color(0xFFF39C12),
                        ),
                      ),
                      const SizedBox(height: 15),
                      Text(
                        _isCheckedOut
                            ? 'Shift completed successfully'
                            : (_isCheckedIn
                                  ? 'Checked in (working)'
                                  : 'Not checked in yet'),
                        style: TextStyle(
                          fontSize: 19,
                          fontWeight: FontWeight.bold,
                          fontFamily: 'Cairo',
                          color:
                              (_isCheckedIn && !_isCheckedOut) || _isCheckedOut
                              ? Colors.white
                              : Colors.grey.shade800,
                        ),
                      ),
                      const SizedBox(height: 20),

                      // Time details inside the card
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceAround,
                        children: [
                          Column(
                            children: [
                              Text(
                                'Check-in time',
                                style: TextStyle(
                                  fontFamily: 'Cairo',
                                  color:
                                      (_isCheckedIn && !_isCheckedOut) ||
                                          _isCheckedOut
                                      ? Colors.white70
                                      : Colors.grey,
                                ),
                              ),
                              const SizedBox(height: 5),
                              Text(
                                _checkInTime ?? '--:--',
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                  fontFamily: 'Cairo',
                                  color:
                                      (_isCheckedIn && !_isCheckedOut) ||
                                          _isCheckedOut
                                      ? Colors.white
                                      : const Color(0xFF1E2A38),
                                ),
                              ),
                            ],
                          ),
                          Container(
                            height: 40,
                            width: 1,
                            color:
                                (_isCheckedIn && !_isCheckedOut) ||
                                    _isCheckedOut
                                ? Colors.white30
                                : Colors.grey.shade300,
                          ),
                          Column(
                            children: [
                              Text(
                                'Check-out time',
                                style: TextStyle(
                                  fontFamily: 'Cairo',
                                  color:
                                      (_isCheckedIn && !_isCheckedOut) ||
                                          _isCheckedOut
                                      ? Colors.white70
                                      : Colors.grey,
                                ),
                              ),
                              const SizedBox(height: 5),
                              Text(
                                _checkOutTime ?? '--:--',
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                  fontFamily: 'Cairo',
                                  color:
                                      (_isCheckedIn && !_isCheckedOut) ||
                                          _isCheckedOut
                                      ? Colors.white
                                      : const Color(0xFF1E2A38),
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 30),

            // Check-in and check-out buttons (wide and prominent)
            Row(
              children: [
                Expanded(
                  child: ElevatedButton(
                    onPressed: (_isCheckedIn || _isLoading) ? null : _checkIn,
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 18),
                      backgroundColor: const Color(0xFFF39C12), // Gold color
                      foregroundColor: Colors.white,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(15),
                      ),
                      elevation: 4,
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: const [
                        Icon(Icons.login),
                        SizedBox(width: 8),
                        Text(
                          'Check In',
                          style: TextStyle(
                            fontFamily: 'Cairo',
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(width: 15),
                Expanded(
                  child: ElevatedButton(
                    onPressed: (!_isCheckedIn || _isCheckedOut || _isLoading)
                        ? null
                        : _checkOut,
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 18),
                      backgroundColor: const Color(0xFF1E2A38), // Dark navy
                      foregroundColor: Colors.white,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(15),
                      ),
                      elevation: 4,
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: const [
                        Icon(Icons.logout),
                        SizedBox(width: 8),
                        Text(
                          'Check Out',
                          style: TextStyle(
                            fontFamily: 'Cairo',
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),

            // Loading indicator
            if (_isLoading)
              const Padding(
                padding: EdgeInsets.only(top: 25.0),
                child: Center(
                  child: CircularProgressIndicator(
                    valueColor: AlwaysStoppedAnimation<Color>(
                      Color(0xFFF39C12),
                    ),
                  ),
                ),
              ),

            const SizedBox(height: 35),

            // History title
            Row(
              children: const [
                Icon(Icons.history, color: Color(0xFF1E2A38)),
                SizedBox(width: 8),
                Text(
                  'Last 7 Days Record',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                    fontFamily: 'Cairo',
                    color: Color(0xFF1E2A38),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 15),

            // History list: shrinkWrap prevents the list from expanding and lets the outer SingleChildScrollView handle scrolling
            _history.isEmpty && !_isLoading
                ? Container(
                    padding: const EdgeInsets.all(30),
                    alignment: Alignment.center,
                    child: const Text(
                      'No attendance record for previous days',
                      style: TextStyle(
                        fontFamily: 'Cairo',
                        color: Colors.grey,
                        fontSize: 16,
                      ),
                    ),
                  )
                : ListView.builder(
                    shrinkWrap: true, // Crucial to allow outer scroll
                    physics:
                        const NeverScrollableScrollPhysics(), // Disable inner scrolling
                    itemCount: _history.length,
                    itemBuilder: (_, i) {
                      final h = _history[i];
                      return Card(
                        margin: const EdgeInsets.only(bottom: 12),
                        elevation: 0,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: ListTile(
                          contentPadding: const EdgeInsets.symmetric(
                            horizontal: 16,
                            vertical: 8,
                          ),
                          leading: Container(
                            padding: const EdgeInsets.all(10),
                            decoration: BoxDecoration(
                              color: const Color(0xFFF39C12).withOpacity(0.1),
                              borderRadius: BorderRadius.circular(10),
                            ),
                            child: const Icon(
                              Icons.calendar_month,
                              color: Color(0xFFF39C12),
                              size: 22,
                            ),
                          ),
                          title: Text(
                            h['date'] ?? '',
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontFamily: 'Cairo',
                              fontSize: 15,
                            ),
                          ),
                          subtitle: Padding(
                            padding: const EdgeInsets.only(top: 6.0),
                            child: Row(
                              children: [
                                const Icon(
                                  Icons.login,
                                  size: 14,
                                  color: Colors.green,
                                ),
                                const SizedBox(width: 4),
                                Text(
                                  h['check_in'] ?? "-",
                                  style: const TextStyle(
                                    fontFamily: 'Cairo',
                                    fontSize: 12,
                                  ),
                                ),
                                const SizedBox(width: 12),
                                const Icon(
                                  Icons.logout,
                                  size: 14,
                                  color: Colors.redAccent,
                                ),
                                const SizedBox(width: 4),
                                Text(
                                  h['check_out'] ?? "-",
                                  style: const TextStyle(
                                    fontFamily: 'Cairo',
                                    fontSize: 12,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          trailing: Container(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 12,
                              vertical: 6,
                            ),
                            decoration: BoxDecoration(
                              color: h['status'] == 'present'
                                  ? Colors.green.shade50
                                  : (h['status'] == 'late'
                                        ? Colors.orange.shade50
                                        : Colors.red.shade50),
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Text(
                              h['status'] == 'present'
                                  ? 'Present'
                                  : (h['status'] == 'late' ? 'Late' : 'Absent'),
                              style: TextStyle(
                                fontFamily: 'Cairo',
                                fontWeight: FontWeight.bold,
                                fontSize: 12,
                                color: h['status'] == 'present'
                                    ? Colors.green.shade700
                                    : (h['status'] == 'late'
                                          ? Colors.orange.shade800
                                          : Colors.red.shade700),
                              ),
                            ),
                          ),
                        ),
                      );
                    },
                  ),
          ],
        ),
      ),
    );
  }
}
