<?php
// --- Logika Notifikasi ---
$notification_message = '';
$notification_type = '';
if (isset($_GET['input_success'])) { $notification_message = $_GET['input_success']; $notification_type = 'success'; }
if (isset($_GET['input_error'])) { $notification_message = $_GET['input_error']; $notification_type = 'error'; }

// Mengambil daftar produk untuk dropdown
$products_list = [];
$sql_products = "SELECT Product_ID, Name FROM Product_Table ORDER BY Name ASC";
$result_products = $conn->query($sql_products);
if ($result_products->num_rows > 0) {
    while($row = $result_products->fetch_assoc()) {
        $products_list[] = $row;
    }
}
?>
<style>
    /* Style khusus untuk form input penjualan yang lebih elegan */
    .input-sales-form {
        display: grid;
        grid-template-columns: 1fr; /* Setiap baris form adalah satu kolom */
        gap: 20px; /* Jarak antar baris form */
    }

    .form-group-grid {
        display: grid;
        grid-template-columns: 150px 1fr; /* Kolom pertama untuk label, kolom kedua untuk input */
        align-items: center;
        gap: 16px; /* Jarak antara label dan input */
    }

    .form-group-grid label {
        font-weight: 500;
        color: #333;
        text-align: right; /* Membuat label rata kanan */
    }

    /* Menggunakan style umum yang sudah ada di style.css */
    .form-group-grid input,
    .form-group-grid select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d9d9d9;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
        transition: border-color 0.3s;
    }

    .form-group-grid input:focus,
    .form-group-grid select:focus {
        border-color: #1890ff;
        outline: none;
    }

    .form-actions {
        grid-column: 1 / -1; /* Membuat container ini memakan semua kolom grid */
        display: flex;
        justify-content: flex-end; /* Mendorong tombol ke kanan */
        border-top: 1px solid #f0f0f0;
        padding-top: 20px;
        margin-top: 10px;
    }
</style>

<div class="page-header">
    <h1>Sales Report Input</h1>
</div>


<div class="data-card">
    <form action="modules/sales/proses_input_penjualan.php" method="POST" class="input-sales-form">
        <div class="form-group-grid">
            <label for="product">Select Product</label>
            <select id="product" name="product_id" required>
                <option value="" disabled selected>-- Select Product --</option>
                <?php foreach ($products_list as $product): ?>
                    <option value="<?php echo $product['Product_ID']; ?>"><?php echo htmlspecialchars($product['Name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group-grid">
            <label for="quantity">Units Sold</label>
            <input type="number" id="quantity" name="quantity" min="1" placeholder="Enter number of units" required>
        </div>
        <div class="form-group-grid">
            <label for="sale_date">Sale Date</label>
            <input type="date" id="sale_date" name="sale_date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="add-new-btn">Submit Report</button>
        </div>
    </form>
</div>

<script>
    // Pastikan fungsi showNotification() bisa diakses di sini
    // (misalnya dari file JS terpisah atau di-load dari dashboard.php)
    function showNotification(message, type) {
        const container = document.getElementById('notification-container');
        const notif = document.createElement('div');
        notif.className = `notification ${type}`;
        notif.innerText = message;
        container.appendChild(notif);
        setTimeout(() => { notif.classList.add('show'); }, 100);
        setTimeout(() => {
            notif.classList.remove('show');
            setTimeout(() => { container.removeChild(notif); }, 500);
        }, 3000); // Notifikasi hilang setelah 3 detik
    }

    const notificationMessage = "<?php echo $notification_message; ?>";
    const notificationType = "<?php echo $notification_type; ?>";

    if (notificationMessage) {
        showNotification(notificationMessage, notificationType);
    }
    const notificationMessage = "<?php echo $notification_message; ?>";
    const notificationType = "<?php echo $notification_type; ?>";
    if (notificationMessage) {
        showNotification(notificationMessage, notificationType);
    }
</script>