<?php
session_start();
// Konfigurasi Database
// Ganti nilai dibawah sesuai dengan setting phpMyAdmin Anda

define('DB_HOST', 'localhost');      // Host database (biasanya localhost)
define('DB_USER', 'root');           // Username database (default: root)
define('DB_PASS', '');               // Password database (default: kosong)
define('DB_NAME', 'ecopreneur_db');  // Nama database

// Membuat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8");

// Memulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
