<?php
// ============================================
// FILE: admin/login.php
// ============================================
// Admin Login - ගැටළු රහිත Session Handling
// ============================================

// Ensure no output before session
ob_start(); // output buffering - helps with redirects

require_once __DIR__ . '/../config/db.php';

$page_title = 'Admin Login';

// If already logged in, go to dashboard
if (isAdminLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Regenerate session ID for security
                session_regenerate_id(true);
                // Login සාර්ථක වූ පසු:
                $_SESSION['admin_id'] = (int) $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_logged_in'] = true;

                // Ensure session is written before redirect
                session_write_close();

                $_SESSION['success'] = 'Welcome Admin, ' . $admin['name'] . '!';
                redirect('index.php');
                exit();
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            error_log("Admin login error: " . $e->getMessage());
            $error = 'A system error occurred. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Glow & Grace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #6a1b9a, #4a148c);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
        }
        .admin-login-card {
            max-width: 420px;
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            background: #fff;
            padding: 40px 35px;
        }
        .admin-login-card .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .admin-login-card .logo i {
            font-size: 3rem;
            color: #6a1b9a;
        }
        .admin-login-card .logo h3 {
            font-weight: 700;
            color: #2a1a3a;
        }
        .admin-login-card .logo p {
            color: #999;
            font-size: 0.9rem;
        }
        .btn-admin-login {
            background: linear-gradient(135deg, #6a1b9a, #4a148c);
            border: none;
            padding: 12px;
            border-radius: 30px;
            font-weight: 600;
            color: #fff;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-admin-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(106, 27, 154, 0.4);
            color: #fff;
        }
        .text-muted a {
            color: #6a1b9a;
            text-decoration: none;
        }
        .text-muted a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="admin-login-card">
        <div class="logo">
            <i class="fas fa-crown"></i>
            <h3>Admin Panel</h3>
            <p>Sign in to manage your store</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger rounded-3"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger rounded-3"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="admin@example.com" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-admin-login">Sign In</button>
        </form>

        <p class="text-center mt-3">
            <a href="../index.php" class="text-muted small"><i class="fas fa-arrow-left"></i> Back to Site</a>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>