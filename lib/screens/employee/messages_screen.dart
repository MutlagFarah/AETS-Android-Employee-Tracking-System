import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../../config/api_config.dart';
import 'chat_screen.dart';
import '../../services/session.dart';

class MessagesScreen extends StatefulWidget {
  final Map<String, dynamic> user;
  const MessagesScreen({super.key, required this.user});

  @override
  State<MessagesScreen> createState() => _MessagesScreenState();
}

class _MessagesScreenState extends State<MessagesScreen> {
  final String _baseUrl = '${ApiConfig.baseUrl}/messages.php';
  
  List<Map<String, dynamic>> _conversations = [];
  bool _isLoading = true;
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _fetchConversations();
  }

  Future<void> _fetchConversations() async {
    final userId = widget.user['id'];
    if (userId == null) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _errorMessage = 'User ID not found, please log in again.';
        });
      }
      return;
    }

    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });
    
    final uri = Uri.parse('$_baseUrl?action=get_conversations&user_id=$userId');
    
    try {
      final response = await http.get(uri,
          headers: await Session.authHeaders(fallbackToken: widget.user['api_token']?.toString()));
      
      if (response.statusCode == 200) {
        // Check if the server returned an unexpected PHP error (HTML) instead of JSON
        if (response.body.trim().startsWith('<')) {
           setState(() => _errorMessage = 'Unexpected server error (not JSON). Check PHP code.');
           return;
        }

        final data = jsonDecode(response.body);
        if (data['status'] == 'success') {
          setState(() {
            _conversations = List<Map<String, dynamic>>.from(data['conversations']);
          });
        } else {
          setState(() => _errorMessage = data['message'] ?? 'Error fetching data');
        }
      } else {
        setState(() => _errorMessage = 'Server error: ${response.statusCode}');
      }
    } catch (e) {
      debugPrint('Real Error: $e');
      // Show the actual error to help with debugging
      setState(() => _errorMessage = 'Error details:\n$e');
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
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
              'Messages Inbox', 
              style: TextStyle(
                fontSize: 24, 
                fontWeight: FontWeight.bold,
                fontFamily: 'Cairo',
                color: Color(0xFF1E2A38) // Dark Blue theme color
              ), 
              textAlign: TextAlign.center
            ),
            const SizedBox(height: 20),
            
            Expanded(
              child: _isLoading 
                  ? const Center(child: CircularProgressIndicator(color: Color(0xFFF39C12))) // Gold theme color
                  : _errorMessage != null
                      ? Center(
                          child: SingleChildScrollView(
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                const Icon(Icons.error_outline, color: Colors.redAccent, size: 50),
                                const SizedBox(height: 10),
                                Text(
                                  _errorMessage!, 
                                  style: const TextStyle(color: Colors.redAccent, fontSize: 14, fontFamily: 'Cairo'), 
                                  textAlign: TextAlign.center
                                ),
                                const SizedBox(height: 15),
                                ElevatedButton(
                                  style: ElevatedButton.styleFrom(
                                    backgroundColor: const Color(0xFFF39C12), // Gold theme color
                                    foregroundColor: Colors.white,
                                    shape: RoundedRectangleBorder(
                                      borderRadius: BorderRadius.circular(8)
                                    )
                                  ),
                                  onPressed: _fetchConversations,
                                  child: const Text(
                                    'Retry', 
                                    style: TextStyle(fontFamily: 'Cairo', fontWeight: FontWeight.bold)
                                  ),
                                )
                              ],
                            ),
                          ),
                        )
                      : _conversations.isEmpty
                          ? const Center(
                              child: Text(
                                'No contacts available right now',
                                style: TextStyle(fontFamily: 'Cairo', fontSize: 16, color: Colors.grey)
                              )
                            )
                          : RefreshIndicator(
                              color: const Color(0xFFF39C12),
                              onRefresh: _fetchConversations,
                              child: ListView.builder(
                                itemCount: _conversations.length,
                                itemBuilder: (_, i) {
                                  final convo = _conversations[i];
                                  final bool hasUnread = convo['unread_count'] > 0;
                                  
                                  return Card(
                                    elevation: hasUnread ? 3 : 1,
                                    margin: const EdgeInsets.symmetric(vertical: 6),
                                    shape: RoundedRectangleBorder(
                                      borderRadius: BorderRadius.circular(12),
                                    ),
                                    child: ListTile(
                                      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                                      leading: CircleAvatar(
                                        backgroundColor: hasUnread ? const Color(0xFF1E2A38) : Colors.grey.shade200,
                                        child: Text(
                                          convo['contact_name'].toString().substring(0, 1).toUpperCase(), 
                                          style: TextStyle(
                                            fontWeight: FontWeight.bold, 
                                            fontFamily: 'Cairo',
                                            color: hasUnread ? Colors.white : Colors.grey.shade600
                                          )
                                        )
                                      ),
                                      title: Text(
                                        convo['contact_name'], 
                                        style: TextStyle(
                                          fontWeight: hasUnread ? FontWeight.bold : FontWeight.normal,
                                          fontFamily: 'Cairo',
                                          color: const Color(0xFF1E2A38)
                                        )
                                      ),
                                      subtitle: Text(
                                        convo['last_message'],
                                        maxLines: 1,
                                        overflow: TextOverflow.ellipsis,
                                        style: TextStyle(
                                          fontFamily: 'Cairo',
                                          color: hasUnread ? Colors.black87 : Colors.grey.shade600,
                                        ),
                                      ),
                                      trailing: Column(
                                        mainAxisAlignment: MainAxisAlignment.center,
                                        crossAxisAlignment: CrossAxisAlignment.end,
                                        children: [
                                          Text(
                                            convo['time'] ?? '', 
                                            style: const TextStyle(fontSize: 12, color: Colors.grey, fontFamily: 'Cairo')
                                          ),
                                          if (hasUnread)
                                            const Padding(
                                              padding: EdgeInsets.only(top: 4),
                                              child: Icon(Icons.mark_chat_unread, color: Color(0xFFF39C12), size: 16),
                                            ),
                                        ],
                                      ),
                                      onTap: () {
                                        Navigator.push(
                                          context,
                                          MaterialPageRoute(
                                            builder: (_) => ChatScreen(
                                              user: widget.user,
                                              contact: convo,
                                            ),
                                          ),
                                        ).then((_) => _fetchConversations());
                                      },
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