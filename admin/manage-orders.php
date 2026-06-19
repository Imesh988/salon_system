<?php
// ============================================
// FILE: admin/manage-orders.php
// ============================================
// Manage Orders
// ============================================

require_once '../config/db.php';

// if (!isAdminLoggedIn()) {
//     redirect('login.php');
// }

$page_title = 'Manage Orders';

// Handle status update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = sanitize($_GET['status']);
    $allowed = ['in progress', 'shipped', 'delivered', 'cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $_SESSION['success'] = 'Order status updated.';
    }
    redirect('manage-orders.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'Order deleted.';
    redirect('manage-orders.php');
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold">All Orders</h5>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success rounded-3"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Address</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                    <td>
                        <strong><?php echo $order['name']; ?></strong><br>
                        <small class="text-muted"><?php echo $order['email']; ?></small>
                    </td>
                    <td>
                        <?php echo $order['address_line_01']; ?>, <?php echo $order['city_name']; ?><br>
                        <small class="text-muted"><?php echo $order['country_name']; ?> - <?php echo $order['pincode']; ?></small>
                    </td>
                    <td>LKR <?php echo number_format($order['total_price'], 2); ?></td>
                    <td><?php echo $order['payment_method']; ?></td>
                    <td>
                        <span class="status-badge status-<?php echo str_replace(' ', '-', strtolower($order['status'])); ?>">
                            <?php echo $order['status']; ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                Status
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="manage-orders.php?status=in%20progress&id=<?php echo $order['id']; ?>">In Progress</a></li>
                                <li><a class="dropdown-item" href="manage-orders.php?status=shipped&id=<?php echo $order['id']; ?>">Shipped</a></li>
                                <li><a class="dropdown-item" href="manage-orders.php?status=delivered&id=<?php echo $order['id']; ?>">Delivered</a></li>
                                <li><a class="dropdown-item" href="manage-orders.php?status=cancelled&id=<?php echo $order['id']; ?>">Cancelled</a></li>
                            </ul>
                        </div>
                        <a href="manage-orders.php?delete=<?php echo $order['id']; ?>" 
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this order?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>