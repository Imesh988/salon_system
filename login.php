<?php
// ============================================
// FILE: login.php
// ============================================
// User Login Page
// ============================================

require_once 'config/db.php';
$page_title = 'Login - Glow & Grace';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['success'] = 'Welcome back, ' . $user['name'] . '!';
            redirect('index.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 480px; padding: 60px 0;">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <div class="text-center mb-4">
            <i class="fas fa-spa text-primary" style="font-size: 3rem;"></i>
            <h3 class="fw-bold mt-2">Welcome Back</h3>
            <p class="text-muted">Sign in to your account</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger rounded-3"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 py-2">Sign In</button>
        </form>

        <hr class="my-4">

        <p class="text-center mb-0">Don't have an account? <a href="register.php" class="text-primary fw-semibold">Sign Up</a></p>
        <p class="text-center mt-2"><a href="admin/login.php" class="text-muted small"><i class="fas fa-crown"></i> Admin Login</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>