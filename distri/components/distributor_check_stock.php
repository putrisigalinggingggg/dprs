<?php
// --- Mengambil data stok produk dari database ---
$sql = "SELECT Product_ID, Name, Category, Stock_Level FROM Product_Table ORDER BY Name ASC";
$result = $conn->query($sql);

$product_stocks = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $product_stocks[] = $row;
    }
}
?>
<style>
    /* Menambahkan style untuk status ketersediaan */
    .stock-status { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500; color: #fff; }
    .stock-status.status-available { background-color: #52c41a; } /* Hijau */
    .stock-status.status-low { background-color: #faad14; }      /* Kuning */
    .stock-status.status-empty { background-color: #f5222d; }       /* Merah */
</style>

<div class="page-header">
    <h1>Check Product Stock</h1>
</div>

<div class="data-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Availability</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($product_stocks)): ?>
                <?php foreach ($product_stocks as $product): ?>
                    <tr>
                        <td><?php echo "P".str_pad($product['Product_ID'], 3, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($product['Name']); ?></td>
                        <td><?php echo htmlspecialchars($product['Category']); ?></td>
                        <td><?php echo htmlspecialchars($product['Stock_Level']); ?> Unit</td>
                        <td>
                            <?php
                                $stock_status = '';
                                $status_class = '';
                                // Menggunakan $product['Stock_Level'] untuk perbandingan
                                if ($product['Stock_Level'] > 50) {
                                    $stock_status = 'Available';
                                    $status_class = 'status-available';
                                } elseif ($product['Stock_Level'] > 0) {
                                    $stock_status = 'Low Stock';
                                    $status_class = 'status-low';
                                } else {
                                    $stock_status = 'Empty';
                                    $status_class = 'status-empty';
                                }
                                echo '<span class="stock-status ' . $status_class . '">' . $stock_status . '</span>';
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No product data available.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>