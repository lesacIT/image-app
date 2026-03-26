<?php
// config/database.php
$host = 'localhost';
$dbname = 'image_app3';
$username = 'root';      // Mặc định XAMPP là root
$password = '';          // Mặc định XAMPP để trống

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Kết nối thành công"; // Test kết nối
} catch(PDOException $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}
?>