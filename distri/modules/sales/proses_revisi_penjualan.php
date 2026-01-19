<?php
include '../../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Distributor') {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sales_id'])) {
    $sales_id = $_POST['sales_id'];
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $sale_date = $_POST['sale_date'];
    
    $conn->begin_transaction();
    try {
        // Logika penyesuaian stok (opsional, tergantung kebutuhan bisnis)
        // Jika revisi dianggap sebagai koreksi, mungkin perlu penyesuaian stok.
        // Untuk saat ini, kita fokus pada update data dan status.

        // Update data penjualan dan set status kembali ke 'Pending'
        $stmt_update = $conn->prepare("UPDATE SalesData_Table SET Product_ID = ?, Quantity = ?, Sales_Date = ?, Status = 'Pending' WHERE Sales_ID = ?");
        $stmt_update->bind_param("iisi", $product_id, $quantity, $sale_date, $sales_id);
        $stmt_update->execute();
        $stmt_update->close();

        $conn->commit();
        header("Location: ../../dashboard.php?page=history&revision_success=Laporan berhasil direvisi dan dikirim ulang.");
    } catch (Exception $e) {
        $conn->rollback();
        header("Location: ../../dashboard.php?page=history&revision_error=Gagal merevisi laporan.");
    }
}
exit();
?>