<?php
// --- PENGAMBILAN DATA DINAMIS & FILTER ---

// 1. Ambil nilai filter dari URL
$filter_distributor_id = $_GET['distributor_id'] ?? '';
$filter_start_date = $_GET['start_date'] ?? '';
$filter_end_date = $_GET['end_date'] ?? '';

// ====================================================================
// PERBAIKAN PADA QUERY SQL
// ====================================================================
$sql = "SELECT 
            s.Sales_ID, 
            s.Sales_Date, 
            s.Quantity,
            p.Product_ID, -- DITAMBAHKAN: Ambil Product_ID untuk tombol edit
            u.Name AS DistributorName,
            p.Name AS ProductName,
            (s.Quantity * p.Price) AS Revenue
        FROM SalesData_Table s
        JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID
        JOIN Users_Table u ON d.User_ID = u.User_ID
        JOIN Product_Table p ON s.Product_ID = p.Product_ID
        WHERE 1=1 AND s.Status != 'Rejected'";
// ====================================================================

$params = [];
$types = "";

// 3. Tambahkan kondisi filter secara dinamis
if (!empty($filter_distributor_id)) {
    $sql .= " AND s.Distributor_ID = ?";
    $params[] = $filter_distributor_id;
    $types .= "i";
}
if (!empty($filter_start_date)) {
    $sql .= " AND s.Sales_Date >= ?";
    $params[] = $filter_start_date;
    $types .= "s";
}
if (!empty($filter_end_date)) {
    $sql .= " AND s.Sales_Date <= ?";
    $params[] = $filter_end_date;
    $types .= "s";
}

$sql .= " ORDER BY s.Sales_Date DESC";

// 4. Eksekusi query
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$sales_reports = [];
while($row = $result->fetch_assoc()) {
    $sales_reports[] = $row;
}
$stmt->close();

// Ambil daftar distributor untuk filter dropdown
$distributors = [];
$dist_result = $conn->query("SELECT d.Distributor_ID, u.Name FROM Distributor_Table d JOIN Users_Table u ON d.User_ID = u.User_ID ORDER BY u.Name ASC");
while($row = $dist_result->fetch_assoc()) {
    $distributors[] = $row;
}

// Tambahkan penanganan notifikasi baru:
    if (isset($_GET['edit_success'])) { $notification_message = $_GET['edit_success']; $notification_type = 'success';}
    if (isset($_GET['edit_error'])) { $notification_message = $_GET['edit_error']; $notification_type = 'error';}
    if (isset($_GET['delete_success'])) { $notification_message = $_GET['delete_success']; $notification_type = 'success';}
    if (isset($_GET['delete_error'])) { $notification_message = $_GET['delete_error']; $notification_type = 'error';}
    
    // Ambil daftar produk untuk dropdown di modal edit
    $products = [];
    $prod_result = $conn->query("SELECT Product_ID, Name FROM Product_Table ORDER BY Name ASC");
    while($row = $prod_result->fetch_assoc()){
        $products[] = $row;
    }
?>

<div class="page-header">
    <h1>Detailed Sales Report</h1>
    <?php
        // Membuat query string dari filter yang aktif untuk dibawa ke link download
        $filter_params = [
            'distributor_id' => $filter_distributor_id,
            'start_date' => $filter_start_date,
            'end_date' => $filter_end_date
        ];
        // http_build_query akan mengubah array menjadi format URL (cth: distributor_id=1&start_date=...)
        $filter_query_string = http_build_query($filter_params);
    ?>
    <a href="download_laporan_pdf.php?<?php echo $filter_query_string; ?>" target="_blank" class="add-new-btn">Download Reports (PDF)</a>
</div>

<div class="data-card" style="margin-bottom: 24px;">
    <form action="" method="GET" class="filter-bar">
        <input type="hidden" name="page" value="sales_reports">
        
        <div class="filter-group">
            <select name="distributor_id">
                <option value="">All Distributor</option>
                <?php foreach($distributors as $dist): ?>
                    <option value="<?php echo $dist['Distributor_ID']; ?>" <?php echo ($filter_distributor_id == $dist['Distributor_ID']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dist['Name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="start_date">From:</label>
            <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($filter_start_date); ?>">
        </div>

        <div class="filter-group">
            <label for="end_date">To:</label>
            <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($filter_end_date); ?>">
        </div>
        
        <button type="submit" class="add-new-btn">Filter</button>
    </form>
</div>

<div class="data-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Transaction ID</th>
                <th>Date</th>
                <th>Distributor</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Revenue (Rp)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($sales_reports)): ?>
                <?php foreach ($sales_reports as $report): ?>
                    <tr>
                        <td><?php echo "TRX-".str_pad($report['Sales_ID'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo date("d M Y", strtotime($report['Sales_Date'])); ?></td>
                        <td><?php echo htmlspecialchars($report['DistributorName']); ?></td>
                        <td><?php echo htmlspecialchars($report['ProductName']); ?></td>
                        <td><?php echo htmlspecialchars($report['Quantity']); ?></td>
                        <td><?php echo number_format($report['Revenue'], 0, ',', '.'); ?></td>
                        <td style="display: flex; gap: 5px;">
                            <button class="action-btn edit-btn"
                                    data-id="<?php echo $report['Sales_ID']; ?>"
                                    data-productid="<?php echo $report['Product_ID']; ?>"
                                    data-quantity="<?php echo $report['Quantity']; ?>"
                                    data-date="<?php echo $report['Sales_Date']; ?>">
                                Edit
                            </button>
                            <button
                            type="button"
                            class="action-btn delete-btn"
                            data-id="<?= $report['Sales_ID'] ?>"
                            data-date="<?= $report['Sales_Date'] ?>">
                            Delete
                        </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align:center;">No sales report data matches your filter.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="modal-backdrop" id="editSaleModalBackdrop"></div>
<div class="modal" id="editSaleModal">
    <div class="modal-header">
        <h3>Edit Sales Report</h3>
        <button class="modal-close-btn" id="closeEditSaleModalBtn">&times;</button>
    </div>
    <form action="modules/sales/proses_edit_penjualan.php" method="POST">
        <div class="modal-body">
            <input type="hidden" id="edit_sales_id" name="sales_id">
            <div class="form-group">
                <label for="edit_product">Product</label>
                <select id="edit_product" name="product_id" required>
                    <?php foreach ($products as $product): ?>
                        <option value="<?php echo $product['Product_ID']; ?>"><?php echo htmlspecialchars($product['Name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="edit_quantity">Quantity</label>
                <input type="number" id="edit_quantity" name="quantity" required min="1">
            </div>
            <div class="form-group">
                <label for="edit_date">Date</label>
                <input type="date" id="edit_date" name="sale_date" required>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="add-new-btn">Save</button>
        </div>
    </form>
</div>
<div class="modal-backdrop" id="deleteSaleModalBackdrop"></div>
<div class="modal" id="deleteSaleModal">
    <div class="modal-header">
        <h3>Confirm Delete</h3>
        <button class="modal-close-btn" id="closeDeleteSaleModalBtn">&times;</button>
    </div>
    <form id="deleteSaleForm" action="modules/sales/proses_hapus_penjualan.php" method="POST">
        <div class="modal-body">
            <p id="deleteSaleText">Are you sure you want to delete this sales report?</p>
            <input type="hidden" name="sales_id" id="delete_sales_id">
        </div>
        <div class="modal-footer">
            <button type="button" class="action-btn" id="cancelDeleteSaleBtn">Cancel</button>
            <button type="submit" class="action-btn delete-btn">Delete</button>
        </div>
    </form>
</div>

<script>
    // ... (Fungsi showNotification Anda) ...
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
    // JavaScript untuk Modal Edit
    const editSaleModal = document.getElementById('editSaleModal');
    const closeEditSaleModalBtn = document.getElementById('closeEditSaleModalBtn');
    const editSaleModalBackdrop = document.getElementById('editSaleModalBackdrop');
    const editSaleBtns = document.querySelectorAll('.edit-btn');

    editSaleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_sales_id').value = btn.dataset.id;
            document.getElementById('edit_product').value = btn.dataset.productid;
            document.getElementById('edit_quantity').value = btn.dataset.quantity;
            document.getElementById('edit_date').value = btn.dataset.date;
            
            editSaleModal.classList.add('show');
            editSaleModalBackdrop.classList.add('show');
        });
    });

    function closeEditModal() {
        editSaleModal.classList.remove('show');
        editSaleModalBackdrop.classList.remove('show');
    }
    closeEditSaleModalBtn.addEventListener('click', closeEditModal);
    editSaleModalBackdrop.addEventListener('click', closeEditModal);

    // === Modal Delete Logic ===
const deleteSaleBtns = document.querySelectorAll('.delete-btn');
const deleteSaleModal = document.getElementById('deleteSaleModal');
const deleteSaleBackdrop = document.getElementById('deleteSaleModalBackdrop');
const deleteSaleForm = document.getElementById('deleteSaleForm');
const deleteSaleInput = document.getElementById('delete_sales_id');
const deleteSaleText = document.getElementById('deleteSaleText');
const closeDeleteSaleModalBtn = document.getElementById('closeDeleteSaleModalBtn');
const cancelDeleteSaleBtn = document.getElementById('cancelDeleteSaleBtn');

deleteSaleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const salesId = btn.dataset.id;
        const salesDate = btn.dataset.date;
        deleteSaleInput.value = salesId;
        deleteSaleText.innerText = `Are you sure you want to delete sales report dated ${salesDate}? Stock will be restored.`;

        deleteSaleModal.classList.add('show');
        deleteSaleBackdrop.classList.add('show');
    });
});

closeDeleteSaleModalBtn.addEventListener('click', () => {
    deleteSaleModal.classList.remove('show');
    deleteSaleBackdrop.classList.remove('show');
});
cancelDeleteSaleBtn.addEventListener('click', () => {
    deleteSaleModal.classList.remove('show');
    deleteSaleBackdrop.classList.remove('show');
});
deleteSaleBackdrop.addEventListener('click', () => {
    deleteSaleModal.classList.remove('show');
    deleteSaleBackdrop.classList.remove('show');
});

</script>