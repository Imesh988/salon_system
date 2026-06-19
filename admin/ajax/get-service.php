<?php
// ============================================
// FILE: admin/ajax/get-service.php
// ============================================
// AJAX: Get Service Data for Edit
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

$stmt = $pdo->prepare("SELECT id, name, price, description, status FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if ($service) {
    echo json_encode(['success' => true] + $service);
} else {
    echo json_encode(['success' => false]);
}
?>