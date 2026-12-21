import 'package:flutter/material.dart';

/// =======================================================
/// نظام التصميم الموحّد للتطبيق (Design System)
/// كل الشاشات تستخدم نفس الألوان والخطوط والديكورات من هنا
/// لضمان أن التطبيق يبدو كمنتج واحد متناسق.
/// لا يوجد هنا أي منطق عمل (Business Logic) — تصميم فقط.
/// =======================================================

class AppColors {
  AppColors._();

  // الألوان الأساسية
  static const Color primary = Color(0xFF1E293B); // كحلي داكن
  static const Color primaryLight = Color(0xFF334155);
  static const Color accent = Color(0xFF0EA5E9); // أزرق سماوي

  // الخلفيات
  static const Color background = Color(0xFFF5F7FA);
  static const Color surface = Colors.white;

  // النصوص
  static const Color textPrimary = Color(0xFF1E293B);
  static const Color textSecondary = Color(0xFF64748B);
  static const Color textMuted = Color(0xFF94A3B8);

  // ألوان الحالة
  static const Color success = Color(0xFF16A34A);
  static const Color warning = Color(0xFFD97706);
  static const Color danger = Color(0xFFDC2626);
  static const Color info = Color(0xFF0EA5E9);

  // خطوط وفواصل
  static const Color border = Color(0xFFE2E8F0);
  static const Color divider = Color(0xFFEEF2F6);
}

class AppRadius {
  AppRadius._();
  static const double sm = 10;
  static const double md = 14;
  static const double lg = 18;
  static const double xl = 24;
}

class AppSpacing {
  AppSpacing._();
  static const double xs = 4;
  static const double sm = 8;
  static const double md = 16;
  static const double lg = 24;
  static const double xl = 32;
}

class AppTextStyles {
  AppTextStyles._();

  static const TextStyle h1 = TextStyle(
    fontSize: 23,
    fontWeight: FontWeight.bold,
    color: AppColors.textPrimary,
    height: 1.3,
    letterSpacing: -0.2,
  );

  static const TextStyle h2 = TextStyle(
    fontSize: 18,
    fontWeight: FontWeight.bold,
    color: AppColors.textPrimary,
    height: 1.3,
  );

  static const TextStyle h3 = TextStyle(
    fontSize: 15.5,
    fontWeight: FontWeight.w700,
    color: AppColors.textPrimary,
  );

  static const TextStyle body = TextStyle(
    fontSize: 14.5,
    color: AppColors.textPrimary,
    height: 1.5,
  );

  static const TextStyle bodyMuted = TextStyle(
    fontSize: 13.5,
    color: AppColors.textSecondary,
    height: 1.5,
  );

  static const TextStyle label = TextStyle(
    fontSize: 12.5,
    color: AppColors.textSecondary,
    fontWeight: FontWeight.w600,
  );

  static const TextStyle caption = TextStyle(
    fontSize: 12,
    color: AppColors.textMuted,
  );

  static const TextStyle button = TextStyle(
    fontSize: 15.5,
    fontWeight: FontWeight.w700,
    letterSpacing: 0.2,
  );
}

/// ديكورات وعناصر مشتركة (حقول الإدخال / الأزرار / الكروت / الـ AppBar)
class AppDecor {
  AppDecor._();

  static InputDecoration input({
    required String label,
    IconData? icon,
    String? hint,
    TextAlign? textAlign,
  }) {
    return InputDecoration(
      labelText: label,
      hintText: hint,
      hintStyle: const TextStyle(color: AppColors.textMuted, fontSize: 13.5),
      labelStyle: const TextStyle(color: AppColors.textSecondary, fontSize: 14),
      floatingLabelStyle:
          const TextStyle(color: AppColors.accent, fontSize: 14),
      prefixIcon:
          icon != null ? Icon(icon, color: AppColors.accent, size: 21) : null,
      filled: true,
      fillColor: AppColors.surface,
      contentPadding: const EdgeInsets.symmetric(vertical: 16, horizontal: 16),
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(AppRadius.md),
        borderSide: const BorderSide(color: AppColors.border),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(AppRadius.md),
        borderSide: const BorderSide(color: AppColors.border),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(AppRadius.md),
        borderSide: const BorderSide(color: AppColors.accent, width: 1.4),
      ),
      errorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(AppRadius.md),
        borderSide: const BorderSide(color: AppColors.danger, width: 1.2),
      ),
    );
  }

  static ButtonStyle primaryButton({Color? background, Color? foreground}) {
    return ElevatedButton.styleFrom(
      backgroundColor: background ?? AppColors.primary,
      foregroundColor: foreground ?? Colors.white,
      disabledBackgroundColor:
          (background ?? AppColors.primary).withValues(alpha: 0.55),
      padding: const EdgeInsets.symmetric(vertical: 15),
      elevation: 0,
      shadowColor: Colors.transparent,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(AppRadius.md),
      ),
      textStyle: AppTextStyles.button,
    ).copyWith(
      overlayColor:
          WidgetStateProperty.all(Colors.white.withValues(alpha: 0.08)),
    );
  }

  static ButtonStyle iconButtonFilled({required Color background}) {
    return ElevatedButton.styleFrom(
      backgroundColor: background,
      foregroundColor: Colors.white,
      padding: const EdgeInsets.symmetric(vertical: 14),
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(AppRadius.md),
      ),
      textStyle: AppTextStyles.button,
    );
  }

  static BoxDecoration card({
    Color color = AppColors.surface,
    double radius = AppRadius.lg,
    Border? border,
  }) {
    return BoxDecoration(
      color: color,
      borderRadius: BorderRadius.circular(radius),
      border:
          border ?? Border.all(color: AppColors.border.withValues(alpha: 0.7)),
      boxShadow: [
        BoxShadow(
          color: Colors.black.withValues(alpha: 0.04),
          blurRadius: 16,
          offset: const Offset(0, 6),
        ),
      ],
    );
  }

  static ShapeBorder cardShape({double radius = AppRadius.lg}) {
    return RoundedRectangleBorder(
      borderRadius: BorderRadius.circular(radius),
      side: BorderSide(color: AppColors.border.withValues(alpha: 0.7)),
    );
  }

  static PreferredSizeWidget appBar({
    required String title,
    List<Widget>? actions,
    bool centerTitle = true,
    Widget? leading,
  }) {
    return AppBar(
      title: Text(
        title,
        style: const TextStyle(
          color: Colors.white,
          fontWeight: FontWeight.bold,
          fontSize: 17.5,
        ),
      ),
      centerTitle: centerTitle,
      backgroundColor: AppColors.primary,
      elevation: 0,
      scrolledUnderElevation: 0,
      iconTheme: const IconThemeData(color: Colors.white),
      leading: leading,
      actions: actions,
    );
  }
}

/// ألوان وخلفيات حالة المهام والحضور (Pending / In progress / Completed ...)
class StatusStyle {
  final Color color;
  final Color bg;
  const StatusStyle(this.color, this.bg);
}

StatusStyle statusStyleFor(String status) {
  switch (status) {
    case 'completed':
      return const StatusStyle(AppColors.success, Color(0xFFE7F7ED));
    case 'in_progress':
      return const StatusStyle(AppColors.accent, Color(0xFFE6F4FC));
    case 'checked_out':
      return const StatusStyle(AppColors.danger, Color(0xFFFBE9E9));
    case 'present':
    case 'present_late':
      return const StatusStyle(AppColors.success, Color(0xFFE7F7ED));
    default:
      return const StatusStyle(AppColors.warning, Color(0xFFFCF0DF));
  }
}

/// شارة حالة موحّدة الشكل (تُستخدم في قوائم المهام ولوحة التحكم)
class StatusBadge extends StatelessWidget {
  final String label;
  final String statusKey;

  const StatusBadge({super.key, required this.label, required this.statusKey});

  @override
  Widget build(BuildContext context) {
    final style = statusStyleFor(statusKey);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: style.bg,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        label,
        style: TextStyle(
          color: style.color,
          fontWeight: FontWeight.bold,
          fontSize: 12,
        ),
      ),
    );
  }
}
