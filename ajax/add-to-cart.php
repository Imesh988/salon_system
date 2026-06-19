<?php
// ============================================
// FILE: ajax/add-to-cart.php
// ============================================
// AJAX: Add to Cart
// ============================================

require_once '../config/db.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first.']);
    exit();
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$user_id = $_SESSION['user_id'];

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product.']);
    exit();
}

// Check if product exists and is active
$stmt = $pdo->prepare("SELECT id, stock FROM products WHERE id = ? AND status = 'active'");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not available.']);
    exit();
}

// Check if already in cart
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->execute([$user_id, $product_id]);
$cart_item = $stmt->fetch();

if ($cart_item) {
    // Update quantity
    $new_qty = $cart_item['quantity'] + 1;
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->execute([$new_qty, $cart_item['id']]);
} else {
    // Add to cart
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, price, quantity) 
                           SELECT ?, ?, price, 1 FROM products WHERE id = ?");
    $stmt->execute([$user_id, $product_id, $product_id]);
}

// Get updated cart count
$cart_count = getCartCount($user_id);

echo json_encode(['success' => true, 'message' => 'Added to cart!', 'cart_count' => $cart_count]);
?>