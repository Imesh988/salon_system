<?php
// ============================================
// FILE: register.php
// ============================================
// User Registration Page
// ============================================

require_once 'config/db.php';
$page_title = 'Register - Glow & Grace';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'This email is already registered.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_password, $phone, $address]);

            $_SESSION['success'] = 'Registration successful! Please login.';
            redirect('login.php');
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 520px; padding: 40px 0;">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <div class="text-center mb-4">
            <i class="fas fa-user-plus text-primary" style="font-size: 3rem;"></i>
            <h3 class="fw-bold mt-2">Create Account</h3>
            <p class="text-muted">Join Glow & Grace today</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger rounded-3"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                    <input type="text" name="name" class="form-control" placeholder="Your full name" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm Password *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-check-circle"></i></span>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Phone Number</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                    <input type="text" name="phone" class="form-control" placeholder="+94 77 123 4567">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt"></i></span>
                    <textarea name="address" class="form-control" rows="2" placeholder="Your address"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 py-2">Create Account</button>
        </form>

        <hr class="my-4">

        <p class="text-center mb-0">Already have an account? <a href="login.php" class="text-primary fw-semibold">Sign In</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>