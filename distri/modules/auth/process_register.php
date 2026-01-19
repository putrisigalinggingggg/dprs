<?php
include '../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil semua data dari form
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = trim($_POST['password']);

    // ... (kode validasi dan cek duplikat tetap sama) ...
    $stmt_check = $conn->prepare("SELECT User_ID FROM Users_Table WHERE Username = ? OR Email = ?");
    $stmt_check->bind_param("ss", $username, $email);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows > 0) {
        header("Location: ../../login.php?register_error=Username atau Email sudah terdaftar!");
        exit();
    }
    $stmt_check->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Mulai transaction untuk memastikan semua query berhasil
    $conn->begin_transaction();

    try {
        // Query 1: Simpan ke Users_Table
        $stmt_user = $conn->prepare("INSERT INTO Users_Table (Name, Username, Email, Password, Role) VALUES (?, ?, ?, ?, ?)");
        $stmt_user->bind_param("sssss", $name, $username, $email, $hashed_password, $role);
        $stmt_user->execute();
        
        $new_user_id = $stmt_user->insert_id;
        $stmt_user->close();

        // Query 2: Jika role-nya cocok, simpan juga ke tabel profil
        if ($role == 'Distributor') {
            $stmt_profile = $conn->prepare("INSERT INTO Distributor_Table (User_ID) VALUES (?)");
            $stmt_profile->bind_param("i", $new_user_id);
            $stmt_profile->execute();
            $stmt_profile->close();
        } elseif ($role == 'Admin') {
            // Lakukan hal yang sama untuk Admin
            $stmt_profile = $conn->prepare("INSERT INTO Admin_Table (User_ID) VALUES (?)");
            $stmt_profile->bind_param("i", $new_user_id);
            $stmt_profile->execute();
            $stmt_profile->close();
        } elseif ($role == 'Sales Manager') {
            // Lakukan hal yang sama untuk Sales Manager
            $stmt_profile = $conn->prepare("INSERT INTO Salesmanager_Table (User_ID) VALUES (?)");
            $stmt_profile->bind_param("i", $new_user_id);
            $stmt_profile->execute();
            $stmt_profile->close();
        }

        // Jika semua berhasil, simpan perubahan
        $conn->commit();
        header("Location: ../../login.php?register_success=1");

    } catch (mysqli_sql_exception $exception) {
        // Jika ada yang gagal, batalkan semua
        $conn->rollback();
        header("Location: ../../login.php?register_error=Terjadi kesalahan saat registrasi.");
    }
    
}
exit();
?>