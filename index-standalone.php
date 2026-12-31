<?php
echo "<h1>مبروك! سيرفر Apache و PHP يعملان بنجاح</h1>";

// اختبار الاتصال بقاعدة البيانات MySQL (الإعدادات الافتراضية لـ XAMPP)
$host = "localhost";
$user = "root";
$pass = ""; // في XAMPP تكون كلمة المرور فارغة افتراضياً

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("<p style='color:red;'>فشل الاتصال بقاعدة البيانات: " . $conn->connect_error . "</p>");
} else {
    echo "<p style='color:green;'>تم الاتصال بقاعدة البيانات MySQL بنجاح!</p>";
}
?>