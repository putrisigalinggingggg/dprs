<?php
include '../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'])) {

    $user_id = $_POST['user_id'];
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']); // Tambahkan kembali email
    $role = $_POST['role'];
    $password = trim($_POST['password']);

    // Cek duplikasi username/email, kecuali untuk user itu sendiri
    $stmt_check = $conn->prepare("SELECT User_ID FROM Users_Table WHERE (Username = ? OR Email = ?) AND User_ID != ?");
    $stmt_check->bind_param("ssi", $username, $email, $user_id);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows > 0) {
        header("Location: ../../dashboard.php?page=manage_users&edit_error=Username atau Email sudah digunakan.");
        exit();
    }
    $stmt_check->close();

    // Cek jika password diisi
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt_update = $conn->prepare("UPDATE Users_Table SET Name = ?, Username = ?, Email = ?, Role = ?, Password = ? WHERE User_ID = ?");
        $stmt_update->bind_param("sssssi", $name, $username, $email, $role, $hashed_password, $user_id);
    } else {
        $stmt_update = $conn->prepare("UPDATE Users_Table SET Name = ?, Username = ?, Email = ?, Role = ? WHERE User_ID = ?");
        $stmt_update->bind_param("ssssi", $name, $username, $email, $role, $user_id);
    }

    if ($stmt_update->execute()) {
        header("Location: ../../dashboard.php?page=manage_users&edit_success=Data pengguna berhasil diperbarui.");
    } else {
        header("Location: ../../dashboard.php?page=manage_users&edit_error=Gagal memperbarui data.");
    }
    $stmt_update->close();
}
?>