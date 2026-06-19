<?php
// ============================================
// FILE: cart.php
// ============================================
// Shopping Cart Page
// ============================================

require_once 'config/db.php';
$page_title = 'Cart - Glow & Grace';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to view your cart.';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Handle quantity updates via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $cart_id = (int)$_POST['cart_id'];
    $quantity = (int)$_POST['quantity'];
    if ($quantity > 0) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$quantity, $cart_id, $user_id]);
    }
    redirect('cart.php');
}

// Handle remove from cart
if (isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);
    $_SESSION['success'] = 'Item removed from cart.';
    redirect('cart.php');
}

// Fetch cart items
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.image, p.price as product_price 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Shopping Cart</h1>
        <p class="lead">Review your items before checkout</p>
    </div>
</section>

<div class="container">
    <?php if (count($cart_items) > 0): ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="row align-items-center border-bottom pb-3 mb-3">
                        <div class="col-md-2 col-4">
                            <img src="uploads/products/<?php echo $item['image']; ?>" 
                                 class="img-fluid rounded-3" style="max-height: 80px; object-fit: cover;"
                                 onerror="this.src='assets/images/default-product.jpg'">
                        </div>
                        <div class="col-md-4 col-8">
                            <h6 class="fw-bold mb-0"><?php echo $item['name']; ?></h6>
                            <small class="text-muted">LKR <?php echo number_format($item['price'], 2); ?></small>
                        </div>
                        <div class="col-md-3 col-6 mt-2 mt-md-0">
                            <form method="POST" class="d-flex align-items-center">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                       min="1" max="99" class="form-control form-control-sm" style="width: 70px;">
                                <button type="submit" name="update_cart" class="btn btn-sm btn-outline-primary ms-2">
                                    <i class="fas fa-sync"></i>
                                </button>
                            </form>
                        </div>
                        <div class="col-md-2 col-6 text-end">
                            <strong>LKR <?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                        </div>
                        <div class="col-md-1 col-12 text-end">
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                               class="btn btn-sm btn-danger" onclick="return confirm('Remove this item?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Order Summary</h5>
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
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">Total</span>
                        <strong class="text-primary">LKR <?php echo number_format($total, 2); ?></strong>
                    </div>
                    <a href="checkout.php" class="btn btn-primary-custom w-100 py-2">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </a>
                    <a href="products.php" class="btn btn-outline-primary-custom w-100 mt-2">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart" style="font-size: 4rem; color: #ccc;"></i>
        <h4 class="mt-3 text-muted">Your cart is empty.</h4>
        <a href="products.php" class="btn btn-primary-custom mt-3">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>