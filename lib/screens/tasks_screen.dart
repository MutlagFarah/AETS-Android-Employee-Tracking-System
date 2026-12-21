import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../services/app_lang.dart';
import '../theme/app_theme.dart';
import 'task_detail_screen.dart';

class TasksScreen extends StatefulWidget {
  const TasksScreen({super.key});

  @override
  State<TasksScreen> createState() => _TasksScreenState();
}

class _TasksScreenState extends State<TasksScreen> {
  List<dynamic> _tasks = [];
  bool _isLoading = true;
  String _errorMessage = '';

  @override
  void initState() {
    super.initState();
    _fetchTasks();
  }

  Future<void> _fetchTasks() async {
    setState(() {
      _isLoading = true;
      _errorMessage = '';
    });

    try {
      final data = await ApiService.getTasks();
      if (data['status'] == 'success') {
        setState(() {
          _tasks = data['data'] ?? [];
        });
      } else {
        setState(() {
          _errorMessage = data['message'] ?? AppLang.t('failed');
        });
      }
    } catch (e) {
      setState(() {
        _errorMessage = '${AppLang.t('error_prefix')}$e';
      });
    } finally {
      if (mounted) {
        setState(() {
          _isLoading = false;
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppDecor.appBar(
        title: AppLang.t('tasks'),
        centerTitle: false,
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchTasks),
        ],
      ),
      backgroundColor: AppColors.background,
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _errorMessage.isNotEmpty
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(16.0),
                    child: Text(
                      _errorMessage,
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                          color: AppColors.danger, fontSize: 15),
                    ),
                  ),
                )
              : _tasks.isEmpty
                  ? RefreshIndicator(
                      onRefresh: _fetchTasks,
                      child: ListView(
                        padding: const EdgeInsets.all(16),
                        children: [
                          const SizedBox(height: 90),
                          Icon(Icons.inbox_outlined,
                              size: 48, color: AppColors.textMuted),
                          const SizedBox(height: 12),
                          Center(
                            child: Text(
                              AppLang.t('no_tasks'),
                              style: AppTextStyles.bodyMuted,
                            ),
                          ),
                        ],
                      ),
                    )
                  : RefreshIndicator(
                      onRefresh: _fetchTasks,
                      child: ListView.builder(
                        itemCount: _tasks.length,
                        padding: const EdgeInsets.all(14),
                        itemBuilder: (context, index) {
                          var task = _tasks[index];
                          String status = (task['status'] ?? 'pending')
                              .toString()
                              .toLowerCase();

                          return Container(
                            margin: const EdgeInsets.only(bottom: 12),
                            decoration: AppDecor.card(),
                            child: Material(
                              color: Colors.transparent,
                              borderRadius: BorderRadius.circular(AppRadius.lg),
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
                                  if (result == true) {
                                    _fetchTasks();
                                  }
                                },
                                child: Padding(
                                  padding: const EdgeInsets.all(16),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Row(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          Expanded(
                                            child: Text(
                                              task['title'] ??
                                                  AppLang.t('no_title'),
                                              style: AppTextStyles.h3,
                                            ),
                                          ),
                                          const SizedBox(width: 8),
                                          StatusBadge(
                                            label: AppLang.t(status),
                                            statusKey: status,
                                          ),
                                        ],
                                      ),
                                      const SizedBox(height: 8),
                                      Text(
                                        task['description'] ?? '',
                                        maxLines: 2,
                                        overflow: TextOverflow.ellipsis,
                                        style: AppTextStyles.bodyMuted,
                                      ),
                                      const SizedBox(height: 12),
                                      Row(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          Icon(Icons.person_outline,
                                              size: 15,
                                              color: AppColors.textSecondary),
                                          const SizedBox(width: 5),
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
                              ),
                            ),
                          );
                        },
                      ),
                    ),
    );
  }
}
