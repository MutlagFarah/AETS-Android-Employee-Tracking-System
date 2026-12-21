import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../../config/api_config.dart';
import '../../services/session.dart';

class ChatScreen extends StatefulWidget {
  final Map<String, dynamic> user;
  final Map<String, dynamic> contact;
  const ChatScreen({super.key, required this.user, required this.contact});

  @override
  State<ChatScreen> createState() => _ChatScreenState();
}

class _ChatScreenState extends State<ChatScreen> {
  final String _baseUrl = '${ApiConfig.baseUrl}/messages.php';
  
  final _messageController = TextEditingController();
  final ScrollController _scrollController = ScrollController();
  
  List<Map<String, dynamic>> _messages = [];
  bool _isLoading = true;
  bool _isSending = false;

  @override
  void initState() {
    super.initState();
    _fetchMessages();
  }

  Future<void> _fetchMessages() async {
    final userId = widget.user['id'];
    final contactId = widget.contact['contact_id'];
    
    if (userId == null || contactId == null) {
      if (mounted) setState(() => _isLoading = false);
      return;
    }

    final uri = Uri.parse('$_baseUrl?action=get_chat&user_id=$userId&other_user_id=$contactId');
    
    try {
      final response = await http.get(uri,
          headers: await Session.authHeaders(fallbackToken: widget.user['api_token']?.toString()));
      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['status'] == 'success') {
          if (mounted) {
            setState(() {
              _messages = List<Map<String, dynamic>>.from(data['messages']);
            });
            _scrollToBottom();
          }
        }
      }
    } catch (e) {
      debugPrint('Error fetching chat: $e');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error fetching messages: $e', style: const TextStyle(fontFamily: 'Cairo')))
        );
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  Future<void> _sendMessage() async {
    final text = _messageController.text.trim();
    if (text.isEmpty) return;

    setState(() => _isSending = true);
    
    setState(() {
      _messages.add({
        'text': text,
        'sender_id': widget.user['id'],
        'time': 'Now',
      });
    });
    _messageController.clear();
    _scrollToBottom();

    final userId = widget.user['id'];
    final uri = Uri.parse('$_baseUrl?action=send_message&user_id=$userId');
    
    try {
      final response = await http.post(
        uri,
        headers: await Session.authHeaders(fallbackToken: widget.user['api_token']?.toString()),
        body: jsonEncode({
          'receiver_id': widget.contact['contact_id'],
          'content': text,
        }),
      );
      
      if (response.statusCode == 200) {
         _fetchMessages();
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Server error: ${response.statusCode}', style: const TextStyle(fontFamily: 'Cairo')))
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to send: $e', style: const TextStyle(fontFamily: 'Cairo')))
        );
      }
    } finally {
      if (mounted) setState(() => _isSending = false);
    }
  }

  void _scrollToBottom() {
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (_scrollController.hasClients) {
        _scrollController.animateTo(
          _scrollController.position.maxScrollExtent,
          duration: const Duration(milliseconds: 300),
          curve: Curves.easeOut,
        );
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    return Directionality(
      textDirection: TextDirection.ltr, // Lock direction to Left-to-Right
      child: Scaffold(
        backgroundColor: Colors.grey[100], // Match app background
        appBar: AppBar(
          title: Text(
            widget.contact['contact_name'] ?? 'User',
            style: const TextStyle(fontFamily: 'Cairo', fontWeight: FontWeight.bold),
          ),
          backgroundColor: const Color(0xFF1E2A38), // Dark Blue theme color
          foregroundColor: Colors.white,
          elevation: 1,
          actions: [
            IconButton(
              icon: const Icon(Icons.refresh), 
              onPressed: _fetchMessages,
              tooltip: 'Refresh',
            ),
          ],
        ),
        body: Column(
          children: [
            Expanded(
              child: _isLoading
                  ? const Center(child: CircularProgressIndicator(color: Color(0xFFF39C12))) // Gold indicator
                  : _messages.isEmpty
                      ? const Center(
                          child: Text(
                            'No messages yet',
                            style: TextStyle(fontFamily: 'Cairo', color: Colors.grey, fontSize: 16),
                          )
                        )
                      : ListView.builder(
                          controller: _scrollController,
                          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 20),
                          itemCount: _messages.length,
                          itemBuilder: (_, i) {
                            final msg = _messages[i];
                            final isMe = msg['sender_id'] == widget.user['id'];
                            
                            return Align(
                              // LTR orientation: Sender on the right, receiver on the left
                              alignment: isMe ? Alignment.centerRight : Alignment.centerLeft,
                              child: Container(
                                margin: const EdgeInsets.symmetric(vertical: 4),
                                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                                decoration: BoxDecoration(
                                  // Apply theme colors to chat bubbles
                                  color: isMe ? const Color(0xFF1E2A38) : Colors.white,
                                  borderRadius: BorderRadius.only(
                                    topLeft: const Radius.circular(16),
                                    topRight: const Radius.circular(16),
                                    bottomLeft: Radius.circular(isMe ? 16 : 0),
                                    bottomRight: Radius.circular(isMe ? 0 : 16),
                                  ),
                                  boxShadow: [
                                    BoxShadow(
                                      color: Colors.black.withOpacity(0.05), 
                                      blurRadius: 5, 
                                      offset: const Offset(0, 2)
                                    )
                                  ]
                                ),
                                child: Column(
                                  crossAxisAlignment: isMe ? CrossAxisAlignment.end : CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      msg['text'] ?? '', 
                                      style: TextStyle(
                                        fontSize: 16, 
                                        fontFamily: 'Cairo',
                                        color: isMe ? Colors.white : Colors.black87
                                      )
                                    ),
                                    const SizedBox(height: 6),
                                    Text(
                                      msg['time'] ?? '', 
                                      style: TextStyle(
                                        fontSize: 10, 
                                        fontFamily: 'Cairo',
                                        color: isMe ? Colors.white70 : Colors.grey.shade500
                                      )
                                    ),
                                  ],
                                ),
                              ),
                            );
                          },
                        ),
            ),
            
            // Message Input Area
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
              decoration: BoxDecoration(
                color: Colors.white,
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.05),
                    offset: const Offset(0, -2),
                    blurRadius: 10,
                  )
                ]
              ),
              child: SafeArea(
                child: Row(
                  children: [
                    Expanded(
                      child: TextField(
                        controller: _messageController,
                        style: const TextStyle(fontFamily: 'Cairo'),
                        decoration: InputDecoration(
                          hintText: 'Type a message...',
                          hintStyle: TextStyle(color: Colors.grey.shade500, fontFamily: 'Cairo'),
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(25),
                            borderSide: BorderSide.none,
                          ),
                          filled: true,
                          fillColor: Colors.grey.shade100,
                          contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                        ),
                        // Submit on enter
                        onSubmitted: (_) => _isSending ? null : _sendMessage(),
                      ),
                    ),
                    const SizedBox(width: 10),
                    Container(
                      decoration: const BoxDecoration(
                        color: Color(0xFFF39C12), // Gold theme color
                        shape: BoxShape.circle,
                      ),
                      child: IconButton(
                        icon: _isSending 
                            ? const SizedBox(
                                width: 20, 
                                height: 20, 
                                child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2)
                              )
                            : const Icon(Icons.send, color: Colors.white, size: 20),
                        onPressed: _isSending ? null : _sendMessage,
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  @override
  void dispose() {
    _messageController.dispose();
    _scrollController.dispose();
    super.dispose();
  }
}