<?php
// ============================================
// FILE: wishlist.php
// ============================================
// User Wishlist
// ============================================

require_once 'config/db.php';
$page_title = 'Wishlist - Glow & Grace';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to view your wishlist.';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Handle remove from wishlist
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $_SESSION['success'] = 'Item removed from wishlist.';
    redirect('wishlist.php');
}

// Fetch wishlist items
$stmt = $pdo->prepare("
    SELECT w.*, p.name, p.price, p.image, p.status as product_status 
    FROM wishlist w 
    JOIN products p ON w.product_id = p.id 
    WHERE w.user_id = ?
");
$stmt->execute([$user_id]);
$wishlist = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>My Wishlist</h1>
        <p class="lead">Your saved favorite items</p>
    </div>
</section>

<div class="container">
    <?php if (count($wishlist) > 0): ?>
    <div class="row g-4">
        <?php foreach ($wishlist as $item): ?>
        <div class="col-lg-3 col-md-6">
            <div class="card product-card card-hover h-100">
                <img src="uploads/products/<?php echo $item['image']; ?>" 
                     class="card-img-top" alt="<?php echo $item['name']; ?>"
                     onerror="this.src='assets/images/default-product.jpg'">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold"><?php echo $item['name']; ?></h5>
                    <p class="price">LKR <?php echo number_format($item['price'], 2); ?></p>
                    <?php if ($item['product_status'] == 'active'): ?>
                    <button onclick="addToCart(<?php echo $item['product_id']; ?>)" 
                            class="btn btn-primary-custom btn-sm w-100">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                    <?php else: ?>
                    <button class="btn btn-secondary btn-sm w-100" disabled>Unavailable</button>
                    <?php endif; ?>
                    <a href="wishlist.php?remove=<?php echo $item['product_id']; ?>" 
                       class="btn btn-outline-danger btn-sm w-100 mt-2"
                       onclick="return confirm('Remove from wishlist?')">
                        <i class="fas fa-heart-broken"></i> Remove
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-heart" style="font-size: 4rem; color: #ccc;"></i>
        <h4 class="mt-3 text-muted">Your wishlist is empty.</h4>
        <a href="products.php" class="btn btn-primary-custom mt-3">Browse Products</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>