<?php
// Definisikan base URL secara dinamis agar cocok dengan domain yang dipakai (mis. praktikum-13.test).
$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$hostName = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base_url = $scheme . '://' . $hostName;

$host    = "127.0.0.1";
$port    = 3306;
$db      = "db_apotek";
$user    = "root";
$pass    = "";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Koneksi database PDO gagal: " . $e->getMessage());
}
?>