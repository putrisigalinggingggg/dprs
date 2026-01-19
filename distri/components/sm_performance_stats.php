<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
// --- PENGAMBILAN DATA DINAMIS DARI DATABASE ---

// Filter tambahan untuk hanya mengambil data yang sudah disetujui
$approved_only_filter = "AND s.Status = 'Approved'";

// 1. DATA KARTU STATISTIK (BULAN INI)
$current_month_filter = "WHERE MONTH(s.Sales_Date) = MONTH(CURDATE()) AND YEAR(s.Sales_Date) = YEAR(CURDATE())";

// Kategori Teratas (hanya dari penjualan yang 'Approved')
$top_category_query = "SELECT p.Category, SUM(s.Quantity) as total_sold FROM SalesData_Table s JOIN Product_Table p ON s.Product_ID = p.Product_ID $current_month_filter $approved_only_filter GROUP BY p.Category ORDER BY total_sold DESC LIMIT 1";
$top_category_result = $conn->query($top_category_query);
$top_category = ($top_category_result->num_rows > 0) ? $top_category_result->fetch_assoc()['Category'] : 'N/A';

// Rata-rata Nilai Pesanan (hanya dari penjualan yang 'Approved')
$avg_order_query = "SELECT AVG(p.Price * s.Quantity) as avg_value FROM SalesData_Table s JOIN Product_Table p ON s.Product_ID = p.Product_ID $current_month_filter $approved_only_filter";
$avg_order_result = $conn->query($avg_order_query);
$avg_order_value = ($avg_order_result->num_rows > 0) ? $avg_order_result->fetch_assoc()['avg_value'] : 0;

// 2. DATA UNTUK GRAFIK PIE (hanya dari penjualan yang 'Approved')
$pie_chart_query = "SELECT p.Name, SUM(s.Quantity) as total_sold FROM SalesData_Table s JOIN Product_Table p ON s.Product_ID = p.Product_ID WHERE s.Status = 'Approved' GROUP BY p.Name ORDER BY total_sold DESC LIMIT 5";
$pie_chart_result = $conn->query($pie_chart_query);
$top_product_labels = [];
$top_product_data = [];
if ($pie_chart_result->num_rows > 0) {
    while($row = $pie_chart_result->fetch_assoc()) {
        $top_product_labels[] = $row['Name'];
        $top_product_data[] = $row['total_sold'];
    }
}

// 3. DATA UNTUK GRAFIK BATANG (hanya dari penjualan yang 'Approved')
$bar_chart_query = "SELECT 
                        u.Name,
                        SUM(p.Price * s.Quantity) as total_revenue
                    FROM SalesData_Table s
                    JOIN Product_Table p ON s.Product_ID = p.Product_ID
                    JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID
                    JOIN Users_Table u ON d.User_ID = u.User_ID
                    WHERE s.Status = 'Approved'
                    GROUP BY u.Name
                    ORDER BY total_revenue DESC";
$bar_chart_result = $conn->query($bar_chart_query);
$distributor_perf_labels = [];
$distributor_perf_data = [];
if ($bar_chart_result->num_rows > 0) {
    while($row = $bar_chart_result->fetch_assoc()) {
        $distributor_perf_labels[] = $row['Name'];
        $distributor_perf_data[] = $row['total_revenue'];
    }
}

// --- Perhitungan Pertumbuhan Bulanan (hanya dari penjualan yang 'Approved') ---
$current_month_query = "SELECT SUM(p.Price * s.Quantity) as total FROM SalesData_Table s JOIN Product_Table p ON s.Product_ID = p.Product_ID $current_month_filter $approved_only_filter";
$current_month_result = $conn->query($current_month_query)->fetch_assoc();
$current_month_revenue = $current_month_result['total'] ?? 0;

$previous_month_query = "SELECT SUM(p.Price * s.Quantity) as total FROM SalesData_Table s JOIN Product_Table p ON s.Product_ID = p.Product_ID WHERE MONTH(s.Sales_Date) = MONTH(CURDATE() - INTERVAL 1 MONTH) AND YEAR(s.Sales_Date) = YEAR(CURDATE() - INTERVAL 1 MONTH) AND s.Status = 'Approved'";
$previous_month_result = $conn->query($previous_month_query)->fetch_assoc();
$previous_month_revenue = $previous_month_result['total'] ?? 0;

$monthly_growth = "N/A"; 
$growth_class = '';
if ($previous_month_revenue > 0) {
    $growth_percentage = (($current_month_revenue - $previous_month_revenue) / $previous_month_revenue) * 100;
    $monthly_growth = sprintf('%+.1f%%', $growth_percentage);
    if ($growth_percentage > 0) { $growth_class = 'text-success'; } 
    elseif ($growth_percentage < 0) { $growth_class = 'text-danger'; }
} elseif ($current_month_revenue > 0) {
    $monthly_growth = "New";
    $growth_class = 'text-success';
}
?>

<div class="page-header">
    <h1>Sales Performance Statistics</h1>
</div>

<div class="stats-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <p class="stat-title">Growth (This Month)</p>
        <p class="stat-value <?php echo $growth_class; ?>"><?php echo htmlspecialchars($monthly_growth); ?></p>
    </div>
    <div class="stat-card">
        <p class="stat-title">Top Category</p>
        <p class="stat-value"><?php echo htmlspecialchars($top_category); ?></p>
    </div>
    <div class="stat-card">
        <p class="stat-title">Average Order Value</p>
        <p class="stat-value">Rp <?php echo number_format($avg_order_value, 0, ',', '.'); ?></p>
    </div>
</div>

<div class="charts-grid" style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
    <div class="data-card">
        <h3>Top Selling Products (Units)</h3>
        <canvas id="topProductsPieChart"></canvas>
    </div>
    <div class="data-card">
        <h3>Sales Performance by Distributor (Rp)</h3>
        <canvas id="distributorPerformanceBarChart"></canvas>
    </div>
</div>

<script>
    // Data dari PHP diubah ke format JavaScript
    const topProductLabels = <?php echo json_encode($top_product_labels); ?>;
    const topProductData = <?php echo json_encode($top_product_data); ?>;
    const distributorPerfLabels = <?php echo json_encode($distributor_perf_labels); ?>;
    const distributorPerfData = <?php echo json_encode($distributor_perf_data); ?>;

    // Grafik 1: Produk Terlaris (Pie Chart)
    const ctxPie = document.getElementById('topProductsPieChart');
    if (ctxPie) {
        new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: topProductLabels,
                datasets: [{
                    label: 'Jumlah Unit Terjual',
                    data: topProductData,
                    backgroundColor: ['#1890ff', '#52c41a', '#faad14', '#ff4d4f', '#d9d9d9'],
                }]
            },
            options: { responsive: true, maintainAspectRatio: true }
        });
    }

    // Grafik 2: Performa Distributor (Bar Chart)
    const ctxBar = document.getElementById('distributorPerformanceBarChart');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: distributorPerfLabels,
                datasets: [{
                    label: 'Total Penjualan',
                    data: distributorPerfData,
                    backgroundColor: 'rgba(24, 144, 255, 0.7)',
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } },
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });
    }
</script>