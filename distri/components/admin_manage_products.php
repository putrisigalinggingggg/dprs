<?php
// --- Mengambil data produk dari database ---
$sql = "SELECT Product_ID, Name, Category, Price, Stock_Level FROM Product_Table ORDER BY Product_ID DESC";
$result = $conn->query($sql);
$products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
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
    <h1>Product Management</h1>
    <button class="add-new-btn" id="addProductBtn">+ Add New Product</button>
</div>
<div id="notification-container" class="notification-container"></div>
<div class="data-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo "P".str_pad($product['Product_ID'], 3, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($product['Name']); ?></td>
                        <td><?php echo htmlspecialchars($product['Category']); ?></td>
                        <td>Rp <?php echo number_format($product['Price'], 0, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($product['Stock_Level']); ?></td>
                        <td style="display: flex; gap: 5px;">
                            <button class="action-btn edit-btn" 
                                    data-id="<?php echo $product['Product_ID']; ?>"
                                    data-name="<?php echo htmlspecialchars($product['Name']); ?>"
                                    data-category="<?php echo htmlspecialchars($product['Category']); ?>"
                                    data-price="<?php echo htmlspecialchars($product['Price']); ?>"
                                    data-stock="<?php echo htmlspecialchars($product['Stock_Level']); ?>">
                                Edit
                            </button>
                            <button 
                                type="button" 
                                class="action-btn delete-btn" 
                                data-id="<?= $product['Product_ID'] ?>"
                                data-name="<?= htmlspecialchars($product['Name']) ?>">
                                Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align: center;">No Products yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="modal-backdrop" id="addModalBackdrop"></div>
<div class="modal" id="addProductModal">
    <div class="modal-header">
        <h3>Add New Products</h3>
        <button class="modal-close-btn" id="closeAddModalBtn">&times;</button>
    </div>
    <form action="modules/products/proses_tambah_produk.php" method="POST">
        <div class="modal-body">
            <div class="form-group"><label for="add_name">Product Name</label><input type="text" id="add_name" name="name" required></div>
            <div class="form-group"><label for="add_category">Category</label><input type="text" id="add_category" name="category" required></div>
            <div class="form-group"><label for="add_price">Price</label><input type="number" id="add_price" name="price" required></div>
            <div class="form-group"><label for="add_stock">Stock</label><input type="number" id="add_stock" name="stock" required></div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="add-new-btn">Save</button>
        </div>
    </form>
</div>

<div class="modal-backdrop" id="editModalBackdrop"></div>
<div class="modal" id="editProductModal">
    <div class="modal-header">
        <h3>Edit Produk</h3>
        <button class="modal-close-btn" id="closeEditModalBtn">&times;</button>
    </div>
    <form action="modules/products/proses_edit_produk.php" method="POST">
        <div class="modal-body">
            <input type="hidden" id="edit_product_id" name="product_id">
            <div class="form-group"><label for="edit_name">Product Name</label><input type="text" id="edit_name" name="name" required></div>
            <div class="form-group"><label for="edit_category">Category</label><input type="text" id="edit_category" name="category" required></div>
            <div class="form-group"><label for="edit_price">Price</label><input type="number" id="edit_price" name="price" required></div>
            <div class="form-group"><label for="edit_stock">Stock</label><input type="number" id="edit_stock" name="stock" required></div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="add-new-btn">Save</button>
        </div>
    </form>
</div>

<div class="modal-backdrop" id="deleteModalBackdrop"></div>
<div class="modal" id="deleteProductModal">
    <div class="modal-header">
        <h3>Konfirmasi Hapus Produk</h3>
        <button class="modal-close-btn" id="closeDeleteModalBtn">&times;</button>
    </div>
    <form id="deleteProductForm" action="modules/products/proses_hapus_produk.php" method="POST">
        <div class="modal-body">
            <p id="deleteConfirmText">Apakah Anda yakin ingin menghapus produk ini?</p>
            <input type="hidden" name="product_id" id="delete_product_id">
        </div>
        <div class="modal-footer">
            <button type="button" id="cancelDeleteBtn" class="action-btn">Batal</button>
            <button type="submit" class="action-btn delete-btn">Hapus</button>
        </div>
    </form>
</div>


<script>
    // --- JavaScript untuk Modal dan Notifikasi ---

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

    // Logika untuk Modal Tambah
    const addProductBtn = document.getElementById('addProductBtn');
    const addProductModal = document.getElementById('addProductModal');
    const closeAddModalBtn = document.getElementById('closeAddModalBtn');
    const addModalBackdrop = document.getElementById('addModalBackdrop');
    addProductBtn.addEventListener('click', () => {
        addProductModal.classList.add('show');
        addModalBackdrop.classList.add('show');
    });
    closeAddModalBtn.addEventListener('click', () => {
        addProductModal.classList.remove('show');
        addModalBackdrop.classList.remove('show');
    });
    addModalBackdrop.addEventListener('click', () => {
        addProductModal.classList.remove('show');
        addModalBackdrop.classList.remove('show');
    });

    // Logika untuk Modal Edit
    const editProductModal = document.getElementById('editProductModal');
    const closeEditModalBtn = document.getElementById('closeEditModalBtn');
    const editModalBackdrop = document.getElementById('editModalBackdrop');
    const editBtns = document.querySelectorAll('.edit-btn');
    editBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_product_id').value = btn.dataset.id;
            document.getElementById('edit_name').value = btn.dataset.name;
            document.getElementById('edit_category').value = btn.dataset.category;
            document.getElementById('edit_price').value = btn.dataset.price;
            document.getElementById('edit_stock').value = btn.dataset.stock;
            editProductModal.classList.add('show');
            editModalBackdrop.classList.add('show');
        });
    });
    closeEditModalBtn.addEventListener('click', () => {
        editProductModal.classList.remove('show');
        editModalBackdrop.classList.remove('show');
    });
    editModalBackdrop.addEventListener('click', () => {
        editProductModal.classList.remove('show');
        editModalBackdrop.classList.remove('show');
    });

    // --- Delete Modal Logic ---
const deleteBtns = document.querySelectorAll('.delete-btn');
const deleteModal = document.getElementById('deleteProductModal');
const deleteBackdrop = document.getElementById('deleteModalBackdrop');
const deleteForm = document.getElementById('deleteProductForm');
const deleteInput = document.getElementById('delete_product_id');
const deleteConfirmText = document.getElementById('deleteConfirmText');
const closeDeleteModalBtn = document.getElementById('closeDeleteModalBtn');
const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');

deleteBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const productId = btn.dataset.id;
        const productName = btn.dataset.name;

        deleteInput.value = productId;
        deleteConfirmText.innerText = `Apakah Anda yakin ingin menghapus produk "${productName}"?`;

        deleteModal.classList.add('show');
        deleteBackdrop.classList.add('show');
    });
});

closeDeleteModalBtn.addEventListener('click', () => {
    deleteModal.classList.remove('show');
    deleteBackdrop.classList.remove('show');
});

cancelDeleteBtn.addEventListener('click', () => {
    deleteModal.classList.remove('show');
    deleteBackdrop.classList.remove('show');
});

deleteBackdrop.addEventListener('click', () => {
    deleteModal.classList.remove('show');
    deleteBackdrop.classList.remove('show');
});

</script>