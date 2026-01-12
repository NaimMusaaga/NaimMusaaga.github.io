<?php
session_start(); // 1. استدعاء الجلسة الحالية
session_unset(); // 2. إفراغ جميع المتغيرات في الجلسة
session_destroy(); // 3. تدمير الجلسة نهائياً

// 4. إعادة التوجيه لصفحة الدخول
header("Location: login.php");
exit;
?>