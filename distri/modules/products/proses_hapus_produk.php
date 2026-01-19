<?php
include '../../config/database.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $id = $_POST['product_id'];

    $stmt = $conn->prepare("DELETE FROM Product_Table WHERE Product_ID = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../dashboard.php?page=manage_products&delete_success=Produk berhasil dihapus.");
    } else {
        header("Location: ../../dashboard.php?page=manage_products&delete_error=Gagal menghapus produk.");
    }
    $stmt->close();
}
exit();
?>