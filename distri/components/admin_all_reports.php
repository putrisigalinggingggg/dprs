<?php
include 'config/database.php'; // pastikan file koneksi disesuaikan

// Ambil nilai filter dari URL
$filter_start_date = $_GET['start_date'] ?? '';
$filter_end_date = $_GET['end_date'] ?? '';
$filter_status = $_GET['status'] ?? '';


// Siapkan query dasar
$sql = "SELECT 
            s.Sales_ID,
            CONCAT('REP-', d.Distributor_ID, '-', DATE_FORMAT(s.Sales_Date, '%Y%m%d')) as ReportID,
            u.Name AS DistributorName,
            s.Sales_Date,
            s.Status,
            s.Quantity,
            SUM(p.Price * s.Quantity) as TotalSales
        FROM SalesData_Table s
        JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID
        JOIN Users_Table u ON d.User_ID = u.User_ID
        JOIN Product_Table p ON s.Product_ID = p.Product_ID
        WHERE 1=1";

$params = [];
$types = "";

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
if (!empty($filter_status)) {
    $sql .= " AND LOWER(s.Status) = ?";
    $params[] = strtolower($filter_status);
    $types .= "s";
}

$sql .= " GROUP BY s.Sales_ID ORDER BY s.Sales_Date DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$reports = [];
while($row = $result->fetch_assoc()) {
    $reports[] = $row;
}
$stmt->close();

// --- Logika Notifikasi ---
$notification_message = '';
$notification_type = '';
if (isset($_GET['add_success'])) { $notification_message = $_GET['add_success']; $notification_type = 'success'; }
if (isset($_GET['add_error'])) { $notification_message = $_GET['add_error']; $notification_type = 'error'; }
if (isset($_GET['edit_success'])) { $notification_message = $_GET['edit_success']; $notification_type = 'success'; }
if (isset($_GET['edit_error'])) { $notification_message = $_GET['edit_error']; $notification_type = 'error'; }
if (isset($_GET['delete_success'])) { $notification_message = $_GET['delete_success']; $notification_type = 'success'; }
if (isset($_GET['delete_error'])) { $notification_message = $_GET['delete_error']; $notification_type = 'error'; }
?>

<style>
    .filter-form {
    display: flex;
    gap: 16px;
    align-items: center;
    }
    /* Menambahkan style untuk filter */
    .filters { display: flex; gap: 15px; align-items: center; }
    .filters label { font-size: 14px; color: #555; }
    .filters input[type="date"] {
        padding: 8px;
        border: 1px solid #d9d9d9;
        border-radius: 6px;
        font-family: 'Poppins', sans-serif;
    }
    /* Style untuk status badge */
    .status-badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500; }
    .status-approved { background-color: #f6ffed; color: #52c41a; }
    .status-pending { background-color: #fffbe6; color: #faad14; }
    .status-rejected { background-color: #fff1f0; color: #f5222d; }

    
    .modal-content {
    background: #fff;
    padding: 32px 24px;
    border-radius: 10px;
    min-width: 340px;
    max-width: 95vw;
    max-height: 90vh;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    align-items: stretch;
}




    
</style>

<div class="page-header">
    <h1>Semua Laporan Penjualan</h1>
    <?php
        // Membuat query string dari filter tanggal yang aktif
        $filter_params = [
            'start_date' => $filter_start_date,
            'end_date' => $filter_end_date,
            'status' => $filter_status
        ];
        $filter_query_string = http_build_query($filter_params);
    ?>
    <a href="download_admin_reports_pdf.php?<?= $filter_query_string ?>" target="_blank" class="add-new-btn">Download Reports (PDF)</a>

</div>
<div id="notification-container" class="notification-container"></div>
<div class="data-card">
<form action="" method="GET" class="filter-form">
    <input type="hidden" name="page" value="all_reports">

    <div class="filter-group">
        <label for="start_date">From:</label>
        <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($filter_start_date) ?>">
    </div>

    <div class="filter-group">
        <label for="end_date">To:</label>
        <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($filter_end_date) ?>">
    </div>

    <div class="filter-group">
        <label for="status">Status:</label>
        <select name="status" id="status" style="padding: 8px; border-radius: 6px;">
            <option value="">All</option>
            <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
            <option value="approved" <?= (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'selected' : '' ?>>Approved</option>
            <option value="rejected" <?= (isset($_GET['status']) && $_GET['status'] == 'rejected') ? 'selected' : '' ?>>Rejected</option>
        </select>
    </div>

    <button type="submit" class="add-new-btn">Filter</button>
</form>

</div>

<div class="data-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Distributor Name</th>
                <th>Report Date</th>
                <th>Total Sales</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($reports as $report): ?>
<tr>
    <td><?= htmlspecialchars($report['ReportID']) ?></td>
    <td><?= htmlspecialchars($report['DistributorName']) ?></td>
    <td><?= date("d F Y", strtotime($report['Sales_Date'])) ?></td>
    <td>Rp <?= number_format($report['TotalSales'], 0, ',', '.') ?></td>
    <td>
        <?php
        $status = strtolower($report['Status']);
        $status_class = 'status-' . $status;
        echo "<span class='status-badge $status_class'>" . htmlspecialchars($report['Status']) . "</span>";
        ?>
    </td>
    <td>
        <div class="action-buttons">
            <button
                type="button"
                class="action-btn edit-btn"
                data-id="<?= $report['Sales_ID'] ?>"
                data-distributor="<?= $report['DistributorName'] ?>"
                data-date="<?= $report['Sales_Date'] ?>"
                data-quantity="<?= $report['Quantity'] ?>"
                <?php if ($status === 'approved') echo 'hidden'; ?>
            >Edit</button>
            <button
                type="button"
                class="action-btn delete-btn"
                data-id="<?= isset($report['Sales_ID']) ? htmlspecialchars($report['Sales_ID']) : '' ?>"
                <?= (strtolower($report['Status']) === 'approved') ? 'hidden' : '' ?>
            >Delete</button>

        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>

    </table>

    
    <div class="modal-backdrop" id="editModalBackdrop"></div>
<div class="modal" id="editReportModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Reports</h3>
            <button class="modal-close-btn" id="closeEditModalBtn">&times;</button>
        </div>
        <form action="modules/reports/edit_reports.php" method="POST">
            <div class="modal-body">
                <input type="hidden" id="edit_sales_id" name="sales_id">
                
                <div class="form-group">
                    <label for="edit_distributor">Distributor Name</label>
                    <input type="text" id="edit_distributor" name="distributor" readonly>
                </div>
                
                <div class="form-group">
                    <label for="edit_date">Reports Date</label>
                    <input type="date" id="edit_date" name="sales_date" required>
                </div>

                <div class="form-group">
                    <label for="edit_quantity">Quantity Sold</label>
                    <input type="number" id="edit_quantity" name="quantity" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="add-new-btn">Save</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-backdrop" id="deleteModalBackdrop"></div>
<div class="modal" id="deleteConfirmModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Konfirmasi Hapus</h3>
            <button class="modal-close-btn" id="closeDeleteModalBtn">&times;</button>
        </div>
        <div class="modal-body">
            <p>Apakah Anda yakin ingin menghapus laporan ini?</p>
            <form id="deleteReportForm" action="modules/reports/delete_reports.php" method="POST">
                <input type="hidden" name="sales_id" id="delete_sales_id">
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" id="cancelDeleteBtn" class="action-btn">Batal</button>
            <button type="submit" form="deleteReportForm" class="action-btn delete-btn">Hapus</button>
        </div>
    </div>
</div>

<script>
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
    }, 3000);
}


document.addEventListener('DOMContentLoaded', function () {
    const editReportModal = document.getElementById('editReportModal');
    const closeEditModalBtn = document.getElementById('closeEditModalBtn');
    const editModalBackdrop = document.getElementById('editModalBackdrop');
    const editBtns = document.querySelectorAll('.edit-btn');
    const notificationMessage = <?= json_encode($notification_message) ?>;
    const notificationType = <?= json_encode($notification_type) ?>;

    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    const deleteModalBackdrop = document.getElementById('deleteModalBackdrop');
    const closeDeleteModalBtn = document.getElementById('closeDeleteModalBtn');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const deleteBtns = document.querySelectorAll('.delete-btn'); // Select all delete buttons

    let salesIdToDelete = null; // Variable to store the ID of the report to be deleted

    if (notificationMessage) showNotification(notificationMessage, notificationType);

    editBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_sales_id').value = btn.dataset.id;
            document.getElementById('edit_distributor').value = btn.dataset.distributor;

            let date = btn.dataset.date;
            let d = new Date(date);
            if (!isNaN(d)) date = d.toISOString().slice(0, 10);
            document.getElementById('edit_date').value = date;

            document.getElementById('edit_quantity').value = btn.dataset.quantity;

            editReportModal.classList.add('show');
            editModalBackdrop.classList.add('show');
        });
    });

    closeEditModalBtn.addEventListener('click', () => {
        editReportModal.classList.remove('show');
        editModalBackdrop.classList.remove('show');
    });

    editModalBackdrop.addEventListener('click', () => {
        editReportModal.classList.remove('show');
        editModalBackdrop.classList.remove('show');
    });

    // --- Delete Modal Logic ---
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', () => {
        salesIdToDelete = btn.dataset.id;

        if (!salesIdToDelete || salesIdToDelete === "undefined") {
            alert("Terjadi kesalahan: ID laporan tidak valid.");
            console.error("Gagal hapus, sales_id tidak valid:", salesIdToDelete);
            return;
        }

        document.getElementById('delete_sales_id').value = salesIdToDelete;
        deleteConfirmModal.classList.add('show');
        deleteModalBackdrop.classList.add('show');
    });

    });

    closeDeleteModalBtn.addEventListener('click', () => {
        deleteConfirmModal.classList.remove('show');
        deleteModalBackdrop.classList.remove('show');
    });

    cancelDeleteBtn.addEventListener('click', () => {
        deleteConfirmModal.classList.remove('show');
        deleteModalBackdrop.classList.remove('show');
    });

    deleteModalBackdrop.addEventListener('click', () => {
        deleteConfirmModal.classList.remove('show');
        deleteModalBackdrop.classList.remove('show');
    });
});

</script>