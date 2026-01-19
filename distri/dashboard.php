<?php
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Logika untuk menangkap notifikasi login sukses
$notification_message = '';
$notification_type = '';
if (isset($_GET['login_success'])) {
    $notification_message = 'Welcome back, ' . htmlspecialchars($username) . '!';
    $notification_type = 'success';
}

include 'includes/header.php';
?>

<div id="notification-container" class="notification-container"></div>

<div class="dashboard-container">
    <aside class="sidebar">
        <div class="logo">
            <i class="fa-solid"></i>
            <span style="font-weight: 700; font-size: 20px;">PT Surya Timur Makmur Company</span>
        </div>
        
        <nav>
            <?php
            $currentPage = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
            ?>

            <?php if ($role == 'Admin'): ?>
                <a href="dashboard.php" class="<?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="dashboard.php?page=manage_users" class="<?php echo ($currentPage == 'manage_users') ? 'active' : ''; ?>"><i class="fa-solid fa-users"></i>Users</a>
                <a href="dashboard.php?page=manage_products" class="<?php echo ($currentPage == 'manage_products') ? 'active' : ''; ?>"><i class="fa-solid fa-box-archive"></i>Products</a>
                <a href="dashboard.php?page=all_reports" class="<?php echo ($currentPage == 'all_reports') ? 'active' : ''; ?>"><i class="fa-solid fa-file-invoice"></i> All Reports</a>

            <?php elseif ($role == 'Sales Manager'): ?>
                <a href="dashboard.php" class="<?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="dashboard.php?page=sales_reports" class="<?php echo ($currentPage == 'sales_reports') ? 'active' : ''; ?>"><i class="fa-solid fa-file-alt"></i> Reports </a>
                <a href="dashboard.php?page=performance_stats" class="<?php echo ($currentPage == 'performance_stats') ? 'active' : ''; ?>"><i class="fa-solid fa-chart-line"></i> Statistics</a>
                <a href="dashboard.php?page=view_orders" class="<?php echo ($currentPage == 'view_orders') ? 'active' : ''; ?>"><i class="fa-solid fa-tasks"></i> Approval</a>

            <?php elseif ($role == 'Distributor'): ?>
                <a href="dashboard.php" class="<?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="dashboard.php?page=input_sales" class="<?php echo ($currentPage == 'input_sales') ? 'active' : ''; ?>"><i class="fa-solid fa-cart-plus"></i> Input Sales</a>
                <a href="dashboard.php?page=history" class="<?php echo ($currentPage == 'history') ? 'active' : ''; ?>"><i class="fa-solid fa-history"></i> Report History</a>
                <a href="dashboard.php?page=check_stock" class="<?php echo ($currentPage == 'check_stock') ? 'active' : ''; ?>"><i class="fa-solid fa-warehouse"></i> Check Stock</a>
            <?php endif; ?>
        </nav>

        <div class="logout-section">
            <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="main-content-area">
        <?php
        // DI SINI LETAK PERBAIKANNYA:
        // Ambil parameter 'page' dari URL. Jika tidak ada, set default ke string kosong.
        $page = isset($_GET['page']) ? $_GET['page'] : '';

        // Logika untuk memuat komponen berdasarkan role
        if ($role == 'Admin') {
            if ($page == 'manage_users') {
                include 'components/admin_manage_users.php';
            } elseif ($page == 'manage_products') {
                include 'components/admin_manage_products.php';
            } elseif ($page == 'all_reports') {
                include 'components/admin_all_reports.php';
            } else {
                // Tampilan default untuk Admin
                include 'components/admin_view.php'; 
            }
        } elseif ($role == 'Sales Manager') {
             // Logika untuk Sales Manager
            if ($page == 'sales_reports') {
                include 'components/sm_sales_reports.php';
            } elseif ($page == 'performance_stats') {
                include 'components/sm_performance_stats.php'; 
            } elseif ($page == 'view_orders') {
                include 'components/sm_view_orders.php';
            } else {
                // Tampilan default untuk Sales Manager
                include 'components/sales_manager_view.php';
            }
        } elseif ($role == 'Distributor') {
             // Logika untuk Distributor
            if ($page == 'input_sales') {
                include 'components/distributor_input_sales.php';
            } elseif ($page == 'history') {
                include 'components/distributor_history.php';
            } elseif ($page == 'check_stock') {
                // Buat file distributor_check_stock.php jika diperlukan
                include 'components/distributor_check_stock.php';
            } else {
                // Tampilan default untuk Distributor (Dashboard dengan grafik)
                include 'components/distributor_view.php';
            }
        }
        ?>
    </main>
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
        }, 3000); // Notifikasi hilang setelah 3 detik
    }

    const notificationMessage = "<?php echo $notification_message; ?>";
    const notificationType = "<?php echo $notification_type; ?>";

    if (notificationMessage) {
        showNotification(notificationMessage, notificationType);
    }
</script>