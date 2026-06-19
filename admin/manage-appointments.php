<?php
// ============================================
// FILE: admin/manage-appointments.php
// ============================================
// Manage Appointments
// ============================================

require_once '../config/db.php';

// if (!isAdminLoggedIn()) {
//     redirect('login.php');
// }

$page_title = 'Manage Appointments';

// Handle status update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = sanitize($_GET['status']);
    $allowed = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $_SESSION['success'] = 'Appointment status updated.';
    }
    redirect('manage-appointments.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'Appointment deleted.';
    redirect('manage-appointments.php');
}

// Fetch appointments with user and service details
$appointments = $pdo->query("
    SELECT a.*, u.name as user_name, u.email as user_email, s.name as service_name 
    FROM appointments a 
    JOIN users u ON a.user_id = u.id 
    JOIN services s ON a.service_id = s.id 
    ORDER BY a.created_at DESC
")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold">All Appointments</h5>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success rounded-3"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Booked</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $idx => $app): ?>
                <tr>
                    <td><?php echo $idx + 1; ?></td>
                    <td>
                        <strong><?php echo $app['user_name']; ?></strong><br>
                        <small class="text-muted"><?php echo $app['user_email']; ?></small>
                    </td>
                    <td><?php echo $app['service_name']; ?></td>
                    <td><?php echo date('M d, Y', strtotime($app['preferred_date'])); ?></td>
                    <td><?php echo $app['preferred_time']; ?></td>
                    <td>
                        <span class="status-badge status-<?php echo strtolower($app['status']); ?>">
                            <?php echo $app['status']; ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                Status
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="manage-appointments.php?status=Pending&id=<?php echo $app['id']; ?>">Pending</a></li>
                                <li><a class="dropdown-item" href="manage-appointments.php?status=Confirmed&id=<?php echo $app['id']; ?>">Confirmed</a></li>
                                <li><a class="dropdown-item" href="manage-appointments.php?status=Completed&id=<?php echo $app['id']; ?>">Completed</a></li>
                                <li><a class="dropdown-item" href="manage-appointments.php?status=Cancelled&id=<?php echo $app['id']; ?>">Cancelled</a></li>
                            </ul>
                        </div>
                        <a href="manage-appointments.php?delete=<?php echo $app['id']; ?>" 
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this appointment?')">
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