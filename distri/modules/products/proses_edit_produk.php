<?php
include '../../config/database.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $id = $_POST['product_id'];
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);

    $stmt = $conn->prepare("UPDATE Product_Table SET Name = ?, Category = ?, Price = ?, Stock_Level = ? WHERE Product_ID = ?");
    $stmt->bind_param("ssdii", $name, $category, $price, $stock, $id);

    if ($stmt->execute()) {
        header("Location: ../../dashboard.php?page=manage_products&edit_success=Data produk berhasil diperbarui.");
    } else {
        header("Location: ../../dashboard.php?page=manage_products&edit_error=Gagal memperbarui data produk.");
    }
    $stmt->close();
}
exit();
?>