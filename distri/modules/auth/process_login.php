<?php
include '../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ... (kode validasi username & password tetap sama)
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT User_ID, Username, Name, Password, Role FROM Users_Table WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['Password'])) {
            session_regenerate_id();
            $_SESSION['user_id'] = $user['User_ID'];
            $_SESSION['username'] = $user['Username'];
            $_SESSION['name'] = $user['Name'];
            $_SESSION['role'] = $user['Role'];

            // DIUBAH: Langsung arahkan ke dashboard dengan pesan sukses
            header("Location: ../../dashboard.php?login_success=1");
            exit();
        }
    }

    // Jika gagal, kembali ke login dengan pesan error
    header("Location: ../../login.php?login_error=1");
    exit();
}
?>