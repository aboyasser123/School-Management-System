<?php
// إعدادات الاتصال بقاعدة البيانات
$servername = "localhost";    // اسم السيرفر أو IP
$username = "root";           // اسم المستخدم
$password = "" ;              // كلمة المرور
$dbname = "dbin_connect";   // اسم قاعدة البيانات

// إنشاء اتصال
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

// فحص الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

 
?>
