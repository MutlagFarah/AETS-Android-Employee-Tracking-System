import 'package:flutter/material.dart';

class SupervisorHomeScreen extends StatelessWidget {
  final Map<String, dynamic> user;
  const SupervisorHomeScreen({super.key, required this.user});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('مرحباً ${user['name']}')),
      body: const Center(child: Text('لوحة تحكم المشرف - قيد التطوير')),
    );
  }
}