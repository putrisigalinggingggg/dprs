<?php
include '../../config/database.php';
// ... (Tambahkan pengecekan session untuk Sales Manager)

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sales_id'])) {
    $sales_id = $_POST['sales_id'];

    // Nanti bisa ditambahkan logika untuk mengembalikan stok produk yang dihapus
    
    $stmt = $conn->prepare("DELETE FROM SalesData_Table WHERE Sales_ID = ?");
    $stmt->bind_param("i", $sales_id);

    if ($stmt->execute()) {
        header("Location: ../../dashboard.php?page=sales_reports&delete_success=Laporan berhasil dihapus.");
    } else {
        header("Location: ../../dashboard.php?page=sales_reports&delete_error=Gagal menghapus laporan.");
    }
    $stmt->close();
}
exit();
?>