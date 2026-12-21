import 'package:flutter/material.dart';
import 'login_screen.dart';

class SplashScreen extends StatefulWidget {
  const SplashScreen({super.key});

  @override
  State<SplashScreen> createState() => _SplashScreenState();
}

class _SplashScreenState extends State<SplashScreen> {
  @override
  void initState() {
    super.initState();
    // تم زيادة الوقت قليلاً إلى 3 ثوانٍ ليتمكن المستخدم من رؤية التصميم
    Future.delayed(const Duration(seconds: 5), () {
      Navigator.pushReplacement(
        // ignore: use_build_context_synchronously
        context,
        MaterialPageRoute(builder: (_) => const LoginScreen()),
      );
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Container(
        // تدرج لوني كخلفية (أزرق داكن إلى رمادي داكن) يعطي طابعاً احترافياً
        decoration: const BoxDecoration(
          gradient: LinearGradient(
            colors: [Color(0xFF1E2A38), Color(0xFF0F171E)],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ),
        ),
        child: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              // أيقونة البناء داخل تأثير دائري أنيق
              Container(
                padding: const EdgeInsets.all(25),
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  color: const Color(0xFFF39C12).withOpacity(0.1),
                ),
                child: const Icon(
                  Icons.construction,
                  size: 90,
                  color: Color(0xFFF39C12), // لون ذهبي/برتقالي خاص بالمقاولات
                ),
              ),
              const SizedBox(height: 35),

              // العنوان الرئيسي
              const Text(
                'SITE MANAGER',
                style: TextStyle(
                  fontFamily: 'Cairo',
                  fontSize: 34,
                  fontWeight: FontWeight.bold,
                  letterSpacing: 2.5, // تباعد بين الأحرف لمظهر عصري
                  color: Colors.white,
                ),
              ),
              const SizedBox(height: 5),

              // العنوان الفرعي
              const Text(
                'Construction Staff Portal',
                style: TextStyle(
                  fontFamily: 'Cairo',
                  fontSize: 16,
                  fontWeight: FontWeight.w500,
                  letterSpacing: 1.2,
                  color: Colors.white70, // أبيض شفاف قليلاً
                ),
              ),
              const SizedBox(height: 60),

              // مؤشر التحميل بلون يتناسق مع الأيقونة
              const CircularProgressIndicator(
                valueColor: AlwaysStoppedAnimation<Color>(Color(0xFFF39C12)),
                strokeWidth: 3.5,
              ),
            ],
          ),
        ),
      ),
    );
  }
}
