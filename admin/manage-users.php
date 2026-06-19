<?php
// ============================================
// FILE: admin/manage-users.php
// ============================================
// Manage Users
// ============================================

require_once '../config/db.php';

// if (!isAdminLoggedIn()) {
//     redirect('login.php');
// }

$page_title = 'Manage Users';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'User deleted.';
    redirect('manage-users.php');
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold">All Users</h5>
        <span class="badge bg-primary"><?php echo count($users); ?> total</span>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success rounded-3"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $idx => $user): ?>
                <tr>
                    <td><?php echo $idx + 1; ?></td>
                    <td><strong><?php echo $user['name']; ?></strong></td>
                    <td><?php echo $user['email']; ?></td>
                    <td><?php echo $user['phone'] ?? '-'; ?></td>
                    <td><?php echo substr($user['address'] ?? '-', 0, 30); ?></td>
                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td>
                        <a href="manage-users.php?delete=<?php echo $user['id']; ?>" 
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this user? This will remove all their data.')">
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