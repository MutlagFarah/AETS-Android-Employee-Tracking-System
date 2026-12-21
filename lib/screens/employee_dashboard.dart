import 'dart:async';
import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import '../services/api_service.dart';
import '../services/app_lang.dart';
import '../theme/app_theme.dart';
import 'task_detail_screen.dart';
import 'login_screen.dart';
import 'profile_screen.dart';
import 'contacts_screen.dart';

class EmployeeDashboard extends StatefulWidget {
  const EmployeeDashboard({super.key});

  @override
  State<EmployeeDashboard> createState() => _EmployeeDashboardState();
}

class _EmployeeDashboardState extends State<EmployeeDashboard> {
  bool _isLoading = true;
  bool _isSubmittingAttendance = false;
  List<dynamic> _tasks = [];
  String _attendanceKey = 'not_checked_in';
  Color _attendanceColor = AppColors.warning;
  Map<String, dynamic>? _todayRecord;
  int _pendingCount = 0;
  int _inProgressCount = 0;
  int _completedCount = 0;
  String _userName = '';

  @override
  void initState() {
    super.initState();
    _loadUserName();
    _fetchDashboardData();
  }

  Future<void> _loadUserName() async {
    final data = await ApiService.getSavedUser();
    if (mounted) {
      setState(() => _userName = data['name'] ?? '');
    }
  }

  Future<void> _toggleLang() async {
    await AppLang.setLang(AppLang.isArabic ? 'en' : 'ar');
    setState(() {});
  }

  Future<void> _fetchDashboardData() async {
    setState(() => _isLoading = true);
    try {
      final tasksResult = await ApiService.getTasks();
      if (tasksResult['status'] == 'success') {
        List<dynamic> tasks = tasksResult['data'] ?? [];
        int p = 0, i = 0, c = 0;
        for (var task in tasks) {
          String status = task['status'] ?? 'pending';
          if (status == 'completed') {
            c++;
          } else if (status == 'in_progress') {
            i++;
          } else {
            p++;
          }
        }
        setState(() {
          _tasks = tasks;
          _pendingCount = p;
          _inProgressCount = i;
          _completedCount = c;
        });
      }

      final attResult = await ApiService.getAttendanceStatus();
      if (attResult['status'] == 'success' && attResult['data'] != null) {
        final record = attResult['data'];
        setState(() {
          _todayRecord = record;
          if (record['check_out_time'] != null) {
            _attendanceKey = 'checked_out';
            _attendanceColor = AppColors.danger;
          } else {
            _attendanceKey =
                record['status'] == 'late' ? 'present_late' : 'present';
            _attendanceColor = AppColors.success;
          }
        });
      } else {
        setState(() {
          _todayRecord = null;
          _attendanceKey = 'not_checked_in';
          _attendanceColor = AppColors.warning;
        });
      }
    } catch (e) {
      /* تجاهل */
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  /// نفس منطق تحديد الموقع الموجود في شاشة الحضور، مع تدرّج الدقة
  Future<Position?> _getPositionWithFallback() async {
    try {
      return await Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high,
        timeLimit: const Duration(seconds: 15),
      );
    } on TimeoutException {
      try {
        return await Geolocator.getCurrentPosition(
          desiredAccuracy: LocationAccuracy.medium,
          timeLimit: const Duration(seconds: 15),
        );
      } on TimeoutException {
        return await Geolocator.getLastKnownPosition();
      }
    }
  }

  /// زر تسجيل الحضور/الانصراف السريع مباشرة من الشاشة الرئيسية
  Future<void> _quickAttendance(String actionType) async {
    setState(() => _isSubmittingAttendance = true);
    try {
      bool serviceEnabled = await Geolocator.isLocationServiceEnabled();
      if (!serviceEnabled) {
        _showSnack(AppLang.t('loc_gps_disabled'));
        return;
      }

      LocationPermission permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
      }
      if (permission == LocationPermission.denied ||
          permission == LocationPermission.deniedForever) {
        _showSnack(AppLang.t('loc_permission_denied'));
        return;
      }

      final position = await _getPositionWithFallback();
      if (position == null) {
        _showSnack(AppLang.t('loc_failed'));
        return;
      }

      final result = await ApiService.sendAttendance(
        action: actionType,
        lat: position.latitude,
        lng: position.longitude,
      );

      final translatedMessage = _translateServerResponse(result);

      if (result['status'] == 'success') {
        await _fetchDashboardData();
      }
      _showSnack(translatedMessage);
    } catch (e) {
      _showSnack('${AppLang.t('error_prefix')}$e');
    } finally {
      if (mounted) setState(() => _isSubmittingAttendance = false);
    }
  }

  /// يحوّل رد السيرفر (status/code/message) إلى نص مترجم مناسب للغة الحالية.
  String _translateServerResponse(Map<String, dynamic> result) {
    final code = result['code'];
    if (code != null && code.toString().isNotEmpty) {
      String translated = AppLang.t(code.toString());
      if (code == 'outside_geofence' && result['site_name'] != null) {
        translated = '$translated (${result['site_name']})';
      }
      return translated;
    }
    return result['message'] ?? AppLang.t('failed');
  }

  void _showSnack(String message) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(message)),
    );
  }

  @override
  Widget build(BuildContext context) {
    final hasCheckedIn = _todayRecord != null;
    final hasCheckedOut =
        _todayRecord != null && _todayRecord!['check_out_time'] != null;

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppDecor.appBar(
        title: AppLang.t('app_title'),
        centerTitle: false,
        actions: [
          Tooltip(
            message: AppLang.t('change_lang'),
            child: IconButton(
              icon: const Icon(Icons.language),
              onPressed: _toggleLang,
            ),
          ),
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _fetchDashboardData,
          ),
        ],
      ),
      drawer: Drawer(
        backgroundColor: AppColors.surface,
        child: ListView(
          padding: EdgeInsets.zero,
          children: [
            DrawerHeader(
              decoration: const BoxDecoration(color: AppColors.primary),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Container(
                    padding: const EdgeInsets.all(10),
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.12),
                      borderRadius: BorderRadius.circular(AppRadius.sm),
                    ),
                    child: const Icon(Icons.badge_rounded,
                        color: Colors.white, size: 26),
                  ),
                  const SizedBox(height: 12),
                  Text(
                    _userName.isNotEmpty ? _userName : AppLang.t('app_title'),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                        color: Colors.white,
                        fontSize: 17,
                        fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 4),
                  Text(AppLang.t('active_employee'),
                      style:
                          const TextStyle(color: Colors.white70, fontSize: 13)),
                ],
              ),
            ),
            const SizedBox(height: 6),
            ListTile(
              leading:
                  const Icon(Icons.home_outlined, color: AppColors.primary),
              title: Text(AppLang.t('home'), style: AppTextStyles.body),
              onTap: () => Navigator.pop(context),
            ),
            ListTile(
              leading: const Icon(Icons.assignment_outlined,
                  color: AppColors.primary),
              title: Text(AppLang.t('my_tasks'), style: AppTextStyles.body),
              onTap: () {
                Navigator.pop(context);
                Navigator.pushNamed(context, '/tasks')
                    .then((_) => _fetchDashboardData());
              },
            ),
            ListTile(
              leading: const Icon(Icons.access_time_outlined,
                  color: AppColors.primary),
              title: Text(AppLang.t('attendance'), style: AppTextStyles.body),
              onTap: () {
                Navigator.pop(context);
                Navigator.pushNamed(context, '/attendance')
                    .then((_) => _fetchDashboardData());
              },
            ),
            ListTile(
              leading:
                  const Icon(Icons.person_outline, color: AppColors.primary),
              title: Text(AppLang.t('profile'), style: AppTextStyles.body),
              onTap: () {
                Navigator.pop(context);
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const ProfileScreen()),
                );
              },
            ),
            ListTile(
              leading: const Icon(Icons.chat_bubble_outline,
                  color: AppColors.primary),
              title: Text(
                AppLang.t('messages') == 'messages'
                    ? 'الرسائل'
                    : AppLang.t('messages'),
                style: AppTextStyles.body,
              ),
              onTap: () {
                Navigator.pop(context);
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const ContactsScreen()),
                );
              },
            ),
            const Divider(height: 24, color: AppColors.divider),
            ListTile(
              leading: const Icon(Icons.logout, color: AppColors.danger),
              title: Text(AppLang.t('logout'),
                  style: const TextStyle(
                      color: AppColors.danger, fontWeight: FontWeight.w600)),
              onTap: () async {
                await ApiService.logout();
                if (!mounted) return;
                Navigator.pushAndRemoveUntil(
                  context,
                  MaterialPageRoute(builder: (_) => const LoginScreen()),
                  (r) => false,
                );
              },
            ),
          ],
        ),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetchDashboardData,
              child: SingleChildScrollView(
                physics: const AlwaysScrollableScrollPhysics(),
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _buildSummaryCard(
                      title: AppLang.t('today_attendance'),
                      value: AppLang.t(_attendanceKey),
                      icon: Icons.access_time_filled,
                      color: _attendanceColor,
                    ),
                    const SizedBox(height: 12),
                    // زر تسجيل الحضور/الانصراف السريع
                    if (!hasCheckedOut)
                      SizedBox(
                        width: double.infinity,
                        child: ElevatedButton.icon(
                          onPressed: _isSubmittingAttendance
                              ? null
                              : () => _quickAttendance(
                                  hasCheckedIn ? "check_out" : "check_in"),
                          icon: _isSubmittingAttendance
                              ? const SizedBox(
                                  height: 16,
                                  width: 16,
                                  child: CircularProgressIndicator(
                                    color: Colors.white,
                                    strokeWidth: 2,
                                  ),
                                )
                              : Icon(
                                  hasCheckedIn
                                      ? Icons.logout_rounded
                                      : Icons.login_rounded,
                                  size: 18,
                                ),
                          label: Text(
                            hasCheckedIn
                                ? AppLang.t('check_out_btn')
                                : AppLang.t('check_in_btn'),
                          ),
                          style: AppDecor.iconButtonFilled(
                            background: hasCheckedIn
                                ? AppColors.danger
                                : AppColors.success,
                          ),
                        ),
                      ),
                    const SizedBox(height: 24),
                    Text(AppLang.t('task_statistics'), style: AppTextStyles.h2),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Expanded(
                          child: _buildTaskCard(AppLang.t('pending'),
                              _pendingCount.toString(), AppColors.warning),
                        ),
                        const SizedBox(width: 10),
                        Expanded(
                          child: _buildTaskCard(AppLang.t('in_progress'),
                              _inProgressCount.toString(), AppColors.accent),
                        ),
                        const SizedBox(width: 10),
                        Expanded(
                          child: _buildTaskCard(AppLang.t('completed'),
                              _completedCount.toString(), AppColors.success),
                        ),
                      ],
                    ),
                    const SizedBox(height: 26),
                    Text(AppLang.t('recent_tasks'), style: AppTextStyles.h2),
                    const SizedBox(height: 12),
                    _tasks.isEmpty
                        ? Container(
                            width: double.infinity,
                            padding: const EdgeInsets.all(30.0),
                            decoration: AppDecor.card(),
                            child: Column(
                              children: [
                                const Icon(Icons.inbox_outlined,
                                    size: 40, color: AppColors.textMuted),
                                const SizedBox(height: 10),
                                Text(AppLang.t('no_tasks'),
                                    style: AppTextStyles.bodyMuted),
                              ],
                            ),
                          )
                        : ListView.builder(
                            shrinkWrap: true,
                            physics: const NeverScrollableScrollPhysics(),
                            itemCount: _tasks.length > 3 ? 3 : _tasks.length,
                            itemBuilder: (context, index) {
                              var task = _tasks[index];
                              String status = task['status'] ?? 'pending';
                              String statusLabel = status == 'completed'
                                  ? AppLang.t('completed')
                                  : status == 'in_progress'
                                      ? AppLang.t('in_progress')
                                      : AppLang.t('pending');

                              return Container(
                                margin: const EdgeInsets.only(bottom: 10),
                                decoration: AppDecor.card(),
                                child: Material(
                                  color: Colors.transparent,
                                  borderRadius:
                                      BorderRadius.circular(AppRadius.lg),
                                  clipBehavior: Clip.antiAlias,
                                  child: InkWell(
                                    onTap: () async {
                                      final result = await Navigator.push(
                                        context,
                                        MaterialPageRoute(
                                          builder: (context) =>
                                              TaskDetailScreen(taskData: task),
                                        ),
                                      );
                                      if (result == true) _fetchDashboardData();
                                    },
                                    child: Padding(
                                      padding: const EdgeInsets.symmetric(
                                          horizontal: 16, vertical: 12),
                                      child: Row(
                                        children: [
                                          Container(
                                            width: 44,
                                            height: 44,
                                            decoration: BoxDecoration(
                                              color: AppColors.background,
                                              borderRadius:
                                                  BorderRadius.circular(
                                                      AppRadius.sm),
                                            ),
                                            child: const Icon(Icons.task_alt,
                                                color: AppColors.primary,
                                                size: 22),
                                          ),
                                          const SizedBox(width: 14),
                                          Expanded(
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                Text(
                                                  task['title'] ??
                                                      AppLang.t('no_title'),
                                                  style: AppTextStyles.h3,
                                                  maxLines: 1,
                                                  overflow:
                                                      TextOverflow.ellipsis,
                                                ),
                                                const SizedBox(height: 5),
                                                Row(
                                                  mainAxisSize:
                                                      MainAxisSize.min,
                                                  children: [
                                                    Text(
                                                      AppLang.t('supervisor'),
                                                      style: AppTextStyles
                                                          .label,
                                                    ),
                                                    Flexible(
                                                      child: Text(
                                                        task['supervisor_name'] ??
                                                            '',
                                                        style: AppTextStyles
                                                            .bodyMuted,
                                                        overflow: TextOverflow
                                                            .ellipsis,
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              ],
                                            ),
                                          ),
                                          const SizedBox(width: 8),
                                          StatusBadge(
                                            label: statusLabel,
                                            statusKey: status,
                                          ),
                                        ],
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
            ),
    );
  }

  Widget _buildSummaryCard({
    required String title,
    required String value,
    required IconData icon,
    required Color color,
  }) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: AppDecor.card(),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(title, style: AppTextStyles.label),
              const SizedBox(height: 8),
              Text(value,
                  style: TextStyle(
                      color: color, fontSize: 17, fontWeight: FontWeight.bold)),
            ],
          ),
          Container(
            padding: const EdgeInsets.all(11),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.10),
              borderRadius: BorderRadius.circular(AppRadius.sm),
            ),
            child: Icon(icon, color: color, size: 26),
          ),
        ],
      ),
    );
  }

  Widget _buildTaskCard(String title, String count, Color color) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: AppDecor.card(),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(title,
              style: AppTextStyles.label,
              maxLines: 1,
              overflow: TextOverflow.ellipsis),
          const SizedBox(height: 10),
          Text(count,
              style: TextStyle(
                  color: color, fontSize: 22, fontWeight: FontWeight.bold)),
        ],
      ),
    );
  }
}
