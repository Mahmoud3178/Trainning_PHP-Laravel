<?php
session_start();        // ضروري تبدأ السيشن
session_unset();        // تمسح كل المتغيرات داخل السيشن
session_destroy();      // تنهي الجلسة نهائيًا

header("Location: login.php"); // ترجّع المستخدم لصفحة اللوجين
exit;


?>
