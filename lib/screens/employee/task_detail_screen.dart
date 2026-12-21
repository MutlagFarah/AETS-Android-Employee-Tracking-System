import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../../config/api_config.dart';
import '../../services/session.dart';

class TaskDetailScreen extends StatefulWidget {
  final Map<String, dynamic> task;
  final Map<String, dynamic> user;
  const TaskDetailScreen({super.key, required this.task, required this.user});

  @override
  State<TaskDetailScreen> createState() => _TaskDetailScreenState();
}

class _TaskDetailScreenState extends State<TaskDetailScreen> {
  final String _baseUrl = '${ApiConfig.baseUrl}/tasks.php';
  
  late String _dbStatus;
  final _reportController = TextEditingController();
  bool _isSaving = false;

  @override
  void initState() {
    super.initState();
    _dbStatus = widget.task['status'] ?? 'pending';
    _reportController.text = widget.task['worker_report'] ?? '';
  }

  // Update mapping to match English UI labels
  String _mapStatusToDb(String uiLabel) {
    switch (uiLabel) {
      case 'Pending': return 'pending';
      case 'In Progress': return 'in_progress';
      case 'Completed': return 'completed';
      case 'Issue': return 'issue';
      default: return 'pending';
    }
  }

  String _mapStatusToUI(String dbStatus) {
    switch (dbStatus) {
      case 'pending': return 'Pending';
      case 'in_progress': return 'In Progress';
      case 'completed': return 'Completed';
      case 'issue': return 'Issue';
      default: return 'Pending';
    }
  }

  Future<void> _save() async {
    setState(() => _isSaving = true);
    
    final userId = widget.user['id'];
    final uri = Uri.parse('$_baseUrl?action=update_task&user_id=$userId');
    
    try {
      final response = await http.post(
        uri,
        headers: await Session.authHeaders(fallbackToken: widget.user['api_token']?.toString()),
        body: jsonEncode({
          'task_id': widget.task['id'],
          'status': _dbStatus,
          'worker_report': _reportController.text.trim(),
        }),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['status'] == 'success') {
          if (!mounted) return;
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Report submitted successfully', style: TextStyle(fontFamily: 'Cairo')), 
              backgroundColor: Colors.green
            ),
          );
          Navigator.pop(context); // Go back after saving
        } else {
          _showMessage(data['message'] ?? 'Failed to save');
        }
      } else {
         _showMessage('Server error: ${response.statusCode}');
      }
    } catch (e) {
      debugPrint('Error saving task: $e');
      _showMessage('Connection error: Check your internet or URL');
    } finally {
      if (mounted) {
        setState(() => _isSaving = false);
      }
    }
  }

  void _showMessage(String msg) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(msg, style: const TextStyle(fontFamily: 'Cairo')))
    );
  }

  @override
  Widget build(BuildContext context) {
    return Directionality(
      textDirection: TextDirection.ltr, // Lock direction to Left-to-Right
      child: Scaffold(
        backgroundColor: Colors.grey[100], // Match Home Screen background
        appBar: AppBar(
          title: const Text(
            'Task Details',
            style: TextStyle(fontFamily: 'Cairo', fontWeight: FontWeight.bold),
          ),
          backgroundColor: const Color(0xFF1E2A38), // Dark Blue theme
          foregroundColor: Colors.white,
          elevation: 0,
        ),
        body: SingleChildScrollView(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Task Title
              Text(
                widget.task['title'], 
                style: const TextStyle(
                  fontSize: 22, 
                  fontWeight: FontWeight.bold,
                  fontFamily: 'Cairo',
                  color: Color(0xFF1E2A38)
                )
              ),
              const SizedBox(height: 15),
              
              // Description Box
              Container(
                padding: const EdgeInsets.all(16),
                width: double.infinity,
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.05),
                      blurRadius: 5,
                      offset: const Offset(0, 2),
                    ),
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Row(
                      children: [
                        Icon(Icons.description_outlined, color: Color(0xFFF39C12), size: 20),
                        SizedBox(width: 8),
                        Text(
                          'Description:', 
                          style: TextStyle(
                            fontWeight: FontWeight.bold, 
                            color: Color(0xFF1E2A38),
                            fontFamily: 'Cairo',
                            fontSize: 16
                          )
                        ),
                      ],
                    ),
                    const Divider(),
                    const SizedBox(height: 5),
                    Text(
                      widget.task['description']?.isEmpty ?? true 
                          ? 'No description available for this task.' 
                          : widget.task['description'], 
                      style: const TextStyle(fontSize: 16, height: 1.5)
                    ),
                  ],
                ),
              ),
              
              const SizedBox(height: 25),
              const Text(
                'Update Task Status:', 
                style: TextStyle(
                  fontWeight: FontWeight.bold, 
                  fontSize: 16, 
                  fontFamily: 'Cairo',
                  color: Color(0xFF1E2A38)
                )
              ),
              const SizedBox(height: 8),
              
              // Status Dropdown
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                decoration: BoxDecoration(
                  border: Border.all(color: Colors.grey.shade300),
                  borderRadius: BorderRadius.circular(12),
                  color: Colors.white,
                ),
                child: DropdownButtonHideUnderline(
                  child: DropdownButton<String>(
                    value: _mapStatusToUI(_dbStatus),
                    isExpanded: true,
                    icon: const Icon(Icons.arrow_drop_down_circle, color: Color(0xFFF39C12)),
                    items: ['Pending', 'In Progress', 'Completed', 'Issue'].map((s) {
                      return DropdownMenuItem(
                        value: s, 
                        child: Text(s, style: const TextStyle(fontSize: 16, fontFamily: 'Cairo'))
                      );
                    }).toList(),
                    onChanged: (val) {
                      setState(() {
                        _dbStatus = _mapStatusToDb(val!);
                      });
                    },
                  ),
                ),
              ),
              
              const SizedBox(height: 25),
              const Text(
                'Completion Report (Visible to Supervisor):', 
                style: TextStyle(
                  fontWeight: FontWeight.bold, 
                  fontSize: 16,
                  fontFamily: 'Cairo',
                  color: Color(0xFF1E2A38)
                )
              ),
              const SizedBox(height: 8),
              
              // Report TextField
              TextField(
                controller: _reportController,
                maxLines: 5,
                style: const TextStyle(fontFamily: 'Cairo'),
                decoration: InputDecoration(
                  hintText: 'Write your report on work progress or issues...',
                  hintStyle: TextStyle(color: Colors.grey.shade500),
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                    borderSide: BorderSide(color: Colors.grey.shade300)
                  ),
                  enabledBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                    borderSide: BorderSide(color: Colors.grey.shade300)
                  ),
                  focusedBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                    borderSide: const BorderSide(color: Color(0xFFF39C12), width: 2)
                  ),
                  filled: true,
                  fillColor: Colors.white,
                ),
              ),
              
              const SizedBox(height: 30),
              
              // Submit Button
              ElevatedButton.icon(
                onPressed: _isSaving ? null : _save,
                icon: _isSaving 
                    ? const SizedBox(
                        width: 20, 
                        height: 20, 
                        child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2)
                      )
                    : const Icon(Icons.send, size: 20),
                label: Text(
                  _isSaving ? 'Submitting...' : 'Submit Report & Save',
                  style: const TextStyle(
                    fontSize: 18, 
                    fontWeight: FontWeight.bold,
                    fontFamily: 'Cairo'
                  ),
                ),
                style: ElevatedButton.styleFrom(
                  minimumSize: const Size.fromHeight(55),
                  backgroundColor: const Color(0xFFF39C12), // Gold theme color
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12)
                  ),
                  elevation: 2,
                ),
              ),
              const SizedBox(height: 20), // Bottom padding
            ],
          ),
        ),
      ),
    );
  }

  @override
  void dispose() {
    _reportController.dispose();
    super.dispose();
  }
}