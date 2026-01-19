<?php
include '../../config/database.php';

// Keamanan: Pastikan hanya Admin yang bisa mengakses script ini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    // Alihkan ke halaman login jika tidak berhak
    header("Location: ../../login.php");
    exit();
}

// Pastikan request datang dari metode POST dan user_id ada
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'])) {
    
    $user_id_to_delete = $_POST['user_id'];
    $role_to_delete = $_POST['role'];

    // Mulai transaction untuk memastikan kedua query berhasil atau keduanya gagal
    $conn->begin_transaction();

    try {
        // 1. Hapus dulu dari tabel role spesifik (Admin_Table, dll.)
        $profile_stmt = null;
        if ($role_to_delete == 'Admin') {
            $profile_stmt = $conn->prepare("DELETE FROM Admin_Table WHERE User_ID = ?");
        } elseif ($role_to_delete == 'Sales Manager') {
            $profile_stmt = $conn->prepare("DELETE FROM Salesmanager_Table WHERE User_ID = ?");
        } elseif ($role_to_delete == 'Distributor') {
            $profile_stmt = $conn->prepare("DELETE FROM Distributor_Table WHERE User_ID = ?");
        }

        if ($profile_stmt) {
            $profile_stmt->bind_param("i", $user_id_to_delete);
            $profile_stmt->execute();
            $profile_stmt->close();
        }

        // 2. Hapus dari tabel utama Users_Table
        $stmt_user = $conn->prepare("DELETE FROM Users_Table WHERE User_ID = ?");
        $stmt_user->bind_param("i", $user_id_to_delete);
        $stmt_user->execute();
        $stmt_user->close();

        // Jika semua berhasil, commit perubahan
        $conn->commit();
        header("Location: ../../dashboard.php?page=manage_users&delete_success=Pengguna berhasil dihapus.");

    } catch (mysqli_sql_exception $exception) {
        // Jika ada error, batalkan semua perubahan
        $conn->rollback();
        header("Location: ../../dashboard.php?page=manage_users&delete_error=Gagal menghapus pengguna.");
    }

} else {
    // Jika data tidak lengkap, redirect
    header("Location: ../../dashboard.php?page=manage_users");
}
exit();
?>