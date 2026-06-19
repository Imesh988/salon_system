<?php
// ============================================
// FILE: ajax/remove-from-cart.php
// ============================================
// AJAX: Remove from Cart
// ============================================

require_once '../config/db.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login.']);
    exit();
}

$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$user_id = $_SESSION['user_id'];

if ($cart_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid item.']);
    exit();
}

$stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
$stmt->execute([$cart_id, $user_id]);

echo json_encode(['success' => true, 'message' => 'Item removed.']);
?>