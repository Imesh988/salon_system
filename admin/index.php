<?php
// ============================================
// FILE: admin/index.php
// ============================================
// Admin Dashboard
// ============================================

require_once '../config/db.php';

// if (!isAdminLoggedIn()) {
//     redirect('login.php');
// }

$page_title = 'Admin Dashboard';

// Counts
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_services = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_appointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_messages = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();

$pending_appointments = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'Pending'")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'in progress'")->fetchColumn();

// Recent appointments
$recent_appointments = $pdo->query("
    SELECT a.*, u.name as user_name, s.name as service_name 
    FROM appointments a 
    JOIN users u ON a.user_id = u.id 
    JOIN services s ON a.service_id = s.id 
    ORDER BY a.created_at DESC LIMIT 5
")->fetchAll();

// Recent orders
$recent_orders = $pdo->query("
    SELECT * FROM orders ORDER BY created_at DESC LIMIT 5
")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Stats Cards -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Total Users</h6>
                        <h2 class="fw-bold"><?php echo $total_users; ?></h2>
                    </div>
                    <i class="fas fa-users" style="font-size: 2.5rem; color: #6a1b9a;"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Services</h6>
                        <h2 class="fw-bold"><?php echo $total_services; ?></h2>
                    </div>
                    <i class="fas fa-concierge-bell" style="font-size: 2.5rem; color: #e65100;"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Products</h6>
                        <h2 class="fw-bold"><?php echo $total_products; ?></h2>
                    </div>
                    <i class="fas fa-box" style="font-size: 2.5rem; color: #0d47a1;"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Appointments</h6>
                        <h2 class="fw-bold"><?php echo $total_appointments; ?></h2>
                        <small class="text-warning"><?php echo $pending_appointments; ?> pending</small>
                    </div>
                    <i class="fas fa-calendar-check" style="font-size: 2.5rem; color: #1b5e20;"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Orders</h6>
                        <h2 class="fw-bold"><?php echo $total_orders; ?></h2>
                        <small class="text-warning"><?php echo $pending_orders; ?> in progress</small>
                    </div>
                    <i class="fas fa-shopping-cart" style="font-size: 2.5rem; color: #e65100;"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Messages</h6>
                        <h2 class="fw-bold"><?php echo $total_messages; ?></h2>
                    </div>
                    <i class="fas fa-envelope" style="font-size: 2.5rem; color: #0d47a1;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mt-3">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-calendar-alt me-2"></i> Recent Appointments</h5>
                </div>
                <div class="card-body">
                    <?php if (count($recent_appointments) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_appointments as $app): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($app['service_name']); ?></td>
                                    <td><?php echo date('M d', strtotime($app['preferred_date'])); ?></td>
                                    <td><span class="status-badge status-<?php echo strtolower($app['status']); ?>"><?php echo $app['status']; ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-muted text-center py-3">No recent appointments.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-box me-2"></i> Recent Orders</h5>
                </div>
                <div class="card-body">
                    <?php if (count($recent_orders) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['name']); ?></td>
                                    <td>LKR <?php echo number_format($order['total_price'], 2); ?></td>
                                    <td><span class="status-badge status-<?php echo str_replace(' ', '-', strtolower($order['status'])); ?>"><?php echo $order['status']; ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-muted text-center py-3">No recent orders.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>