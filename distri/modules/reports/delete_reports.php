<?php
// Enable all error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../../config/database.php'; // Ensure this path is correct

// Test if $conn is a valid object
if (!isset($conn) || !($conn instanceof mysqli)) {
    die('Error: Database connection object ($conn) is not valid or not set. Check config/database.php path and content.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Metode akses tidak diizinkan. Hanya POST request yang diizinkan.');
}

// Check if sales_id is received and not empty
if (!isset($_POST['sales_id']) || empty($_POST['sales_id'])) {
    header("Location: ../../dashboard.php?page=all_reports&error=ID laporan tidak valid atau kosong.");
    exit();
}

$sales_id = (int) $_POST['sales_id']; // paksa jadi integer
error_log("Received sales_id: " . $sales_id);

// For immediate visual check during testing, use var_dump and die:
// var_dump("Received sales_id:", $sales_id); die();


// --- Cek status laporan ---
$sql_status = "SELECT Status FROM SalesData_Table WHERE Sales_ID = ?";
$stmt_status = $conn->prepare($sql_status);

if ($stmt_status === false) {
    // Log and die if prepare fails (e.g., table/column name typo)
    error_log("Prepare statement failed for status check: " . $conn->error . " SQL: " . $sql_status);
    die('Error preparing status check: ' . $conn->error);
}

$stmt_status->bind_param("i", $sales_id); // 'i' for integer

// Log any bind_param errors (less common, but possible)
if ($stmt_status->errno) {
    error_log("Bind param failed for status check: " . $stmt_status->error);
    die('Error binding parameter for status check: ' . $stmt_status->error);
}

$stmt_status->execute();

// Log any execute errors
if ($stmt_status->errno) {
    error_log("Execute failed for status check: " . $stmt_status->error);
    die('Error executing status check: ' . $stmt_status->error);
}

$status_result = $stmt_status->get_result();
$status_data = $status_result->fetch_assoc();
$stmt_status->close();

// Log the result of the status fetch
error_log("Status data fetched for ID " . $sales_id . ": " . var_export($status_data, true));

if (!$status_data) {
    header("Location: ../../dashboard.php?page=all_reports&error=Laporan tidak ditemukan.");
    exit();
}

if (strtolower($status_data['Status']) === 'approved') {
    header("Location: ../../dashboard.php?page=all_reports&error=Laporan yang disetujui tidak dapat dihapus.");
    exit();
}

// --- Ambil info produk dan quantity untuk mengembalikan stok ---
$sql_fetch = "SELECT Product_ID, Quantity FROM SalesData_Table WHERE Sales_ID = ?";
$stmt_fetch = $conn->prepare($sql_fetch);

if ($stmt_fetch === false) {
    error_log("Prepare statement failed for product info fetch: " . $conn->error . " SQL: " . $sql_fetch);
    die('Error preparing product info fetch: ' . $conn->error);
}

$stmt_fetch->bind_param("i", $sales_id);
if ($stmt_fetch->errno) {
    error_log("Bind param failed for product info fetch: " . $stmt_fetch->error);
    die('Error binding parameter for product info fetch: ' . $stmt_fetch->error);
}

$stmt_fetch->execute();
if ($stmt_fetch->errno) {
    error_log("Execute failed for product info fetch: " . $stmt_fetch->error);
    die('Error executing product info fetch: ' . $stmt_fetch->error);
}

$result_fetch = $stmt_fetch->get_result();
$sales_info = $result_fetch->fetch_assoc();
$stmt_fetch->close();

// Log sales info fetched
error_log("Sales info fetched for stock revert: " . var_export($sales_info, true));

if ($sales_info) {
    $product_id_to_revert = $sales_info['Product_ID'];
    $quantity_to_revert = $sales_info['Quantity'];

    $sql_update_stock = "UPDATE Product_Table SET Stock_Level = Stock_Level + ? WHERE Product_ID = ?";
    $stmt_update_stock = $conn->prepare($sql_update_stock);

    if ($stmt_update_stock === false) {
        error_log("Prepare statement failed for stock update: " . $conn->error . " SQL: " . $sql_update_stock);
        die('Error preparing stock update: ' . $conn->error);
    }

    $stmt_update_stock->bind_param("ii", $quantity_to_revert, $product_id_to_revert);
    if ($stmt_update_stock->errno) {
        error_log("Bind param failed for stock update: " . $stmt_update_stock->error);
        die('Error binding parameter for stock update: ' . $stmt_update_stock->error);
    }

    $stmt_update_stock->execute();
    if ($stmt_update_stock->errno) {
        error_log("Execute failed for stock update: " . $stmt_update_stock->error);
        die('Error executing stock update: ' . $stmt_update_stock->error);
    }
    error_log("Stock updated for Product ID " . $product_id_to_revert . ", added " . $quantity_to_revert);
    $stmt_update_stock->close();
} else {
    error_log("No sales info found for ID " . $sales_id . " to revert stock.");
}


// --- Hapus laporan ---
$sql_delete = "DELETE FROM SalesData_Table WHERE Sales_ID = ?";
$stmt = $conn->prepare($sql_delete);

if ($stmt === false) {
    error_log("Prepare statement failed for delete: " . $conn->error . " SQL: " . $sql_delete);
    die('Error preparing delete statement: ' . $conn->error);
}

$stmt->bind_param("i", $sales_id);
if ($stmt->errno) {
    error_log("Bind param failed for delete: " . $stmt->error);
    die('Error binding parameter for delete: ' . $stmt->error);
}

$stmt->execute();
if ($stmt->errno) {
    error_log("Execute failed for delete: " . $stmt->error);
    die('Error executing delete: ' . $stmt->error);
}
error_log("DELETE executed, affected rows: " . $stmt->affected_rows);

// Check how many rows were affected by the delete operation
$affected_rows = $stmt->affected_rows;
error_log("Deleted " . $affected_rows . " rows for Sales ID: " . $sales_id);

$stmt->close();

if ($affected_rows > 0) {
    header("Location: ../../dashboard.php?page=all_reports&delete_success=Laporan berhasil dihapus.");
} else {
    // If 0 rows affected, it means the report wasn't found or already deleted
    header("Location: ../../dashboard.php?page=all_reports&delete_error=Laporan tidak ditemukan atau sudah dihapus.");

}
exit();

?>