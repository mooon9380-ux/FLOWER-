<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artwork"; // غيري اسم القاعدة حسب اللي عندك

// الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// تأكد الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استقبال البيانات
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];

// إدخال البيانات
$sql = "INSERT INTO flower (name, email, phone, text) VALUES ('$name', '$email', '$phone', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "تم الإرسال بنجاح";
} else {
    echo "خطأ: " . $conn->error;
}

$conn->close();
?>