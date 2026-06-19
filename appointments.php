<?php
// ============================================
// FILE: appointments.php
// ============================================
// User Appointments List
// ============================================

require_once 'config/db.php';
$page_title = 'My Appointments - Glow & Grace';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to view your appointments.';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user appointments with service details
$stmt = $pdo->prepare("
    SELECT a.*, s.name as service_name, s.price as service_price 
    FROM appointments a 
    JOIN services s ON a.service_id = s.id 
    WHERE a.user_id = ? 
    ORDER BY a.created_at DESC
");
$stmt->execute([$user_id]);
$appointments = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>My Appointments</h1>
        <p class="lead">View and manage your scheduled appointments</p>
    </div>
</section>

<div class="container">
    <?php if (count($appointments) > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover bg-white rounded-4 shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Booked On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $idx => $app): ?>
                <tr>
                    <td><?php echo $idx + 1; ?></td>
                    <td><strong><?php echo $app['service_name']; ?></strong></td>
                    <td><?php echo date('M d, Y', strtotime($app['preferred_date'])); ?></td>
                    <td><?php echo $app['preferred_time']; ?></td>
                    <td>LKR <?php echo number_format($app['service_price'], 2); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo strtolower($app['status']); ?>">
                            <?php echo $app['status']; ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-calendar-times" style="font-size: 4rem; color: #ccc;"></i>
        <h4 class="mt-3 text-muted">No appointments booked yet.</h4>
        <a href="services.php" class="btn btn-primary-custom mt-3">Browse Services</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>