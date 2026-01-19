<?php
// Selalu mulai session sebelum melakukan operasi apa pun
session_start();

// 1. Hapus semua variabel session yang ada
$_SESSION = array();

// 2. Hancurkan session
session_destroy();

// 3. Arahkan pengguna kembali ke halaman login
header("Location: login.php");
exit();
?>