<?php
// =============================================
// KONFIGURASI DATABASE
// Sesuaikan dengan pengaturan lokal kamu
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // username phpMyAdmin kamu
define('DB_PASS', '');           // password phpMyAdmin kamu (biasanya kosong di XAMPP)
define('DB_NAME', 'sunblood');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['error' => 'Koneksi database gagal: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>
