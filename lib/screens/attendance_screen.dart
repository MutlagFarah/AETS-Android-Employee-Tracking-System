import 'package:flutter/material.dart';
import 'dart:async';
import 'package:geolocator/geolocator.dart';
import '../services/api_service.dart';
import '../services/app_lang.dart';
import '../theme/app_theme.dart';

class AttendanceScreen extends StatefulWidget {
  const AttendanceScreen({super.key});

  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen> {
  String _locationMessage = '';
  bool _isLoading = false;
  bool _isCheckingStatus = true;
  String _attendanceStatus = '';
  Color _statusColor = AppColors.warning;
  Map<String, dynamic>? _todayRecord;

  @override
  void initState() {
    super.initState();
    _locationMessage = AppLang.t('location_not_set');
    _attendanceStatus = AppLang.t('not_checked_in');
    _loadTodayStatus();
  }

  /// يحوّل رد السيرفر (status/code/message) إلى نص مترجم مناسب للغة الحالية.
  /// لو السيرفر رجّع "code" نعتمد عليه؛ ولو ملف قديم بدون code نستخدم
  /// "message" الخام كحل احتياطي (fallback) حتى لا ينكسر شيء.
  String _translateServerResponse(Map<String, dynamic> result) {
    final code = result['code'];
    if (code != null && code.toString().isNotEmpty) {
      String translated = AppLang.t(code.toString());
      // حالة خاصة: نطاق الموقع الجغرافي، نلحق اسم الموقع بالرسالة المترجمة
      if (code == 'outside_geofence' && result['site_name'] != null) {
        translated = '$translated (${result['site_name']})';
      }
      return translated;
    }
    return result['message'] ?? AppLang.t('failed');
  }

  Future<void> _loadTodayStatus() async {
    setState(() => _isCheckingStatus = true);
    try {
      final result = await ApiService.getAttendanceStatus();
      if (result['status'] == 'success' && result['data'] != null) {
        final record = result['data'];
        setState(() {
          _todayRecord = record;
          if (record['check_out_time'] != null) {
            _attendanceStatus = AppLang.t('checked_out');
            _statusColor = AppColors.danger;
          } else {
            final st = record['status'];
            _attendanceStatus =
                st == 'late' ? AppLang.t('present_late') : AppLang.t('present');
            _statusColor = AppColors.success;
          }
        });
      } else {
        setState(() {
          _todayRecord = null;
          _attendanceStatus = AppLang.t('not_checked_in');
          _statusColor = AppColors.warning;
        });
      }
    } catch (e) {
      // تجاهل مؤقتًا
    } finally {
      if (mounted) setState(() => _isCheckingStatus = false);
    }
  }

  Future<Position?> _getPositionWithFallback({
    required void Function(String) onStatusUpdate,
  }) async {
    try {
      onStatusUpdate(AppLang.t('loc_high_accuracy'));
      return await Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high,
        timeLimit: const Duration(seconds: 15),
      );
    } on TimeoutException {
      try {
        onStatusUpdate(AppLang.t('loc_medium_accuracy'));
        return await Geolocator.getCurrentPosition(
          desiredAccuracy: LocationAccuracy.medium,
          timeLimit: const Duration(seconds: 15),
        );
      } on TimeoutException {
        onStatusUpdate(AppLang.t('loc_last_known'));
        final last = await Geolocator.getLastKnownPosition();
        return last;
      }
    }
  }

  Future<void> _getCurrentLocation() async {
    setState(() {
      _isLoading = true;
      _locationMessage = AppLang.t('loc_checking_permissions');
    });

    bool serviceEnabled = await Geolocator.isLocationServiceEnabled();
    if (!serviceEnabled) {
      setState(() {
        _locationMessage = AppLang.t('loc_gps_disabled');
        _isLoading = false;
      });
      return;
    }

    LocationPermission permission = await Geolocator.checkPermission();
    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
      if (permission == LocationPermission.denied) {
        setState(() {
          _locationMessage = AppLang.t('loc_permission_denied');
          _isLoading = false;
        });
        return;
      }
    }

    if (permission == LocationPermission.deniedForever) {
      setState(() {
        _locationMessage = AppLang.t('loc_permission_denied_forever');
        _isLoading = false;
      });
      return;
    }

    try {
      final position = await _getPositionWithFallback(
        onStatusUpdate: (msg) {
          if (mounted) setState(() => _locationMessage = msg);
        },
      );

      if (position == null) {
        setState(() {
          _locationMessage = AppLang.t('loc_failed');
          _isLoading = false;
        });
        return;
      }

      setState(() {
        _isLoading = false;
        _locationMessage =
            "${AppLang.t('latitude')}${position.latitude}\n${AppLang.t('longitude')}${position.longitude}";
      });
    } catch (e) {
      setState(() {
        _isLoading = false;
        _locationMessage = "${AppLang.t('error_prefix')}$e";
      });
    }
  }

  Future<void> _submitAttendance(String actionType) async {
    setState(() {
      _isLoading = true;
    });

    try {
      Position? position;
      try {
        bool serviceEnabled = await Geolocator.isLocationServiceEnabled();
        LocationPermission permission = await Geolocator.checkPermission();
        if (serviceEnabled &&
            permission != LocationPermission.denied &&
            permission != LocationPermission.deniedForever) {
          position = await _getPositionWithFallback(onStatusUpdate: (_) {});
        }
      } catch (e) {
        position = null;
      }

      if (position == null) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(AppLang.t('loc_failed'))),
          );
        }
        setState(() => _isLoading = false);
        return;
      }

      var result = await ApiService.sendAttendance(
        action: actionType,
        lat: position.latitude,
        lng: position.longitude,
      );

      final translatedMessage = _translateServerResponse(result);

      if (result['status'] == 'success') {
        await _loadTodayStatus();
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(translatedMessage)),
          );
        }
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(translatedMessage)),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('${AppLang.t('error_prefix')}$e')),
        );
      }
    } finally {
      if (mounted) {
        setState(() {
          _isLoading = false;
        });
      }
    }
  }

  Widget _timeRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(top: 6),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Text(label, style: AppTextStyles.label),
          Text(value, style: AppTextStyles.bodyMuted),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final hasCheckedIn = _todayRecord != null;
    final hasCheckedOut =
        _todayRecord != null && _todayRecord!['check_out_time'] != null;

    return Scaffold(
      appBar: AppDecor.appBar(title: AppLang.t('attendance_title')),
      backgroundColor: AppColors.background,
      body: _isCheckingStatus
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _loadTodayStatus,
              child: SingleChildScrollView(
                physics: const AlwaysScrollableScrollPhysics(),
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    // كرت حالة الحضور
                    Container(
                      padding: const EdgeInsets.all(20.0),
                      decoration: AppDecor.card(),
                      child: Column(
                        children: [
                          Text(
                            AppLang.t('attendance_status_header'),
                            style: AppTextStyles.label,
                          ),
                          const SizedBox(height: 10),
                          Container(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 16, vertical: 8),
                            decoration: BoxDecoration(
                              color: _statusColor.withValues(alpha: 0.10),
                              borderRadius: BorderRadius.circular(24),
                            ),
                            child: Text(
                              _attendanceStatus,
                              style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                                color: _statusColor,
                              ),
                            ),
                          ),
                          if (hasCheckedIn) ...[
                            const SizedBox(height: 10),
                            _timeRow(AppLang.t('check_in_time_label'),
                                _todayRecord!['check_in_time'] ?? '-'),
                            if (hasCheckedOut)
                              _timeRow(AppLang.t('check_out_time_label'),
                                  _todayRecord!['check_out_time']),
                          ],
                        ],
                      ),
                    ),
                    const SizedBox(height: 16),
                    // كرت الموقع
                    Container(
                      padding: const EdgeInsets.all(20.0),
                      decoration: AppDecor.card(),
                      child: Column(
                        children: [
                          Container(
                            padding: const EdgeInsets.all(12),
                            decoration: BoxDecoration(
                              color: AppColors.accent.withValues(alpha: 0.10),
                              shape: BoxShape.circle,
                            ),
                            child: const Icon(
                              Icons.location_pin,
                              size: 30,
                              color: AppColors.accent,
                            ),
                          ),
                          const SizedBox(height: 12),
                          Text(
                            AppLang.t('location_title'),
                            style: AppTextStyles.h3,
                          ),
                          const SizedBox(height: 8),
                          Text(
                            _locationMessage,
                            textAlign: TextAlign.center,
                            style: AppTextStyles.bodyMuted,
                          ),
                          const SizedBox(height: 16),
                          SizedBox(
                            width: double.infinity,
                            child: ElevatedButton.icon(
                              onPressed:
                                  _isLoading ? null : _getCurrentLocation,
                              icon: const Icon(Icons.my_location, size: 18),
                              label: _isLoading
                                  ? const SizedBox(
                                      height: 16,
                                      width: 16,
                                      child: CircularProgressIndicator(
                                        color: Colors.white,
                                        strokeWidth: 2,
                                      ),
                                    )
                                  : Text(AppLang.t('update_location')),
                              style: AppDecor.iconButtonFilled(
                                  background: AppColors.accent),
                            ),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 22),
                    if (!hasCheckedIn)
                      ElevatedButton(
                        onPressed: _isLoading
                            ? null
                            : () => _submitAttendance("check_in"),
                        style: AppDecor.iconButtonFilled(
                            background: AppColors.success),
                        child: Text(AppLang.t('check_in_btn')),
                      )
                    else if (!hasCheckedOut)
                      ElevatedButton(
                        onPressed: _isLoading
                            ? null
                            : () => _submitAttendance("check_out"),
                        style: AppDecor.iconButtonFilled(
                            background: AppColors.danger),
                        child: Text(AppLang.t('check_out_btn')),
                      ),
                  ],
                ),
              ),
            ),
    );
  }
}
