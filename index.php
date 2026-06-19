<?php
// ============================================
// FILE: index.php
// ============================================
// Home Page
// ============================================

require_once 'config/db.php';
$page_title = 'Home - Glow & Grace';
include 'includes/header.php';

// Fetch featured services
$services = $pdo->query("SELECT * FROM services WHERE status = 'active' ORDER BY id DESC LIMIT 4")->fetchAll();

// Fetch featured products
$products = $pdo->query("SELECT * FROM products WHERE status = 'active' ORDER BY id DESC LIMIT 4")->fetchAll();
?>

<!-- Page Banner -->
<section class="page-banner text-center" style="background: linear-gradient(135deg, #6a1b9a, #4a148c);">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to Glow & Grace</h1>
        <p class="lead">Premium Beauty Services & Quality Products</p>
        <a href="services.php" class="btn btn-light btn-lg rounded-pill px-5 mt-3">
            <i class="fas fa-spa me-2"></i> Explore Services
        </a>
        <a href="products.php" class="btn btn-outline-light btn-lg rounded-pill px-5 mt-3 ms-2">
            <i class="fas fa-shopping-bag me-2"></i> Shop Now
        </a>
    </div>
</section>

<div class="container">

    <!-- Services Section -->
    <section class="my-5">
        <h2 class="section-title">Our Premium Services</h2>
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
            <div class="col-lg-3 col-md-6">
                <div class="card service-card card-hover h-100">
                    <img src="uploads/services/<?php echo $service['image']; ?>" 
                         class="card-img-top" alt="<?php echo $service['name']; ?>"
                         onerror="this.src='assets/images/default-service.jpg'">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold"><?php echo $service['name']; ?></h5>
                        <p class="card-text text-muted small"><?php echo substr($service['description'], 0, 60); ?>...</p>
                        <p class="price">LKR <?php echo number_format($service['price'], 2); ?></p>
                        <a href="book-appointment.php?service_id=<?php echo $service['id']; ?>" 
                           class="btn btn-primary-custom btn-sm">Book Now</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="services.php" class="btn btn-outline-primary-custom">View All Services</a>
        </div>
    </section>

    <!-- Products Section -->
    <section class="my-5">
        <h2 class="section-title">Featured Products</h2>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-6">
                <div class="card product-card card-hover h-100">
                    <img src="uploads/products/<?php echo $product['image']; ?>" 
                         class="card-img-top" alt="<?php echo $product['name']; ?>"
                         onerror="this.src='assets/images/default-product.jpg'">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold"><?php echo $product['name']; ?></h5>
                        <p class="card-text text-muted small"><?php echo substr($product['description'], 0, 50); ?>...</p>
                        <p class="price">LKR <?php echo number_format($product['price'], 2); ?></p>
                        <?php if (isLoggedIn()): ?>
                        <button onclick="addToCart(<?php echo $product['id']; ?>)" 
                                class="btn btn-primary-custom btn-sm">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                        <?php else: ?>
                        <a href="login.php" class="btn btn-primary-custom btn-sm">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-outline-primary-custom">View All Products</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="my-5 p-5 rounded-4" style="background: linear-gradient(135deg, #f3e5f5, #e8dff5);">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Why Choose Us?</h2>
                <p class="lead">We combine luxury with affordability to give you the best beauty experience.</p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check-circle text-primary me-2"></i> <strong>Expert Professionals</strong> - Certified and experienced stylists</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-primary me-2"></i> <strong>Premium Products</strong> - Only the best quality products</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-primary me-2"></i> <strong>Affordable Prices</strong> - Luxury services at budget-friendly rates</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-primary me-2"></i> <strong>Convenient Booking</strong> - Easy online appointment scheduling</li>
                </ul>
                <a href="about.php" class="btn btn-primary-custom">Learn More</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?w=600&h=400&fit=crop" 
                     alt="Beauty Salon" class="img-fluid rounded-4 shadow">
            </div>
        </div>
    </section>

</div>

<?php include 'includes/footer.php'; ?>