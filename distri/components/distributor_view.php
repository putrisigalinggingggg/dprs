<?php
include 'config/database.php';

// Hitung total sales hari ini
$sales_today = 0;
$units_sold_today = 0;
$today = date('Y-m-d');

$query_today = $conn->prepare("SELECT SUM(Quantity) AS total_units, 
                                      SUM(Quantity * p.Price) AS total_sales
                               FROM salesdata_table s
                               JOIN product_table p ON s.Product_ID = p.Product_ID
                               WHERE s.Sales_Date = ? AND s.Status = 'Approved'");
$query_today->bind_param("s", $today);
$query_today->execute();
$result_today = $query_today->get_result()->fetch_assoc();
$query_today->close();

if ($result_today) {
    $sales_today = $result_today['total_sales'] ?? 0;
    $units_sold_today = $result_today['total_units'] ?? 0;
}

// Data grafik 7 hari terakhir
$sales_chart_labels = [];
$sales_chart_data = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $label = date('l', strtotime($date)); // Misal: Monday, Tuesday
    $sales_chart_labels[] = $label;

    $stmt = $conn->prepare("SELECT SUM(Quantity) AS total_units
                            FROM salesdata_table 
                            WHERE Sales_Date = ? AND Status = 'Approved'");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $sales_chart_data[] = $row['total_units'] ?? 0;
    $stmt->close();
}
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    /* Menambahkan sedikit style untuk form group yang mungkin Anda gunakan lagi */
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #555; }
    .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #d9d9d9; border-radius: 6px; font-size: 14px; box-sizing: border-box; }
</style>

<div class="page-header">
    <h1>Distributor Dashboard</h1>
</div>

<div class="stats-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <p class="stat-title">Today's Sales</p>
        <p class="stat-value">Rp <?php echo number_format($sales_today, 0, ',', '.'); ?></p>
    </div>
    <div class="stat-card">
        <p class="stat-title">Units Sold Today</p>
        <p class="stat-value"><?php echo $units_sold_today; ?></p>
    </div>
</div>

<div class="data-card">
    <h3>Last 7 Days Sales Graph (Units)</h3>
    <canvas id="distributorSalesChart"></canvas>
</div>

<script>
    const ctx = document.getElementById('distributorSalesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($sales_chart_labels); ?>,
            datasets: [{
                label: 'Units Sold',
                data: <?php echo json_encode($sales_chart_data); ?>,
                borderColor: '#1890ff',
                backgroundColor: 'rgba(24, 144, 255, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } },
            responsive: true,
        }
    });
</script>