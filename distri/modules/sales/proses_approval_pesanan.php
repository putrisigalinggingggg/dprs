<?php
include '../../config/database.php';

// Keamanan: Pastikan hanya Sales Manager yang bisa mengakses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Sales Manager') {
    header("Location: ../../login.php");
    exit();
}

// Pastikan request datang dari metode POST dan data lengkap
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sales_id']) && isset($_POST['action'])) {

    $sales_id = $_POST['sales_id'];
    $action = $_POST['action'];
    $new_status = '';

    // Tentukan status baru berdasarkan aksi
    if ($action == 'approve') {
        $new_status = 'Approved';
    } elseif ($action == 'reject') {
        $new_status = 'Rejected';
    } else {
        // Jika aksi tidak valid, redirect kembali
        header("Location: ../../dashboard.php?page=view_orders&approval_error=Aksi tidak valid.");
        exit();
    }

    // Siapkan query untuk update status
    $stmt = $conn->prepare("UPDATE SalesData_Table SET Status = ? WHERE Sales_ID = ?");
    $stmt->bind_param("si", $new_status, $sales_id);

    if ($stmt->execute()) {
        header("Location: ../../dashboard.php?page=view_orders&approval_success=Status pesanan berhasil diperbarui.");
    } else {
        header("Location: ../../dashboard.php?page=view_orders&approval_error=Gagal memperbarui status.");
    }
    $stmt->close();

} else {
    // Jika data tidak lengkap, redirect
    header("Location: ../../dashboard.php?page=view_orders");
}
exit();
?>