<?php
include '../../config/database.php';
session_start(); // Pastikan session dimulai

// Keamanan: Hanya Admin yang boleh
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ... (Ambil data dari form) ...
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = trim($_POST['password']);
    
    // ... (Validasi & cek duplikat seperti di atas) ...

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Mulai transaction
    $conn->begin_transaction();
    try {
        // Query 1: Simpan ke Users_Table
        $stmt_user = $conn->prepare("INSERT INTO Users_Table (Name, Username, Email, Password, Role) VALUES (?, ?, ?, ?, ?)");
        $stmt_user->bind_param("sssss", $name, $username, $email, $hashed_password, $role);
        $stmt_user->execute();
        $new_user_id = $stmt_user->insert_id;
        $stmt_user->close();

        // Query 2: Simpan ke tabel profil yang sesuai
        if ($role == 'Distributor') {
            $stmt_profile = $conn->prepare("INSERT INTO Distributor_Table (User_ID) VALUES (?)");
            $stmt_profile->bind_param("i", $new_user_id);
            $stmt_profile->execute();
            $stmt_profile->close();
        } elseif ($role == 'Admin') {
            $stmt_profile = $conn->prepare("INSERT INTO Admin_Table (User_ID) VALUES (?)");
            $stmt_profile->bind_param("i", $new_user_id);
            $stmt_profile->execute();
            $stmt_profile->close();
        } elseif ($role == 'Sales Manager') {
            $stmt_profile = $conn->prepare("INSERT INTO Salesmanager_Table (User_ID) VALUES (?)");
            $stmt_profile->bind_param("i", $new_user_id);
            $stmt_profile->execute();
            $stmt_profile->close();
        }

        // Jika sukses
        $conn->commit();
        header("Location: ../../dashboard.php?page=manage_users&add_success=Pengguna baru berhasil ditambahkan.");

    } catch (mysqli_sql_exception $exception) {
        // Jika gagal
        $conn->rollback();
        header("Location: ../../dashboard.php?page=manage_users&add_error=Gagal menambahkan pengguna.");
    }
}
exit();
?>