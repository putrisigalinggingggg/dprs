<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Menyiapkan pesan notifikasi berdasarkan parameter GET
$notification_message = '';
$notification_type = ''; // 'success' atau 'error'

// Logika notifikasi registrasi
if (isset($_GET['register_success'])) {
    $notification_message = 'Registrasi berhasil! Silakan login.';
    $notification_type = 'success';
}
if (isset($_GET['register_error'])) {
    $notification_message = $_GET['register_error'];
    $notification_type = 'error';
}

// Logika notifikasi login (error & sukses)
if (isset($_GET['login_error'])) {
    $notification_message = 'Username atau password salah!';
    $notification_type = 'error';
}
// TAMBAHAN: Logika untuk notifikasi login sukses
if (isset($_GET['login_success'])) {
    $notification_message = 'Login berhasil! Mengarahkan ke dashboard...';
    $notification_type = 'success';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login & Register</title>
    <link rel="stylesheet" href="assets/css/auth-style.css">
</head>
<body>

    <div id="notification-container" class="notification-container"></div>

    <div class="container" id="container">
        <div class="form-container sign-up-container">
            <form action="modules/auth/process_register.php" method="POST">
                <h1>Create Account</h1>
                <input type="text" name="name" placeholder="Full Name" required />
                <input type="text" name="username" placeholder="Username" required />
                <input type="email" name="email" placeholder="Email" required />
                <select name="role" required>
                    <option value="" disabled selected>Select Your Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Sales Manager">Sales Manager</option>
                    <option value="Distributor">Distributor</option>
                </select>
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit">Register</button>
            </form>
        </div>

        <div class="form-container sign-in-container">
            <form action="modules/auth/process_login.php" method="POST">
                <h1>Login</h1>
                <input type="text" name="username" placeholder="Username" required />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit">Login</button>
            </form>
        </div>
        
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome Back!</h1>
                    <p>To stay connected, please log in with your account</p>
                    <button class="ghost" id="signIn">Login</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Hello, Friend!</h1>
                    <p>Enter your details and start your journey with us</p>
                    <button class="ghost" id="signUp">Register</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- Animasi slide form ---
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');
        signUpButton.addEventListener('click', () => container.classList.add("right-panel-active"));
        signInButton.addEventListener('click', () => container.classList.remove("right-panel-active"));

        // --- Notifikasi ---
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
            }, 5000);
        }

        // --- Logika Pemicu Notifikasi ---
        const notificationMessage = "<?php echo $notification_message; ?>";
        const notificationType = "<?php echo $notification_type; ?>";

        if (notificationMessage) {
            showNotification(notificationMessage, notificationType);
            
            // Cek jika error register, tampilkan form register
            if (notificationType === 'error' && "<?php echo isset($_GET['register_error']); ?>") {
                container.classList.add("right-panel-active");
            }

            // TAMBAHAN: Jika login sukses, redirect ke dashboard setelah 1.5 detik
            if (notificationType === 'success' && "<?php echo isset($_GET['login_success']); ?>") {
                setTimeout(() => {
                    window.location.href = 'dashboard.php';
                }, 1500); // 1.5 detik
            }
        }
    </script>

</body>
</html>