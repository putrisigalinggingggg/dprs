<?php
// Memanggil file koneksi database
include '../../config/database.php';

// Keamanan: Pastikan hanya user dengan role 'Distributor' yang bisa mengakses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Distributor') {
    // Jika tidak, tendang ke halaman login
    header("Location: ../../login.php");
    exit();
}

// Hanya proses jika request datang dari metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $sale_date = $_POST['sale_date'];
    $user_id = $_SESSION['user_id']; // ID dari user yang sedang login

    // Validasi dasar
    if (empty($product_id) || empty($quantity) || empty($sale_date) || $quantity <= 0) {
        header("Location: ../../dashboard.php?page=input_sales&input_error=Data tidak valid. Pastikan semua field terisi dan jumlah lebih dari 0.");
        exit();
    }

    // Cari Distributor_ID berdasarkan User_ID yang login
    $stmt_dist = $conn->prepare("SELECT Distributor_ID FROM Distributor_Table WHERE User_ID = ?");
    $stmt_dist->bind_param("i", $user_id);
    $stmt_dist->execute();
    $result_dist = $stmt_dist->get_result();
    if ($result_dist->num_rows === 0) {
        header("Location: ../../dashboard.php?page=input_sales&input_error=Profil distributor tidak ditemukan.");
        exit();
    }
    $distributor_id = $result_dist->fetch_assoc()['Distributor_ID'];
    $stmt_dist->close();

    // Mulai database transaction
    $conn->begin_transaction();

    try {
        // 1. Masukkan data ke SalesData_Table
        $stmt_insert = $conn->prepare("INSERT INTO SalesData_Table (Distributor_ID, Product_ID, Quantity, Sales_Date) VALUES (?, ?, ?, ?)");
        $stmt_insert->bind_param("iiis", $distributor_id, $product_id, $quantity, $sale_date);
        $stmt_insert->execute();
        $stmt_insert->close();

        // 2. Kurangi stok di Product_Table
        $stmt_update = $conn->prepare("UPDATE Product_Table SET Stock_Level = Stock_Level - ? WHERE Product_ID = ?");
        $stmt_update->bind_param("ii", $quantity, $product_id);
        $stmt_update->execute();
        $stmt_update->close();

        // Jika kedua query berhasil, commit transaction
        $conn->commit();
        header("Location: ../../dashboard.php?page=input_sales&input_success=Laporan penjualan berhasil dikirim.");

    } catch (mysqli_sql_exception $exception) {
        // Jika ada error, batalkan semua perubahan
        $conn->rollback();
        header("Location: ../../dashboard.php?page=input_sales&input_error=Gagal mengirim laporan. Terjadi kesalahan database.");
    }

} else {
    // Jika file diakses langsung, alihkan
    header("Location: ../../dashboard.php");
}
exit();
?>