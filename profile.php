<?php
// ============================================
// FILE: profile.php
// ============================================
// User Profile Page
// ============================================

require_once 'config/db.php';
$page_title = 'My Profile - Glow & Grace';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to view your profile.';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$user_id]);
$user = $user->fetch();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name)) {
        $error = 'Name is required.';
    } else {
        // Update basic info
        $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $address, $user_id]);

        // Update password if provided
        if (!empty($current_password) && !empty($new_password) && !empty($confirm_password)) {
            if (password_verify($current_password, $user['password'])) {
                if ($new_password === $confirm_password) {
                    if (strlen($new_password) >= 6) {
                        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $stmt->execute([$hashed, $user_id]);
                        $_SESSION['success'] = 'Profile updated successfully! Password changed.';
                    } else {
                        $error = 'New password must be at least 6 characters.';
                    }
                } else {
                    $error = 'New passwords do not match.';
                }
            } else {
                $error = 'Current password is incorrect.';
            }
        } else {
            $_SESSION['success'] = 'Profile updated successfully!';
        }

        // Refresh user data
        $user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $user->execute([$user_id]);
        $user = $user->fetch();
        $_SESSION['user_name'] = $user['name'];
    }
}

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>My Profile</h1>
        <p class="lead">Manage your account details</p>
    </div>
</section>

<div class="container" style="max-width: 600px; padding-bottom: 40px;">
    <?php if ($error): ?>
    <div class="alert alert-danger rounded-3"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card shadow-lg border-0 rounded-4 p-4">
        <div class="text-center mb-4">
            <i class="fas fa-user-circle text-primary" style="font-size: 4rem;"></i>
            <h4 class="fw-bold mt-2"><?php echo htmlspecialchars($user['name']); ?></h4>
            <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name *</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                <small class="text-muted">Email cannot be changed.</small>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>

            <hr class="my-4">

            <h6 class="fw-bold">Change Password</h6>
            <p class="text-muted small">Leave blank to keep current password.</p>

            <div class="mb-3">
                <label class="form-label fw-semibold">Current Password</label>
                <input type="password" name="current_password" class="form-control" placeholder="Enter current password">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password">
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 py-2">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>