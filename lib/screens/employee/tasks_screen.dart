import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../../config/api_config.dart';
import 'task_detail_screen.dart';
import '../../services/session.dart';

class TasksScreen extends StatefulWidget {
  final Map<String, dynamic> user;
  const TasksScreen({super.key, required this.user});

  @override
  State<TasksScreen> createState() => _TasksScreenState();
}

class _TasksScreenState extends State<TasksScreen> {
  final String _baseUrl = '${ApiConfig.baseUrl}/tasks.php';
  
  String _filter = 'All';
  List<Map<String, dynamic>> _tasks = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchTasks();
  }

  Future<void> _fetchTasks() async {
    setState(() => _isLoading = true);
    final userId = widget.user['id'];
    final uri = Uri.parse('$_baseUrl?action=get_tasks&user_id=$userId');
    
    try {
      final response = await http.get(uri,
          headers: await Session.authHeaders(fallbackToken: widget.user['api_token']?.toString()));
      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['status'] == 'success') {
          if (mounted) {
            setState(() {
              _tasks = List<Map<String, dynamic>>.from(data['tasks']);
            });
          }
        } else {
          _showMessage(data['message'] ?? 'Failed to fetch tasks');
        }
      } else {
        _showMessage('Server error: ${response.statusCode}');
      }
    } catch (e) {
      debugPrint('Error fetching tasks: $e');
      _showMessage('Connection error: Check your internet or URL');
    } finally {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  void _showMessage(String msg) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(msg, style: const TextStyle(fontFamily: 'Cairo')))
    );
  }

  // Helper method to translate DB status to English UI
  String _getEnglishStatus(String dbStatus) {
    switch (dbStatus) {
      case 'pending': return 'Pending';
      case 'in_progress': return 'In Progress';
      case 'completed': return 'Completed';
      case 'issue': return 'Issue';
      default: return 'Unknown';
    }
  }

  // Helper method to assign a specific color for each task status
  Color _getStatusColor(String dbStatus) {
    switch (dbStatus) {
      case 'pending': return Colors.grey.shade600;
      case 'in_progress': return Colors.blue;
      case 'completed': return Colors.green;
      case 'issue': return Colors.redAccent;
      default: return Colors.grey;
    }
  }

  List<Map<String, dynamic>> get filteredTasks {
    if (_filter == 'All') return _tasks;
    
    String targetDbStatus = '';
    switch (_filter) {
      case 'Pending': targetDbStatus = 'pending'; break;
      case 'In Progress': targetDbStatus = 'in_progress'; break;
      case 'Completed': targetDbStatus = 'completed'; break;
      case 'Issue': targetDbStatus = 'issue'; break;
    }
    return _tasks.where((t) => t['status'] == targetDbStatus).toList();
  }

  @override
  Widget build(BuildContext context) {
    return Directionality(
      textDirection: TextDirection.ltr, // Lock direction to Left-to-Right
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const Text(
              'My Tasks', 
              style: TextStyle(
                fontSize: 24, 
                fontWeight: FontWeight.bold,
                fontFamily: 'Cairo',
                color: Color(0xFF1E2A38) // Dark Blue theme color
              ), 
              textAlign: TextAlign.center
            ),
            const SizedBox(height: 15),
            
            // Filter Chips (Redesigned)
            SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: ['All', 'Pending', 'In Progress', 'Completed', 'Issue'].map((label) {
                  final selected = _filter == label;
                  return Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 4),
                    child: ChoiceChip(
                      label: Text(
                        label,
                        style: TextStyle(
                          fontFamily: 'Cairo',
                          fontWeight: selected ? FontWeight.bold : FontWeight.normal,
                          color: selected ? Colors.white : const Color(0xFF1E2A38),
                        ),
                      ),
                      selected: selected,
                      onSelected: (_) => setState(() => _filter = label),
                      selectedColor: const Color(0xFFF39C12), // Gold theme color
                      backgroundColor: Colors.white,
                      side: BorderSide(
                        color: selected ? const Color(0xFFF39C12) : Colors.grey.shade300
                      ),
                    ),
                  );
                }).toList(),
              ),
            ),
            const SizedBox(height: 15),
            
            // Tasks List View
            Expanded(
              child: _isLoading 
                  ? const Center(child: CircularProgressIndicator(color: Color(0xFFF39C12)))
                  : filteredTasks.isEmpty 
                      ? const Center(
                          child: Text(
                            'No tasks available',
                            style: TextStyle(fontFamily: 'Cairo', fontSize: 16, color: Colors.grey)
                          )
                        )
                      : RefreshIndicator(
                          color: const Color(0xFFF39C12),
                          onRefresh: _fetchTasks,
                          child: ListView.builder(
                            itemCount: filteredTasks.length,
                            itemBuilder: (_, i) {
                              final task = filteredTasks[i];
                              final statusEn = _getEnglishStatus(task['status']);
                              final statusColor = _getStatusColor(task['status']);
                              final dateStr = task['created_at'].toString().substring(0, 10);
                              
                              return Card(
                                elevation: 2,
                                margin: const EdgeInsets.symmetric(vertical: 8),
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: InkWell(
                                  borderRadius: BorderRadius.circular(12),
                                  onTap: () {
                                    Navigator.push(
                                      context,
                                      MaterialPageRoute(
                                        builder: (_) => TaskDetailScreen(task: task, user: widget.user)
                                      ),
                                    ).then((_) => _fetchTasks());
                                  },
                                  child: Container(
                                    decoration: BoxDecoration(
                                      // Colored border on the left side indicating task status
                                      border: Border(
                                        left: BorderSide(color: statusColor, width: 5)
                                      ),
                                      borderRadius: const BorderRadius.horizontal(left: Radius.circular(5)),
                                    ),
                                    child: Padding(
                                      padding: const EdgeInsets.all(16.0),
                                      child: Row(
                                        children: [
                                          Expanded(
                                            child: Column(
                                              crossAxisAlignment: CrossAxisAlignment.start,
                                              children: [
                                                Text(
                                                  task['title'], 
                                                  style: const TextStyle(
                                                    fontWeight: FontWeight.bold,
                                                    fontSize: 16,
                                                    fontFamily: 'Cairo',
                                                    color: Color(0xFF1E2A38)
                                                  )
                                                ),
                                                const SizedBox(height: 8),
                                                Row(
                                                  children: [
                                                    Icon(Icons.calendar_today, size: 14, color: Colors.grey.shade600),
                                                    const SizedBox(width: 6),
                                                    Text(
                                                      'Added: $dateStr',
                                                      style: TextStyle(
                                                        color: Colors.grey.shade600,
                                                        fontSize: 13,
                                                        fontFamily: 'Cairo'
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(height: 4),
                                                Row(
                                                  children: [
                                                    Icon(Icons.info_outline, size: 14, color: statusColor),
                                                    const SizedBox(width: 6),
                                                    Text(
                                                      'Status: $statusEn',
                                                      style: TextStyle(
                                                        color: statusColor,
                                                        fontWeight: FontWeight.bold,
                                                        fontSize: 13,
                                                        fontFamily: 'Cairo'
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              ],
                                            ),
                                          ),
                                          const Icon(Icons.arrow_forward_ios, size: 16, color: Colors.grey),
                                        ],
                                      ),
                                    ),
                                  ),
                                ),
                              );
                            },
                          ),
                        ),
            ),
          ],
        ),
      ),
    );
  }
}