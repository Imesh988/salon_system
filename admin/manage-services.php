    <?php
    // ============================================
    // FILE: admin/manage-services.php
    // ============================================
    // Manage Services (CRUD)
    // ============================================

    require_once '../config/db.php';

    // if (!isAdminLoggedIn()) {
    //     redirect('login.php');
    // }

    $page_title = 'Manage Services';
    $admin_id = $_SESSION['admin_id'];

    // Handle Delete
    if (isset($_GET['delete'])) {
        $id = (int)$_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = 'Service deleted successfully.';
        redirect('manage-services.php');
    }

    // Handle Status Toggle
    if (isset($_GET['toggle'])) {
        $id = (int)$_GET['toggle'];
        $stmt = $pdo->prepare("SELECT status FROM services WHERE id = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetch();
        $new_status = $current['status'] == 'active' ? 'inactive' : 'active';
        $stmt = $pdo->prepare("UPDATE services SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $id]);
        $_SESSION['success'] = 'Service status updated.';
        redirect('manage-services.php');
    }

    // Handle Add/Edit
    $edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
    $edit_data = null;

    if ($edit_id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
        $stmt->execute([$edit_id]);
        $edit_data = $stmt->fetch();
        if (!$edit_data) {
            redirect('manage-services.php');
        }
    }

    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = sanitize($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $status = sanitize($_POST['status'] ?? 'active');
        $image = $_FILES['image'] ?? null;

        // Handle image upload
        $image_name = $edit_data['image'] ?? 'default-service.jpg';
        if ($image && $image['error'] === 0) {
            $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
            if (in_array($image['type'], $allowed)) {
                $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
                $image_name = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = '../uploads/services/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }
                move_uploaded_file($image['tmp_name'], $upload_path . $image_name);
            } else {
                $error = 'Invalid image format. Use JPEG, PNG or WEBP.';
            }
        }

        if (empty($name) || $price <= 0 || empty($description)) {
            $error = 'Please fill in all required fields.';
        } elseif (!$error) {
            if ($edit_id > 0) {
                // Update
                $stmt = $pdo->prepare("UPDATE services SET name = ?, price = ?, description = ?, image = ?, status = ? WHERE id = ?");
                $stmt->execute([$name, $price, $description, $image_name, $status, $edit_id]);
                $_SESSION['success'] = 'Service updated successfully.';
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO services (admin_id, name, price, description, image, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$admin_id, $name, $price, $description, $image_name, $status]);
                $_SESSION['success'] = 'Service added successfully.';
            }
            redirect('manage-services.php');
        }
    }

    // Fetch all services
    $services = $pdo->query("SELECT * FROM services ORDER BY created_at DESC")->fetchAll();

    include 'includes/admin-header.php';
    ?>

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold">All Services</h5>
            <button class="btn btn-admin" data-bs-toggle="modal" data-bs-target="#serviceModal" 
                    onclick="resetForm()">
                <i class="fas fa-plus"></i> Add Service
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
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $idx => $service): ?>
                    <tr>
                        <td><?php echo $idx + 1; ?></td>
                        <td>
                            <img src="../uploads/services/<?php echo $service['image']; ?>" 
                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                onerror="this.src='../assets/images/default-service.jpg'">
                        </td>
                        <td><strong><?php echo $service['name']; ?></strong></td>
                        <td>LKR <?php echo number_format($service['price'], 2); ?></td>
                        <td>
                            <a href="manage-services.php?toggle=<?php echo $service['id']; ?>" 
                            class="status-badge status-<?php echo $service['status']; ?> text-decoration-none">
                                <?php echo $service['status']; ?>
                            </a>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($service['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" 
                                    onclick="editService(<?php echo $service['id']; ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="manage-services.php?delete=<?php echo $service['id']; ?>" 
                            class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Delete this service?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Service Modal -->
    <div class="modal fade" id="serviceModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="modalTitle">Add Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="edit_id" id="editId" value="0">
                        <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Service Name *</label>
                            <input type="text" name="name" id="serviceName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Price (LKR) *</label>
                            <input type="number" step="0.01" name="price" id="servicePrice" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description *</label>
                            <textarea name="description" id="serviceDescription" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" id="serviceStatus" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-admin">Save Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function resetForm() {
        document.getElementById('modalTitle').textContent = 'Add Service';
        document.getElementById('editId').value = '0';
        document.getElementById('serviceName').value = '';
        document.getElementById('servicePrice').value = '';
        document.getElementById('serviceDescription').value = '';
        document.getElementById('serviceStatus').value = 'active';
    }

    function editService(id) {
        // Fetch service data via AJAX
        $.ajax({
            url: 'ajax/get-service.php',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    document.getElementById('modalTitle').textContent = 'Edit Service';
                    document.getElementById('editId').value = data.id;
                    document.getElementById('serviceName').value = data.name;
                    document.getElementById('servicePrice').value = data.price;
                    document.getElementById('serviceDescription').value = data.description;
                    document.getElementById('serviceStatus').value = data.status;
                    $('#serviceModal').modal('show');
                } else {
                    alert('Failed to load service data.');
                }
            },
            error: function() {
                alert('Error loading service data.');
            }
        });
    }

    // If there's an edit error, show modal
    <?php if ($edit_data && $error): ?>
    $(document).ready(function() {
        $('#serviceModal').modal('show');
    });
    <?php endif; ?>
    </script>

    <?php include 'includes/admin-footer.php'; ?>