import 'package:employee_tracker/login_screen.dart';
import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'attendance_screen.dart';
import 'tasks_screen.dart';
import 'messages_screen.dart';

class EmployeeHomeScreen extends StatefulWidget {
  final Map<String, dynamic> user;
  const EmployeeHomeScreen({super.key, required this.user});

  @override
  State<EmployeeHomeScreen> createState() => _EmployeeHomeScreenState();
}

class _EmployeeHomeScreenState extends State<EmployeeHomeScreen> {
  int _currentIndex = 0;
  late final List<Widget> _tabs;

  @override
  void initState() {
    super.initState();
    _tabs = [
      AttendanceScreen(user: widget.user),
      TasksScreen(user: widget.user),
      MessagesScreen(user: widget.user),
    ];
  }

  // Logout function: Clears saved data and redirects to login
  Future<void> _logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear(); // Clear all session data
    
    if (!mounted) return;
    
    // Safely navigate back to the Login Screen
    Navigator.pushReplacement(
      context,
      MaterialPageRoute(builder: (_) => const LoginScreen()),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Directionality(
      textDirection: TextDirection.ltr, // Lock to Left-to-Right for English
      child: Scaffold(
        backgroundColor: Colors.grey[100], 
        
        appBar: AppBar(
          backgroundColor: const Color(0xFF1E2A38), 
          elevation: 0,
          title: Row(
            children: [
              const Icon(Icons.engineering, color: Color(0xFFF39C12), size: 28),
              const SizedBox(width: 12),
              Expanded(
                child: Text(
                  'Welcome, ${widget.user['name'] ?? ''}',
                  style: const TextStyle(
                    fontFamily: 'Cairo',
                    fontWeight: FontWeight.bold,
                    fontSize: 18,
                    color: Colors.white,
                  ),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
          ),
          actions: [
            // Logout Button
            IconButton(
              icon: const Icon(Icons.logout, color: Colors.redAccent, size: 26),
              tooltip: 'Logout',
              onPressed: _logout,
            ),
          ],
        ),
        
        body: IndexedStack(index: _currentIndex, children: _tabs),
        
        bottomNavigationBar: Container(
          decoration: BoxDecoration(
            boxShadow: [
              BoxShadow(
                color: Colors.black.withOpacity(0.15),
                blurRadius: 10,
                offset: const Offset(0, -3),
              ),
            ],
          ),
          child: BottomNavigationBar(
            currentIndex: _currentIndex,
            onTap: (i) => setState(() => _currentIndex = i),
            backgroundColor: const Color(0xFF1E2A38), 
            selectedItemColor: const Color(0xFFF39C12), 
            unselectedItemColor: Colors.white54, 
            type: BottomNavigationBarType.fixed,
            selectedLabelStyle: const TextStyle(
              fontFamily: 'Cairo',
              fontWeight: FontWeight.bold,
              fontSize: 14,
            ),
            unselectedLabelStyle: const TextStyle(
              fontFamily: 'Cairo',
              fontSize: 12,
            ),
            items: const [
              BottomNavigationBarItem(
                icon: Icon(Icons.fingerprint, size: 26), 
                label: 'Attendance'
              ),
              BottomNavigationBarItem(
                icon: Icon(Icons.assignment_outlined, size: 26), 
                activeIcon: Icon(Icons.assignment, size: 26), 
                label: 'Tasks'
              ),
              BottomNavigationBarItem(
                icon: Icon(Icons.message_outlined, size: 26), 
                activeIcon: Icon(Icons.message, size: 26),
                label: 'Messages'
              ),
            ],
          ),
        ),
      ),
    );
  }
}