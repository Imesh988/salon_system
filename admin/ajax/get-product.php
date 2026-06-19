<?php
// ============================================
// FILE: admin/ajax/get-product.php
// ============================================
// AJAX: Get Product Data for Edit
// ============================================

require_once '../../config/db.php';

if (!isAdminLoggedIn()) {
    echo json_encode(['success' => false]);
    exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    echo json_encode(['success' => false]);
    exit();
}

$stmt = $pdo->prepare("SELECT id, name, price, description, stock, status FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($product) {
    echo json_encode(['success' => true] + $product);
} else {
    echo json_encode(['success' => false]);
}
?>