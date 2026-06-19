<?php
// ============================================
// FILE: orders.php
// ============================================
// User Orders List
// ============================================

require_once 'config/db.php';
$page_title = 'My Orders - Glow & Grace';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to view your orders.';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>My Orders</h1>
        <p class="lead">Track your order history</p>
    </div>
</section>

<div class="container">
    <?php if (count($orders) > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover bg-white rounded-4 shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $idx => $order): ?>
                <tr>
                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    <td><?php echo $order['name']; ?></td>
                    <td>LKR <?php echo number_format($order['total_price'], 2); ?></td>
                    <td><?php echo $order['payment_method']; ?></td>
                    <td>
                        <span class="status-badge status-<?php echo str_replace(' ', '-', strtolower($order['status'])); ?>">
                            <?php echo $order['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-box" style="font-size: 4rem; color: #ccc;"></i>
        <h4 class="mt-3 text-muted">No orders placed yet.</h4>
        <a href="products.php" class="btn btn-primary-custom mt-3">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>