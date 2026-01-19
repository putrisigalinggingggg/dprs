<?php
// Pengaturan untuk koneksi ke database
$host = 'localhost';
$user = 'root'; // Username default XAMPP
$pass = '';     // Password default XAMPP
$db_name = 'distributorreport';

// Membuat koneksi menggunakan mysqli
$conn = new mysqli($host, $user, $pass, $db_name);

// Cek jika koneksi gagal
if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}

// Mengatur session start di sini agar bisa diakses di semua halaman
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>