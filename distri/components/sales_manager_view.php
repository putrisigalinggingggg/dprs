<?php
// --- PENGAMBILAN DATA DINAMIS DARI DATABASE ---

// Filter tambahan untuk hanya mengambil data yang sudah disetujui
$approved_only_filter = "AND s.Status = 'Approved'";

// 1. DATA KARTU STATISTIK (BULAN INI)
$current_month_filter = "WHERE MONTH(s.Sales_Date) = MONTH(CURDATE()) AND YEAR(s.Sales_Date) = YEAR(CURDATE())";

// Total Pendapatan Bulan Ini (hanya yang approved)
$revenue_query = "SELECT SUM(p.Price * s.Quantity) as total_revenue FROM SalesData_Table s JOIN Product_Table p ON s.Product_ID = p.Product_ID $current_month_filter $approved_only_filter";
$revenue_result = $conn->query($revenue_query);
$total_revenue_month = ($revenue_result->num_rows > 0) ? $revenue_result->fetch_assoc()['total_revenue'] : 0;

// Distributor Performa Terbaik Bulan Ini (hanya yang approved)
$top_dist_query = "SELECT u.Name, SUM(p.Price * s.Quantity) as total_revenue FROM SalesData_Table s JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID JOIN Users_Table u ON d.User_ID = u.User_ID JOIN Product_Table p ON s.Product_ID = p.Product_ID $current_month_filter $approved_only_filter GROUP BY u.Name ORDER BY total_revenue DESC LIMIT 1";
$top_dist_result = $conn->query($top_dist_query);
$top_distributor_month = ($top_dist_result->num_rows > 0) ? $top_dist_result->fetch_assoc()['Name'] : 'N/A';

// Produk Terlaris Bulan Ini (hanya yang approved)
$top_prod_query = "SELECT p.Name, SUM(s.Quantity) as total_sold FROM SalesData_Table s JOIN Product_Table p ON s.Product_ID = p.Product_ID $current_month_filter $approved_only_filter GROUP BY p.Name ORDER BY total_sold DESC LIMIT 1";
$top_prod_result = $conn->query($top_prod_query);
$best_selling_product_month = ($top_prod_result->num_rows > 0) ? $top_prod_result->fetch_assoc()['Name'] : 'N/A';


// 2. DATA GRAFIK TREN PENJUALAN (7 HARI TERAKHIR, hanya yang approved)
$trend_query = "SELECT DATE(Sales_Date) as sales_day, SUM(p.Price * s.Quantity) as daily_revenue 
                FROM SalesData_Table s 
                JOIN Product_Table p ON s.Product_ID = p.Product_ID 
                WHERE s.Sales_Date >= CURDATE() - INTERVAL 7 DAY AND s.Status = 'Approved'
                GROUP BY sales_day 
                ORDER BY sales_day ASC";
$trend_result = $conn->query($trend_query);
$trend_labels = [];
$trend_data = [];
if ($trend_result->num_rows > 0) {
    while($row = $trend_result->fetch_assoc()) {
        $trend_labels[] = date("d M", strtotime($row['sales_day']));
        $trend_data[] = $row['daily_revenue'];
    }
}


// 3. DATA TABEL AKTIVITAS TERBARU (hanya yang approved)
$recent_query = "SELECT u.Name as DistributorName, (s.Quantity * p.Price) as total, s.Sales_Date 
                 FROM SalesData_Table s
                 JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID
                 JOIN Users_Table u ON d.User_ID = u.User_ID
                 JOIN Product_Table p ON s.Product_ID = p.Product_ID
                 WHERE s.Status = 'Approved'
                 ORDER BY s.Sales_Date DESC, s.Sales_ID DESC
                 LIMIT 5";
$recent_result = $conn->query($recent_query);
$recent_activities = [];
if ($recent_result->num_rows > 0) {
    while($row = $recent_result->fetch_assoc()) {
        $recent_activities[] = $row;
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="page-header">
    <h1>Sales Manager Dashboard</h1>
</div>

<div class="stats-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <p class="stat-title">Total Revenue (This Month)</p>
        <p class="stat-value">Rp <?php echo number_format($total_revenue_month, 0, ',', '.'); ?></p>
    </div>
    <div class="stat-card">
        <p class="stat-title">Top Performing Distributor</p>
        <p class="stat-value"><?php echo htmlspecialchars($top_distributor_month); ?></p>
    </div>
    <div class="stat-card">
        <p class="stat-title">Best Selling Product (This Month)</p>
        <p class="stat-value"><?php echo htmlspecialchars($best_selling_product_month); ?></p>
    </div>
</div>

<div class="distributor-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: flex-start;">
    <div class="data-card">
        <h3>Sales Trend (Last 7 Days)</h3>
        <canvas id="salesTrendChart"></canvas>
    </div>

    <div class="data-card">
        <h3>Recent Activities</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Distributor</th>
                    <th>Total (Rp)</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                 <?php if (!empty($recent_activities)): ?>
                    <?php foreach ($recent_activities as $activity): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($activity['DistributorName']); ?></td>
                        <td><?php echo number_format($activity['total'], 0, ',', '.'); ?></td>
                        <td><?php echo date("d M Y", strtotime($activity['Sales_Date'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center;">No sales activity yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    const ctxTrend = document.getElementById('salesTrendChart');
    if (ctxTrend) {
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($trend_labels); ?>,
                datasets: [{
                    label: 'Total Penjualan',
                    data: <?php echo json_encode($trend_data); ?>,
                    borderColor: '#1890ff',
                    backgroundColor: 'rgba(24, 144, 255, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                scales: { y: { beginAtZero: false } },
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });
    }
</script>