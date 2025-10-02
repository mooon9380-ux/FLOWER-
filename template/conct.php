<?php
// أول شيء: الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$database = "artwork";

$conn = new mysqli($servername, $username, $password, $database);

// التأكد من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// القيم اللي تبغين تدخلينها
$NAME = "هاجر الجميلة";
$email = "erin@example.com";
$phone = "1234567890";
$text = "هذا نص تجريبي";

// كود الإضافة
$sql = "INSERT INTO flower (name, email, phone, text)
        VALUES ('$name', '$email', '$phone', '$text')";

// تنفيذ الكود
if ($conn->query($sql) === TRUE) {
    echo "تمت إضافة البيانات بنجاح";
} else {
    echo "خطأ: " . $sql . "<br>" . $conn->error;
}

// إغلاق الاتصال
$conn->close();
?>

 



