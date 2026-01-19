<?php
include '../../config/database.php';
// ... (Tambahkan pengecekan session untuk Sales Manager)

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sales_id'])) {
    $sales_id = $_POST['sales_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $sale_date = $_POST['sale_date'];
    
    // Nanti bisa ditambahkan logika untuk menyesuaikan kembali stok produk
    
    $stmt = $conn->prepare("UPDATE SalesData_Table SET Product_ID = ?, Quantity = ?, Sales_Date = ? WHERE Sales_ID = ?");
    $stmt->bind_param("iisi", $product_id, $quantity, $sale_date, $sales_id);

    if ($stmt->execute()) {
        header("Location: ../../dashboard.php?page=sales_reports&edit_success=Laporan berhasil diperbarui.");
    } else {
        header("Location: ../../dashboard.php?page=sales_reports&edit_error=Gagal memperbarui laporan.");
    }
    $stmt->close();
}
exit();
?>