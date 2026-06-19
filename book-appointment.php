<?php
// ============================================
// FILE: book-appointment.php
// ============================================
// Book Appointment Page
// ============================================

require_once 'config/db.php';
$page_title = 'Book Appointment - Glow & Grace';

// Redirect if not logged in
if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to book an appointment.';
    redirect('login.php');
}

$service_id = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;
$service = null;

if ($service_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? AND status = 'active'");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch();
}

$error = '';
$success = '';

// Get user data
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$_SESSION['user_id']]);
$user = $user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = (int)$_POST['service_id'];
    $preferred_date = sanitize($_POST['preferred_date'] ?? '');
    $preferred_time = sanitize($_POST['preferred_time'] ?? '');
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone_number = sanitize($_POST['phone_number'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $special_requirements = sanitize($_POST['special_requirements'] ?? '');

    if (empty($service_id) || empty($preferred_date) || empty($preferred_time) || empty($full_name) || empty($email) || empty($phone_number)) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO appointments (user_id, service_id, preferred_date, preferred_time, full_name, email, phone_number, address, special_requirements, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
        $stmt->execute([$_SESSION['user_id'], $service_id, $preferred_date, $preferred_time, $full_name, $email, $phone_number, $address, $special_requirements]);

        $_SESSION['success'] = 'Appointment booked successfully! We will contact you shortly.';
        redirect('appointments.php');
    }
}

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Book an Appointment</h1>
        <p class="lead">Schedule your beauty session with us</p>
    </div>
</section>

<div class="container" style="max-width: 700px; padding-bottom: 40px;">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <?php if ($error): ?>
        <div class="alert alert-danger rounded-3"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($service): ?>
        <div class="alert alert-info rounded-3">
            <strong>Selected Service:</strong> <?php echo $service['name']; ?> 
            (LKR <?php echo number_format($service['price'], 2); ?>)
        </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" 
                           value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Email *</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Phone Number *</label>
                    <input type="text" name="phone_number" class="form-control" 
                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Preferred Date *</label>
                    <input type="date" name="preferred_date" class="form-control" 
                           min="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Preferred Time *</label>
                    <select name="preferred_time" class="form-select" required>
                        <option value="">Select time</option>
                        <option value="09:00 AM">09:00 AM</option>
                        <option value="10:00 AM">10:00 AM</option>
                        <option value="11:00 AM">11:00 AM</option>
                        <option value="12:00 PM">12:00 PM</option>
                        <option value="01:00 PM">01:00 PM</option>
                        <option value="02:00 PM">02:00 PM</option>
                        <option value="03:00 PM">03:00 PM</option>
                        <option value="04:00 PM">04:00 PM</option>
                        <option value="05:00 PM">05:00 PM</option>
                        <option value="06:00 PM">06:00 PM</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Address</label>
                    <textarea name="address" class="form-control" rows="1"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Special Requirements</label>
                <textarea name="special_requirements" class="form-control" rows="3" 
                          placeholder="Any special requests or notes..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 py-2">
                <i class="fas fa-calendar-check"></i> Book Appointment
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>