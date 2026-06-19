<?php
// ============================================
// FILE: admin/manage-products.php
// ============================================
// Manage Products (CRUD)
// ============================================

require_once '../config/db.php';

// if (!isAdminLoggedIn()) {
//     redirect('login.php');
// }

$page_title = 'Manage Products';
$admin_id = $_SESSION['admin_id'];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'Product deleted successfully.';
    redirect('manage-products.php');
}

// Handle Status Toggle
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $stmt = $pdo->prepare("SELECT status FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetch();
    $new_status = $current['status'] == 'active' ? 'inactive' : 'active';
    $stmt = $pdo->prepare("UPDATE products SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $id]);
    $_SESSION['success'] = 'Product status updated.';
    redirect('manage-products.php');
}

// Handle Add/Edit
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;

if ($edit_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_data = $stmt->fetch();
    if (!$edit_data) {
        redirect('manage-products.php');
    }
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $status = sanitize($_POST['status'] ?? 'active');
    $image = $_FILES['image'] ?? null;

    $image_name = $edit_data['image'] ?? 'default-product.jpg';
    if ($image && $image['error'] === 0) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        if (in_array($image['type'], $allowed)) {
            $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
            $image_name = time() . '_' . uniqid() . '.' . $ext;
            $upload_path = '../uploads/products/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            move_uploaded_file($image['tmp_name'], $upload_path . $image_name);
        } else {
            $error = 'Invalid image format. Use JPEG, PNG or WEBP.';
        }
    }

    if (empty($name) || $price <= 0 || empty($description) || $stock < 0) {
        $error = 'Please fill in all required fields correctly.';
    } elseif (!$error) {
        if ($edit_id > 0) {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ?, stock = ?, image = ?, status = ? WHERE id = ?");
            $stmt->execute([$name, $price, $description, $stock, $image_name, $status, $edit_id]);
            $_SESSION['success'] = 'Product updated successfully.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (admin_id, name, price, description, stock, image, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$admin_id, $name, $price, $description, $stock, $image_name, $status]);
            $_SESSION['success'] = 'Product added successfully.';
        }
        redirect('manage-products.php');
    }
}

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold">All Products</h5>
        <button class="btn btn-admin" data-bs-toggle="modal" data-bs-target="#productModal" onclick="resetProductForm()">
            <i class="fas fa-plus"></i> Add Product
        </button>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success rounded-3"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $idx => $product): ?>
                <tr>
                    <td><?php echo $idx + 1; ?></td>
                    <td>
                        <img src="../uploads/products/<?php echo $product['image']; ?>" 
                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                             onerror="this.src='../assets/images/default-product.jpg'">
                    </td>
                    <td><strong><?php echo $product['name']; ?></strong></td>
                    <td>LKR <?php echo number_format($product['price'], 2); ?></td>
                    <td><?php echo $product['stock']; ?></td>
                    <td>
                        <a href="manage-products.php?toggle=<?php echo $product['id']; ?>" 
                           class="status-badge status-<?php echo $product['status']; ?> text-decoration-none">
                            <?php echo $product['status']; ?>
                        </a>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="editProduct(<?php echo $product['id']; ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="manage-products.php?delete=<?php echo $product['id']; ?>" 
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this product?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="productModalTitle">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="productEditId" value="0">
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Product Name *</label>
                        <input type="text" name="name" id="productName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price (LKR) *</label>
                        <input type="number" step="0.01" name="price" id="productPrice" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description *</label>
                        <textarea name="description" id="productDescription" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Stock *</label>
                        <input type="number" name="stock" id="productStock" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" id="productStatus" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-admin">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetProductForm() {
    document.getElementById('productModalTitle').textContent = 'Add Product';
    document.getElementById('productEditId').value = '0';
    document.getElementById('productName').value = '';
    document.getElementById('productPrice').value = '';
    document.getElementById('productDescription').value = '';
    document.getElementById('productStock').value = '';
    document.getElementById('productStatus').value = 'active';
}

function editProduct(id) {
    $.ajax({
        url: 'ajax/get-product.php',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                document.getElementById('productModalTitle').textContent = 'Edit Product';
                document.getElementById('productEditId').value = data.id;
                document.getElementById('productName').value = data.name;
                document.getElementById('productPrice').value = data.price;
                document.getElementById('productDescription').value = data.description;
                document.getElementById('productStock').value = data.stock;
                document.getElementById('productStatus').value = data.status;
                $('#productModal').modal('show');
            } else {
                alert('Failed to load product data.');
            }
        },
        error: function() {
            alert('Error loading product data.');
        }
    });
}

<?php if ($edit_data && $error): ?>
$(document).ready(function() {
    $('#productModal').modal('show');
});
<?php endif; ?>
</script>

<?php include 'includes/admin-footer.php'; ?>