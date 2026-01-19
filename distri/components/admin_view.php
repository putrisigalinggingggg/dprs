<?php
// --- PENGAMBILAN DATA DINAMIS DARI DATABASE ---

// 1. DATA UNTUK KARTU STATISTIK
// Total Pendapatan (Bulan Ini)
$revenue_query = "SELECT SUM(p.Price * s.Quantity) as total_revenue 
                  FROM SalesData_Table s 
                  JOIN Product_Table p ON s.Product_ID = p.Product_ID 
                  WHERE MONTH(s.Sales_Date) = MONTH(CURDATE()) AND YEAR(s.Sales_Date) = YEAR(CURDATE())";
$revenue_result = $conn->query($revenue_query);
$total_revenue = ($revenue_result->num_rows > 0) ? $revenue_result->fetch_assoc()['total_revenue'] : 0;

// Jumlah Pesanan (Bulan Ini)
$orders_query = "SELECT COUNT(*) as total_orders 
                 FROM SalesData_Table 
                 WHERE MONTH(Sales_Date) = MONTH(CURDATE()) AND YEAR(Sales_Date) = YEAR(CURDATE())";
$orders_result = $conn->query($orders_query);
$total_orders = ($orders_result->num_rows > 0) ? $orders_result->fetch_assoc()['total_orders'] : 0;

// Distributor Aktif (yang melakukan penjualan bulan ini)
$distributors_query = "SELECT COUNT(DISTINCT Distributor_ID) as active_distributors 
                       FROM SalesData_Table 
                       WHERE MONTH(Sales_Date) = MONTH(CURDATE()) AND YEAR(Sales_Date) = YEAR(CURDATE())";
$distributors_result = $conn->query($distributors_query);
$active_distributors = ($distributors_result->num_rows > 0) ? $distributors_result->fetch_assoc()['active_distributors'] : 0;


// 2. DATA UNTUK GRAFIK BATANG (Penjualan per Distributor)
$bar_chart_query = "SELECT u.Name, SUM(p.Price * s.Quantity) as total_revenue
                    FROM SalesData_Table s
                    JOIN Product_Table p ON s.Product_ID = p.Product_ID
                    JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID
                    JOIN Users_Table u ON d.User_ID = u.User_ID
                    GROUP BY u.Name
                    ORDER BY total_revenue DESC";
$bar_chart_result = $conn->query($bar_chart_query);
$distributor_labels = [];
$distributor_sales_data = [];
if ($bar_chart_result->num_rows > 0) {
    while($row = $bar_chart_result->fetch_assoc()) {
        $distributor_labels[] = $row['Name'];
        $distributor_sales_data[] = $row['total_revenue'];
    }
}

// 3. DATA UNTUK GRAFIK PIE (Produk Terlaris)
$pie_chart_query = "SELECT p.Name, SUM(s.Quantity) as total_sold
                    FROM SalesData_Table s
                    JOIN Product_Table p ON s.Product_ID = p.Product_ID
                    GROUP BY p.Name
                    ORDER BY total_sold DESC
                    LIMIT 5";
$pie_chart_result = $conn->query($pie_chart_query);
$product_labels = [];
$product_sales_data = [];
if ($pie_chart_result->num_rows > 0) {
    while($row = $pie_chart_result->fetch_assoc()) {
        $product_labels[] = $row['Name'];
        $product_sales_data[] = $row['total_sold'];
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* Style untuk kartu statistik dan grafik */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }
    .stat-card {
        background-color: #fff;
        padding: 24px;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .stat-card .stat-title {
        font-size: 14px;
        color: #8c8c8c;
        margin: 0 0 8px 0;
    }
    .stat-card .stat-value {
        font-size: 30px;
        font-weight: 600;
        margin: 0;
    }
    .charts-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
    .chart-card {
        background-color: #fff;
        padding: 24px;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .chart-card h3 {
        margin-top: 0;
        margin-bottom: 20px;
    }
</style>

<div class="page-header">
    <h1>Admin Dashboard</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <p class="stat-title">Total income (This Month)</p>
        <p class="stat-value">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></p>
    </div>
    <div class="stat-card">
        <p class="stat-title">Total Orders</p>
        <p class="stat-value"><?php echo $total_orders; ?></p>
    </div>
    <div class="stat-card">
        <p class="stat-title">Total Active Distributors</p>
        <p class="stat-value"><?php echo $active_distributors; ?></p>
    </div>
</div>

<div class="charts-grid">
    <div class="chart-card">
        <h3>Sales by Distributor</h3>
        <canvas id="salesByDistributorChart"></canvas>
    </div>
    <div class="chart-card">
        <h3>Top Selling Products</h3>
        <canvas id="topProductsChart"></canvas>
    </div>
</div>

<script>
    // Grafik 1: Penjualan per Distributor (Bar Chart)
    const ctxBar = document.getElementById('salesByDistributorChart');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($distributor_labels); ?>,
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: <?php echo json_encode($distributor_sales_data); ?>,
                backgroundColor: 'rgba(24, 144, 255, 0.6)',
                borderColor: 'rgba(24, 144, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Grafik 2: Produk Terlaris (Pie Chart)
    const ctxPie = document.getElementById('topProductsChart');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($product_labels); ?>,
            datasets: [{
                label: 'Distribusi Penjualan',
                data: <?php echo json_encode($product_sales_data); ?>,
                backgroundColor: [
                    'rgba(24, 144, 255, 0.8)',
                    'rgba(82, 196, 26, 0.8)',
                    'rgba(250, 173, 20, 0.8)',
                    'rgba(255, 77, 79, 0.8)'
                ],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true
        }
    });
</script>