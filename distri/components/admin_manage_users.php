<?php
$sql = "SELECT User_ID, Name, Username, Email, Role FROM Users_Table ORDER BY User_ID DESC";
$result = $conn->query($sql);

$users = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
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

<div class="page-header">
    <h1>User Management</h1>
    <button class="add-new-btn" id="addUserBtn">+ Add New User</button>
</div>

<div class="data-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['User_ID']); ?></td>
                        <td><?php echo htmlspecialchars($user['Name']); ?></td>
                        <td><?php echo htmlspecialchars($user['Username']); ?></td>
                        <td><?php echo htmlspecialchars($user['Role']); ?></td>
                        <td style="display: flex; gap: 5px;">
                            <button class="action-btn edit-btn" 
                                data-id="<?php echo $user['User_ID']; ?>"
                                data-name="<?php echo htmlspecialchars($user['Name']); ?>"
                                data-username="<?php echo htmlspecialchars($user['Username']); ?>"
                                data-email="<?php echo htmlspecialchars($user['Email']); ?>"
                                data-role="<?php echo htmlspecialchars($user['Role']); ?>">
                            Edit
                            </button>
                            <form action="modules/auth/process_delete_user.php" method="POST" class="delete-form">
                                <input type="hidden" name="user_id" value="<?php echo $user['User_ID']; ?>">
                                <input type="hidden" name="role" value="<?php echo $user['Role']; ?>">
                                <button type="button" class="action-btn delete-btn show-delete-modal" data-username="<?php echo htmlspecialchars($user['Username']); ?>">Delete</button>
                            </form>

                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No user data available.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<div class="modal-backdrop" id="addModalBackdrop"></div>
<div class="modal" id="addUserModal">
    <div class="modal-header">
        <h3>Add New User</h3>
        <button class="modal-close-btn" id="closeModalBtn">&times;</button>
    </div>
    <form action="modules/auth/process_add_user.php" method="POST">
        <div class="modal-body">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="Admin">Admin</option>
                    <option value="Sales Manager">Sales Manager</option>
                    <option value="Distributor">Distributor</option>
                </select>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="add-new-btn">Save</button>
        </div>
    </form>
</div>

<div class="modal-backdrop" id="editModalBackdrop"></div>
<div class="modal" id="editUserModal">
    <div class="modal-header">
        <h3>Edit Users</h3>
        <button class="modal-close-btn" id="closeEditModalBtn">&times;</button>
    </div>
    <form action="modules/auth/process_edit_user.php" method="POST">
        <div class="modal-body">
            <input type="hidden" id="edit_user_id" name="user_id">

            <div class="form-group">
                <label for="edit_name">Full Name</label>
                <input type="text" id="edit_name" name="name" required>
            </div>
            <div class="form-group">
                <label for="edit_username">Username</label>
                <input type="text" id="edit_username" name="username" required>
            </div>
            <div class="form-group">
                <label for="edit_email">Email</label>
                <input type="email" id="edit_email" name="email" required>
            </div>
            <div class="form-group">
                <label for="edit_role">Role</label>
                <select id="edit_role" name="role" required>
                    <option value="Admin">Admin</option>
                    <option value="Sales Manager">Sales Manager</option>
                    <option value="Distributor">Distributor</option>
                </select>
            </div>
            <div class="form-group">
                <label for="edit_password">New Password</label>
                <input type="password" id="edit_password" name="password" placeholder="Leave blank if not changed">
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="add-new-btn">Save</button>
        </div>
    </form>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal-backdrop" id="deleteModalBackdrop"></div>
<div class="modal" id="deleteConfirmModal">
    <div class="modal-header">
        <h3>Confirm Deletion</h3>
        <button class="modal-close-btn" id="closeDeleteModalBtn">&times;</button>
    </div>
    <div class="modal-body">
        <p id="deleteConfirmText">Are you sure you want to delete this user?</p>
    </div>
    <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 8px;">
        <button id="cancelDeleteBtn" class="action-btn">Cancel</button>
        <button id="confirmDeleteBtn" class="action-btn delete-btn">Delete</button>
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
        }, 3000); // Notifikasi hilang setelah 3 detik
    }

    const notificationMessage = "<?php echo $notification_message; ?>";
    const notificationType = "<?php echo $notification_type; ?>";

    if (notificationMessage) {
        showNotification(notificationMessage, notificationType);
    }
    // --- JavaScript untuk mengontrol Modal ---

    const addUserBtn = document.getElementById('addUserBtn');
    const addUserModal = document.getElementById('addUserModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalBackdrop = document.getElementById('addModalBackdrop');

    // Fungsi untuk menampilkan modal
    function openModal() {
        modalBackdrop.classList.add('show');
        addUserModal.classList.add('show');
    }

    // Fungsi untuk menyembunyikan modal
    function closeModal() {
        modalBackdrop.classList.remove('show');
        addUserModal.classList.remove('show');
    }

    // Event listener
    addUserBtn.addEventListener('click', openModal);
    closeModalBtn.addEventListener('click', closeModal);
    modalBackdrop.addEventListener('click', closeModal);

    // --- JavaScript untuk mengontrol Modal EDIT ---

const editUserModal = document.getElementById('editUserModal');
const closeEditModalBtn = document.getElementById('closeEditModalBtn');
const editModalBackdrop = document.getElementById('editModalBackdrop');
const editBtns = document.querySelectorAll('.edit-btn');

// Fungsi untuk membuka modal edit dan mengisi data
function openEditModal(user) {
    // Isi form dengan data user yang diklik
    document.getElementById('edit_user_id').value = user.id;
    document.getElementById('edit_name').value = user.name;
    document.getElementById('edit_username').value = user.username;
    document.getElementById('edit_email').value = user.email;
    document.getElementById('edit_role').value = user.role;

    editModalBackdrop.classList.add('show');
    editUserModal.classList.add('show');
}

// Fungsi untuk menutup modal edit
function closeEditModal() {
    editModalBackdrop.classList.remove('show');
    editUserModal.classList.remove('show');
}

// Tambahkan event listener untuk setiap tombol edit
editBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const userData = {
            id: btn.dataset.id,
            name: btn.dataset.name,
            username: btn.dataset.username,
            email: btn.dataset.email,
            role: btn.dataset.role,
        };
        openEditModal(userData);
    });
});

closeEditModalBtn.addEventListener('click', closeEditModal);
editModalBackdrop.addEventListener('click', closeEditModal);

// --- Delete Confirmation Modal ---
const deleteModal = document.getElementById('deleteConfirmModal');
const deleteBackdrop = document.getElementById('deleteModalBackdrop');
const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
const closeDeleteModalBtn = document.getElementById('closeDeleteModalBtn');
const deleteConfirmText = document.getElementById('deleteConfirmText');

let deleteFormToSubmit = null;

document.querySelectorAll('.show-delete-modal').forEach(btn => {
    btn.addEventListener('click', () => {
        const form = btn.closest('form');
        const username = btn.dataset.username;
        deleteConfirmText.innerText = `Are you sure you want to delete "${username}"?`;
        deleteFormToSubmit = form;

        deleteModal.classList.add('show');
        deleteBackdrop.classList.add('show');
    });
});

function closeDeleteModal() {
    deleteModal.classList.remove('show');
    deleteBackdrop.classList.remove('show');
    deleteFormToSubmit = null;
}

cancelDeleteBtn.addEventListener('click', closeDeleteModal);
closeDeleteModalBtn.addEventListener('click', closeDeleteModal);
deleteBackdrop.addEventListener('click', closeDeleteModal);

confirmDeleteBtn.addEventListener('click', () => {
    if (deleteFormToSubmit) {
        deleteFormToSubmit.submit();
    }
});

</script>