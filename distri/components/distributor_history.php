<?php
// --- Blok PHP untuk Notifikasi dan Pengambilan Data ---
$notification_message = ''; $notification_type = '';
if (isset($_GET['revision_success'])) { $notification_message = $_GET['revision_success']; $notification_type = 'success'; }
if (isset($_GET['revision_error'])) { $notification_message = $_GET['revision_error']; $notification_type = 'error'; }

$user_id = $_SESSION['user_id'];
$report_history = [];
$stmt_dist = $conn->prepare("SELECT Distributor_ID FROM Distributor_Table WHERE User_ID = ?");
$stmt_dist->bind_param("i", $user_id);
$stmt_dist->execute();
$result_dist = $stmt_dist->get_result();

if ($result_dist->num_rows > 0) {
    $distributor_id = $result_dist->fetch_assoc()['Distributor_ID'];

    // DIUBAH: Query sekarang mengambil transaksi individual, bukan ringkasan harian
    $sql = "SELECT 
                s.Sales_ID,
                s.Sales_Date,
                s.Status,
                s.Quantity,
                p.Product_ID,
                p.Name as ProductName
            FROM SalesData_Table s
            JOIN Product_Table p ON s.Product_ID = p.Product_ID
            WHERE s.Distributor_ID = ? 
            ORDER BY s.Sales_Date DESC";
    
    $stmt_reports = $conn->prepare($sql);
    $stmt_reports->bind_param("i", $distributor_id);
    $stmt_reports->execute();
    $result_reports = $stmt_reports->get_result();
    if ($result_reports->num_rows > 0) {
        while($row = $result_reports->fetch_assoc()) {
            $report_history[] = $row;
        }
    }
}
$stmt_dist->close();

// Ambil daftar produk untuk dropdown di modal revisi
$products = [];
$prod_result = $conn->query("SELECT Product_ID, Name FROM Product_Table ORDER BY Name ASC");
while($row = $prod_result->fetch_assoc()){
    $products[] = $row;
}
?>

<div class="page-header"> <h1>My Report History</h1> </div>
<div class="data-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Sales ID</th>
                <th>Date</th>
                <th>Product</th>
                <th>Units Sold</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($report_history)): ?>
                <?php foreach ($report_history as $report): ?>
                    <tr>
                        <td><?php echo "TRX-".str_pad($report['Sales_ID'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo date("d F Y", strtotime($report['Sales_Date'])); ?></td>
                        <td><?php echo htmlspecialchars($report['ProductName']); ?></td>
                        <td><?php echo htmlspecialchars($report['Quantity']); ?></td>
                        <td>
                            <?php 
                                $status = strtolower($report['Status']);
                                $status_class = 'status-' . $status;
                                echo '<span class="status-badge ' . $status_class . '">' . htmlspecialchars($report['Status']) . '</span>';
                            ?>
                        </td>
                        <td>
                            <?php if ($report['Status'] == 'Rejected'): ?>
                                <button class="action-btn revise-btn" 
                                        data-id="<?php echo $report['Sales_ID']; ?>"
                                        data-productid="<?php echo $report['Product_ID']; ?>"
                                        data-quantity="<?php echo $report['Quantity']; ?>"
                                        data-date="<?php echo $report['Sales_Date']; ?>">
                                    Revise
                                </button>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align: center;">You don't have any report history yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="modal-backdrop" id="reviseSaleModalBackdrop"></div>
<div class="modal" id="reviseSaleModal">
    <div class="modal-header"><h3>Revise Sales Report</h3><button class="modal-close-btn" id="closeReviseSaleModalBtn">&times;</button></div>
    <form action="modules/sales/proses_revisi_penjualan.php" method="POST">
        <div class="modal-body">
            <input type="hidden" id="revise_sales_id" name="sales_id">
            <div class="form-group"><label for="revise_product">Product</label><select id="revise_product" name="product_id" required>
                <?php foreach ($products as $product): ?><option value="<?php echo $product['Product_ID']; ?>"><?php echo htmlspecialchars($product['Name']); ?></option><?php endforeach; ?>
            </select></div>
            <div class="form-group"><label for="revise_quantity">New Quantity</label><input type="number" id="revise_quantity" name="quantity" required min="1"></div>
            <div class="form-group"><label for="revise_date">New Date</label><input type="date" id="revise_date" name="sale_date" required></div>
        </div>
        <div class="modal-footer"><button type="submit" class="add-new-btn">Submit Revision</button></div>
    </form>
</div>

<script>
    // ... (Fungsi showNotification() Anda) ...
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
    // JavaScript untuk Modal Revisi
    const reviseSaleModal = document.getElementById('reviseSaleModal');
    const closeReviseSaleModalBtn = document.getElementById('closeReviseSaleModalBtn');
    const reviseSaleModalBackdrop = document.getElementById('reviseSaleModalBackdrop');
    const reviseBtns = document.querySelectorAll('.revise-btn');

    reviseBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Mengambil semua data dari tombol yang diklik
            document.getElementById('revise_sales_id').value = btn.dataset.id;
            document.getElementById('revise_product').value = btn.dataset.productid;
            document.getElementById('revise_quantity').value = btn.dataset.quantity;
            document.getElementById('revise_date').value = btn.dataset.date;
            
            reviseSaleModal.classList.add('show');
            reviseSaleModalBackdrop.classList.add('show');
        });
    });

    function closeReviseModal() {
        reviseSaleModal.classList.remove('show');
        reviseSaleModalBackdrop.classList.remove('show');
    }
    closeReviseSaleModalBtn.addEventListener('click', closeReviseModal);
    reviseSaleModalBackdrop.addEventListener('click', closeReviseModal);
</script>