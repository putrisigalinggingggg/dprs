<?php
// --- Logika Notifikasi (tetap sama) ---
$notification_message = '';
$notification_type = '';
if (isset($_GET['approval_success'])) { $notification_message = $_GET['approval_success']; $notification_type = 'success'; }
if (isset($_GET['approval_error'])) { $notification_message = $_GET['approval_error']; $notification_type = 'error'; }

// --- Ambil nilai filter (tetap sama) ---
$search_id = $_GET['search_id'] ?? '';
$filter_distributor_id = $_GET['distributor_id'] ?? '';
$filter_status = $_GET['status'] ?? '';

// ====================================================================
// PERBAIKAN PADA QUERY SQL
// ====================================================================
$sql = "SELECT 
            s.Sales_ID, 
            s.Sales_Date, 
            s.Quantity, 
            s.Status,
            p.Name as ProductName,
            p.Price,
            u.Name as DistributorName -- Mengambil Nama dari Users_Table (u)
        FROM SalesData_Table s
        -- Hubungkan ke Distributor_Table untuk mendapatkan User_ID
        JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID
        -- Hubungkan ke Users_Table untuk mendapatkan Nama
        JOIN Users_Table u ON d.User_ID = u.User_ID
        -- Hubungkan ke Product_Table untuk mendapatkan info produk
        JOIN Product_Table p ON s.Product_ID = p.Product_ID
        WHERE 1=1";
// ====================================================================

$params = [];
$types = "";
if (!empty($search_id)) { $sql .= " AND s.Sales_ID = ?"; $params[] = $search_id; $types .= "i"; }
if (!empty($filter_distributor_id)) { $sql .= " AND s.Distributor_ID = ?"; $params[] = $filter_distributor_id; $types .= "i"; }
if (!empty($filter_status)) { $sql .= " AND s.Status = ?"; $params[] = $filter_status; $types .= "s"; }
$sql .= " ORDER BY s.Sales_Date DESC";
$stmt = $conn->prepare($sql);
if (!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();
$orders = [];
if ($result->num_rows > 0) { while($row = $result->fetch_assoc()) { $orders[] = $row; } }
$stmt->close();

// Ambil daftar distributor untuk filter dropdown
$distributors = [];
// Query ini juga diubah untuk mengambil nama dari Users_Table
$dist_result = $conn->query("SELECT d.Distributor_ID, u.Name FROM Distributor_Table d JOIN Users_Table u ON d.User_ID = u.User_ID");
while($row = $dist_result->fetch_assoc()) {
    $distributors[] = $row;
}

?>

<div class="page-header"> <h1>Approval</h1> </div>
<div id="notification-container" class="notification-container"></div>
<div class="data-card" style="margin-bottom: 24px;"> 
<form action="" method="GET" style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
    <input type="hidden" name="page" value="view_orders">
    
    <input type="search" name="search_id" placeholder="Search Sales ID..." value="<?php echo htmlspecialchars($search_id); ?>" style="padding: 8px; border-radius: 6px; border: 1px solid #d9d9d9; min-width: 200px;">
    
    <select name="distributor_id" style="padding: 8px; border-radius: 6px; border: 1px solid #d9d9d9;">
        <option value="">All Distributors</option>
        <?php foreach($distributors as $dist): ?>
            <option value="<?php echo $dist['Distributor_ID']; ?>" <?php echo ($filter_distributor_id == $dist['Distributor_ID']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($dist['Name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <select name="status" style="padding: 8px; border-radius: 6px; border: 1px solid #d9d9d9;">
        <option value="">All Status</option>
        <option value="Pending" <?php echo ($filter_status == 'Pending') ? 'selected' : ''; ?>>Pending</option>
        <option value="Approved" <?php echo ($filter_status == 'Approved') ? 'selected' : ''; ?>>Approved</option>
        <option value="Rejected" <?php echo ($filter_status == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
    </select>
    
    <button type="submit" class="add-new-btn">Cari</button>
</form>
</div>

<div class="data-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Sales ID</th>
                <th>Distributor</th>
                <th>Date</th>
                <th>Total (Rp)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong><?php echo "S-".str_pad($order['Sales_ID'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                        <td><?php echo htmlspecialchars($order['DistributorName']); ?></td>
                        <td><?php echo date("d F Y", strtotime($order['Sales_Date'])); ?></td>
                        <td><?php echo number_format($order['Price'] * $order['Quantity'], 0, ',', '.'); ?></td>
                        <td>
                            <?php 
                                $status = strtolower($order['Status']);
                                $status_class = 'status-' . $status;
                                echo '<span class="status-badge ' . $status_class . '">' . htmlspecialchars($order['Status']) . '</span>';
                            ?>
                        </td>
                        <td style="display: flex; gap: 5px;">
                            <?php if ($order['Status'] == 'Pending'): ?>
                                <form action="modules/sales/proses_approval_pesanan.php" method="POST">
                                    <input type="hidden" name="sales_id" value="<?php echo $order['Sales_ID']; ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="approve-btn">Approve</button>
                                </form>
                                <form action="modules/sales/proses_approval_pesanan.php" method="POST">
                                    <input type="hidden" name="sales_id" value="<?php echo $order['Sales_ID']; ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="reject-btn">Reject</button>
                                </form>
                            <?php else: ?>
                                <div style="display: flex; justify-content: center; align-items: center; width: 100%;">-</div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center;">Tidak ada data yang cocok dengan filter Anda.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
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
    }, 3000); // Hilang dalam 3 detik
}
</script>