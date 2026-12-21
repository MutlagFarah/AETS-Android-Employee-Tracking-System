import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../services/app_lang.dart';
import '../theme/app_theme.dart';
import 'messages_screen.dart';

class ContactsScreen extends StatefulWidget {
  const ContactsScreen({super.key});

  @override
  State<ContactsScreen> createState() => _ContactsScreenState();
}

class _ContactsScreenState extends State<ContactsScreen> {
  List<dynamic> _contacts = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchContacts();
  }

  Future<void> _fetchContacts() async {
    setState(() => _isLoading = true);
    try {
      final result = await ApiService.getContacts();
      if (result['status'] == 'success') {
        setState(() {
          _contacts = result['data'] ?? [];
        });
      }
    } catch (e) {
      // التعامل مع الخطأ
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppDecor.appBar(title: AppLang.t('messages')),
      backgroundColor: AppColors.background,
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _contacts.isEmpty
              ? Center(
                  child: Text(
                    AppLang.t('no_contacts'),
                    style: AppTextStyles.bodyMuted,
                  ),
                )
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _contacts.length,
                  itemBuilder: (context, index) {
                    var contact = _contacts[index];
                    String name = contact['name'] ?? '';
                    String role = contact['role'] ?? 'employee';
                    int receiverId = contact['id'];

                    String roleText = role == 'admin'
                        ? 'مدير (Admin)'
                        : (role == 'supervisor'
                            ? 'مشرف (Supervisor)'
                            : 'موظف (Employee)');

                    IconData roleIcon = role == 'admin'
                        ? Icons.admin_panel_settings_rounded
                        : (role == 'supervisor'
                            ? Icons.supervisor_account_rounded
                            : Icons.person_rounded);

                    return Card(
                      margin: const EdgeInsets.only(bottom: 10),
                      elevation: 0,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(AppRadius.md),
                        side: BorderSide(
                            color: AppColors.border.withValues(alpha: 0.7)),
                      ),
                      child: ListTile(
                        contentPadding: const EdgeInsets.symmetric(
                            horizontal: 16, vertical: 8),
                        leading: CircleAvatar(
                          backgroundColor:
                              AppColors.accent.withValues(alpha: 0.1),
                          child: Icon(roleIcon, color: AppColors.accent),
                        ),
                        title: Text(
                          name,
                          style: const TextStyle(
                            fontWeight: FontWeight.bold,
                            color: AppColors.textPrimary,
                          ),
                        ),
                        subtitle: Text(
                          roleText,
                          style: const TextStyle(
                              color: AppColors.textMuted, fontSize: 12),
                        ),
                        trailing: const Icon(
                            Icons.arrow_forward_ios_rounded,
                            size: 16,
                            color: AppColors.textMuted),
                        onTap: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (context) => MessagesScreen(
                                receiverId: receiverId,
                                receiverName: name,
                              ),
                            ),
                          );
                        },
                      ),
                    );
                  },
                ),
    );
  }
}
