<?php
// ============================================
// FILE: contact.php
// ============================================
// Contact / Messages Page
// ============================================

require_once 'config/db.php';
$page_title = 'Contact Us - Glow & Grace';
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $comment = sanitize($_POST['comment'] ?? '');
    $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;

    if (empty($name) || empty($email) || empty($subject) || empty($comment)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (user_id, name, email, subject, comment) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $email, $subject, $comment]);
        $_SESSION['success'] = 'Message sent successfully! We will get back to you soon.';
        redirect('contact.php');
    }
}
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p class="lead">We'd love to hear from you</p>
    </div>
</section>

<div class="container" style="max-width: 700px; padding-bottom: 40px;">
    <?php if ($error): ?>
    <div class="alert alert-danger rounded-3"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h5 class="fw-bold">Send Us a Message</h5>
                <hr>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Your Name *</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_name'] ?? '') : ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_email'] ?? '') : ''; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject *</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Message *</label>
                        <textarea name="comment" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-2">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h5 class="fw-bold">Get in Touch</h5>
                <hr>
                <div class="mb-3">
                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                    <strong>Address</strong>
                    <p class="mb-0 text-muted">123 Beauty Lane, Colombo 07, Sri Lanka</p>
                </div>
                <div class="mb-3">
                    <i class="fas fa-phone text-primary me-2"></i>
                    <strong>Phone</strong>
                    <p class="mb-0 text-muted">+94 77 123 4567</p>
                </div>
                <div class="mb-3">
                    <i class="fas fa-envelope text-primary me-2"></i>
                    <strong>Email</strong>
                    <p class="mb-0 text-muted">info@glowandgrace.com</p>
                </div>
                <div class="mb-0">
                    <i class="fas fa-clock text-primary me-2"></i>
                    <strong>Working Hours</strong>
                    <p class="mb-0 text-muted">Mon - Sat: 9:00 AM - 7:00 PM</p>
                    <p class="text-muted">Sunday: Closed</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>