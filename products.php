<?php
// ============================================
// FILE: products.php
// ============================================
// View All Products
// ============================================

require_once 'config/db.php';
$page_title = 'Products - Glow & Grace';
include 'includes/header.php';

// Fetch all active products
$products = $pdo->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Our Products</h1>
        <p class="lead">Shop premium beauty products</p>
    </div>
</section>

<div class="container">
    <div class="row g-4">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-6">
                <div class="card product-card card-hover h-100">
                    <img src="uploads/products/<?php echo $product['image']; ?>" 
                         class="card-img-top" alt="<?php echo $product['name']; ?>"
                         onerror="this.src='assets/images/default-product.jpg'">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold"><?php echo $product['name']; ?></h5>
                        <p class="card-text text-muted small"><?php echo nl2br($product['description']); ?></p>
                        <p class="price">LKR <?php echo number_format($product['price'], 2); ?></p>
                        <p class="text-muted small">Stock: <?php echo $product['stock']; ?></p>
                        <?php if (isLoggedIn()): ?>
                            <?php if ($product['stock'] > 0): ?>
                            <button onclick="addToCart(<?php echo $product['id']; ?>)" 
                                    class="btn btn-primary-custom btn-sm w-100">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                            <?php else: ?>
                            <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                            <?php endif; ?>
                        <?php else: ?>
                        <a href="login.php" class="btn btn-primary-custom btn-sm w-100">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open" style="font-size: 4rem; color: #ccc;"></i>
                <h4 class="mt-3 text-muted">No products available at the moment.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>