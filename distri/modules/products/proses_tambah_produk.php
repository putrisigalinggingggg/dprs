<?php
include '../../config/database.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);

    $stmt = $conn->prepare("INSERT INTO Product_Table (Name, Category, Price, Stock_Level) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdi", $name, $category, $price, $stock);

    if ($stmt->execute()) {
        header("Location: ../../dashboard.php?page=manage_products&add_success=Produk baru berhasil ditambahkan.");
    } else {
        header("Location: ../../dashboard.php?page=manage_products&add_error=Gagal menambahkan produk.");
    }
    $stmt->close();
}
exit();
?>