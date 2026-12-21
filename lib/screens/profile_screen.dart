import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../services/app_lang.dart';
import '../theme/app_theme.dart';

/// شاشة الملف الشخصي - تجلب بياناتها بنفسها (ما تحتاج تمريرها من شاشة ثانية)
class ProfileScreen extends StatefulWidget {
  const ProfileScreen({super.key});

  @override
  State<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> {
  Map<String, String> _userData = {'name': '', 'email': '', 'branch': ''};
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _loadUser();
  }

  Future<void> _loadUser() async {
    final data = await ApiService.getSavedUser();
    if (mounted) {
      setState(() {
        _userData = data;
        _loading = false;
      });
    }
  }

  Widget _infoRow({
    required IconData icon,
    required String label,
    required String value,
    bool showDivider = true,
  }) {
    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.symmetric(vertical: 6),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              Container(
                padding: const EdgeInsets.all(9),
                decoration: BoxDecoration(
                  color: AppColors.accent.withValues(alpha: 0.10),
                  borderRadius: BorderRadius.circular(AppRadius.sm),
                ),
                child: Icon(icon, color: AppColors.accent, size: 20),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(label, style: AppTextStyles.label),
                    const SizedBox(height: 3),
                    Text(
                      value.isNotEmpty ? value : '-',
                      style: AppTextStyles.h3,
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
        if (showDivider) const Divider(height: 20, color: AppColors.divider),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppDecor.appBar(title: AppLang.t('profile')),
      backgroundColor: AppColors.background,
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(20.0),
              child: Column(
                children: [
                  const SizedBox(height: 12),
                  Center(
                    child: Container(
                      padding: const EdgeInsets.all(4),
                      decoration: BoxDecoration(
                        shape: BoxShape.circle,
                        border: Border.all(
                          color: AppColors.accent.withValues(alpha: 0.25),
                          width: 3,
                        ),
                      ),
                      child: CircleAvatar(
                        radius: 46,
                        backgroundColor: AppColors.primary,
                        child: Text(
                          _userData['name']!.isNotEmpty
                              ? _userData['name']!.substring(0, 1).toUpperCase()
                              : 'E',
                          style: const TextStyle(
                            fontSize: 36,
                            color: Colors.white,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(height: 18),
                  Text(
                    _userData['name']!.isNotEmpty ? _userData['name']! : '-',
                    style: AppTextStyles.h1,
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 6),
                  Container(
                    padding:
                        const EdgeInsets.symmetric(horizontal: 12, vertical: 5),
                    decoration: BoxDecoration(
                      color: AppColors.success.withValues(alpha: 0.10),
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Text(
                      AppLang.t('active_employee'),
                      style: const TextStyle(
                        fontSize: 12.5,
                        color: AppColors.success,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                  ),
                  const SizedBox(height: 28),
                  Container(
                    width: double.infinity,
                    padding:
                        const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                    decoration: AppDecor.card(),
                    child: Column(
                      children: [
                        _infoRow(
                          icon: Icons.email_outlined,
                          label: AppLang.t('email'),
                          value: _userData['email']!,
                        ),
                        _infoRow(
                          icon: Icons.location_on_outlined,
                          label: AppLang.t('branch_location'),
                          value: _userData['branch']!,
                          showDivider: false,
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
    );
  }
}
