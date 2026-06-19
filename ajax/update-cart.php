<?php
// ============================================
// FILE: ajax/update-cart.php
// ============================================
// AJAX: Update Cart Quantity
// ============================================

require_once '../config/db.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login.']);
    exit();
}

$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';
$user_id = $_SESSION['user_id'];

if ($cart_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid cart item.']);
    exit();
}

// Verify cart belongs to user
$stmt = $pdo->prepare("SELECT quantity FROM cart WHERE id = ? AND user_id = ?");
$stmt->execute([$cart_id, $user_id]);
$cart = $stmt->fetch();

if (!$cart) {
    echo json_encode(['success' => false, 'message' => 'Item not found.']);
    exit();
}

if ($action === 'increase') {
    $new_qty = $cart['quantity'] + 1;
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$new_qty, $cart_id, $user_id]);
} elseif ($action === 'decrease') {
    $new_qty = $cart['quantity'] - 1;
    if ($new_qty <= 0) {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$new_qty, $cart_id, $user_id]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
    exit();
}

echo json_encode(['success' => true, 'message' => 'Cart updated.']);
?>