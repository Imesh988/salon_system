<?php
// ============================================
// FILE: checkout.php
// ============================================
// Checkout Page
// ============================================

require_once 'config/db.php';
$page_title = 'Checkout - Glow & Grace';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to checkout.';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price as product_price 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (count($cart_items) == 0) {
    $_SESSION['error'] = 'Your cart is empty.';
    redirect('cart.php');
}

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Get user data
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$user_id]);
$user = $user->fetch();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $number = sanitize($_POST['number'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $address_line_01 = sanitize($_POST['address_line_01'] ?? '');
    $address_line_02 = sanitize($_POST['address_line_02'] ?? '');
    $city_name = sanitize($_POST['city_name'] ?? '');
    $country_name = sanitize($_POST['country_name'] ?? '');
    $address_type = sanitize($_POST['address_type'] ?? '');
    $pincode = sanitize($_POST['pincode'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? '');

    if (empty($name) || empty($number) || empty($email) || empty($address_line_01) || 
        empty($city_name) || empty($country_name) || empty($pincode) || empty($payment_method)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $pdo->beginTransaction();

            // Insert order
            $stmt = $pdo->prepare("
                INSERT INTO orders (user_id, name, number, email, address_line_01, address_line_02, 
                                   city_name, country_name, address_type, pincode, payment_method, total_price, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'in progress')
            ");
            $stmt->execute([
                $user_id, $name, $number, $email, $address_line_01, $address_line_02,
                $city_name, $country_name, $address_type, $pincode, $payment_method, $total
            ]);

            // Clear cart
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$user_id]);

            $pdo->commit();

            $_SESSION['success'] = 'Order placed successfully! Thank you for your purchase.';
            redirect('orders.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Failed to place order. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Checkout</h1>
        <p class="lead">Complete your order</p>
    </div>
</section>

<div class="container" style="max-width: 800px; padding-bottom: 40px;">
    <?php if ($error): ?>
    <div class="alert alert-danger rounded-3"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h5 class="fw-bold">Shipping Information</h5>
                <hr>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Full Name *</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Phone Number *</label>
                            <input type="text" name="number" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address Line 1 *</label>
                        <input type="text" name="address_line_01" class="form-control" 
                               value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address Line 2</label>
                        <input type="text" name="address_line_02" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">City *</label>
                            <input type="text" name="city_name" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Country *</label>
                            <input type="text" name="country_name" class="form-control" value="Sri Lanka" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Pincode *</label>
                            <input type="text" name="pincode" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address Type *</label>
                        <select name="address_type" class="form-select" required>
                            <option value="Home">Home</option>
                            <option value="Work">Work</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Method *</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">Select payment method</option>
                            <option value="Cash on Delivery">Cash on Delivery</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Mobile Wallet">Mobile Wallet</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-2">
                        <i class="fas fa-check-circle"></i> Place Order
                    </button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h5 class="fw-bold">Order Summary</h5>
                <hr>
                <?php foreach ($cart_items as $item): ?>
                <div class="d-flex justify-content-between mb-2">
                    <span><?php echo $item['name']; ?> x<?php echo $item['quantity']; ?></span>
                    <span>LKR <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <strong>LKR <?php echo number_format($total, 2); ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Delivery</span>
                    <strong>LKR 0.00</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Total</span>
                    <strong class="text-primary">LKR <?php echo number_format($total, 2); ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>