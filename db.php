<?php
$host = 'localhost'; // Sunucu adı
$dbname = 'login_system'; // Veritabanı adı
$username = 'root'; // Kullanıcı adı
$password = ''; // Şifre

try {
    // PDO ile bağlantıyı kuruyoruz
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Hata yönetimi
} catch (PDOException $e) {
    echo 'Bağlantı hatası: ' . $e->getMessage();
    exit;
}
?>
