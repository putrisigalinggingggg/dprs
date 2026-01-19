<?php
include '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sales_id'])) {
    $sales_id = $_POST['sales_id'];
    $sales_date = $_POST['sales_date'];
    $quantity = $_POST['quantity'];

    // Pastikan valid
    if (!is_numeric($quantity) || $quantity < 1) {
        header("Location: ../../dashboard.php?page=all_reports&error=Jumlah tidak valid");
        exit();
    }

    $stmt = $conn->prepare("UPDATE SalesData_Table SET Quantity = ?, Sales_Date = ? WHERE Sales_ID = ?");
    $stmt->bind_param("isi", $quantity, $sales_date, $sales_id);
    $stmt->execute();
    $stmt->close();

    header("Location: ../../dashboard.php?page=all_reports&edit_success=" . urlencode("Edit Reports successful"));
    exit();
} else {
    header("Location: ../../dashboard.php?page=all_reports&error=Permintaan tidak valid");
    exit();
}
