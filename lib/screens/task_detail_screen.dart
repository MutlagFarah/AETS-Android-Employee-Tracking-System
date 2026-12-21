import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../services/app_lang.dart';
import '../theme/app_theme.dart';

class TaskDetailScreen extends StatefulWidget {
  final dynamic taskData;

  const TaskDetailScreen({super.key, required this.taskData});

  @override
  _TaskDetailScreenState createState() => _TaskDetailScreenState();
}

class _TaskDetailScreenState extends State<TaskDetailScreen> {
  late String _status;
  final TextEditingController _reportController = TextEditingController();
  bool _isSaving = false;
  String _errorMessage = '';

  final List<String> _statusOptions = ['pending', 'in_progress', 'completed'];

  @override
  void initState() {
    super.initState();
    _status = widget.taskData['status'] ?? 'pending';
    _reportController.text = widget.taskData['worker_report'] ?? '';
  }

  @override
  void dispose() {
    _reportController.dispose();
    super.dispose();
  }

  Future<void> _saveChanges() async {
    setState(() {
      _isSaving = true;
      _errorMessage = '';
    });

    try {
      final taskId = widget.taskData['id'] ?? widget.taskData['task_id'];
      final result = await ApiService.updateTask(
        taskId: taskId is int ? taskId : int.parse(taskId.toString()),
        status: _status,
        workerReport: _reportController.text,
      );

      if (result['status'] == 'success' || result['success'] == true) {
        if (mounted) {
          Navigator.pop(context, true);
        }
      } else {
        setState(() {
          _errorMessage = result['message'] ?? AppLang.t('failed');
        });
      }
    } catch (e) {
      setState(() {
        _errorMessage = '${AppLang.t('error_prefix')}$e';
      });
    } finally {
      if (mounted) {
        setState(() {
          _isSaving = false;
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final task = widget.taskData;

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppDecor.appBar(
        title: AppLang.t('task_details'),
        centerTitle: false,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // كرت معلومات المهمة الأساسية
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(18),
              decoration: AppDecor.card(),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Expanded(
                        child: Text(
                          task['title'] ?? AppLang.t('no_title'),
                          style: AppTextStyles.h1,
                        ),
                      ),
                      const SizedBox(width: 10),
                      StatusBadge(
                        label: AppLang.t(_status),
                        statusKey: _status,
                      ),
                    ],
                  ),
                  const SizedBox(height: 10),
                  Text(
                    task['description'] ?? '',
                    style: AppTextStyles.body,
                  ),
                  const SizedBox(height: 14),
                  const Divider(height: 1, color: AppColors.divider),
                  const SizedBox(height: 12),
                  Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(Icons.person_outline,
                          size: 17, color: AppColors.textSecondary),
                      const SizedBox(width: 6),
                      Text(
                        AppLang.t('supervisor'),
                        style: AppTextStyles.label,
                      ),
                      Text(
                        task['supervisor_name'] ?? '',
                        style: AppTextStyles.bodyMuted,
                      ),
                    ],
                  ),
                ],
              ),
            ),

            const SizedBox(height: 20),
            Text(
              AppLang.t('task_status_label'),
              style: AppTextStyles.h3,
            ),
            const SizedBox(height: 10),
            Container(
              decoration: AppDecor.card(),
              padding: const EdgeInsets.symmetric(horizontal: 4),
              child: DropdownButtonFormField<String>(
                initialValue: _status,
                icon: const Icon(Icons.keyboard_arrow_down_rounded,
                    color: AppColors.textSecondary),
                items: _statusOptions
                    .map((s) => DropdownMenuItem(
                          value: s,
                          child: Text(AppLang.t(s), style: AppTextStyles.body),
                        ))
                    .toList(),
                onChanged: (value) {
                  if (value != null) {
                    setState(() {
                      _status = value;
                    });
                  }
                },
                decoration: const InputDecoration(
                  border: InputBorder.none,
                  contentPadding:
                      EdgeInsets.symmetric(horizontal: 14, vertical: 12),
                ),
              ),
            ),

            const SizedBox(height: 20),
            Text(
              AppLang.t('worker_report_label'),
              style: AppTextStyles.h3,
            ),
            const SizedBox(height: 10),
            TextField(
              controller: _reportController,
              maxLines: 5,
              style: AppTextStyles.body,
              decoration: AppDecor.input(
                label: '',
                hint: AppLang.t('report_hint'),
              ).copyWith(labelText: null, filled: true),
            ),

            if (_errorMessage.isNotEmpty) ...[
              const SizedBox(height: 14),
              Container(
                width: double.infinity,
                padding:
                    const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                decoration: BoxDecoration(
                  color: AppColors.danger.withValues(alpha: 0.08),
                  borderRadius: BorderRadius.circular(AppRadius.sm),
                ),
                child: Text(
                  _errorMessage,
                  style:
                      const TextStyle(color: AppColors.danger, fontSize: 13.5),
                ),
              ),
            ],

            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveChanges,
                style: AppDecor.primaryButton(),
                child: _isSaving
                    ? const SizedBox(
                        height: 20,
                        width: 20,
                        child: CircularProgressIndicator(
                          color: Colors.white,
                          strokeWidth: 2,
                        ),
                      )
                    : Text(AppLang.t('save_changes')),
              ),
            ),
            const SizedBox(height: 12),
          ],
        ),
      ),
    );
  }
}
