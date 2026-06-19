<?php
// ============================================
// FILE: services.php
// ============================================
// View All Services
// ============================================

require_once 'config/db.php';
$page_title = 'Our Services - Glow & Grace';
include 'includes/header.php';

// Fetch all active services
$services = $pdo->query("SELECT * FROM services WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Our Services</h1>
        <p class="lead">Discover our premium beauty services</p>
    </div>
</section>

<div class="container">
    <div class="row g-4">
        <?php if (count($services) > 0): ?>
            <?php foreach ($services as $service): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card service-card card-hover h-100">
                    <img src="uploads/services/<?php echo $service['image']; ?>" 
                         class="card-img-top" alt="<?php echo $service['name']; ?>"
                         onerror="this.src='assets/images/default-service.jpg'">
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><?php echo $service['name']; ?></h5>
                        <p class="card-text text-muted"><?php echo nl2br($service['description']); ?></p>
                        <p class="price">LKR <?php echo number_format($service['price'], 2); ?></p>
                        <a href="book-appointment.php?service_id=<?php echo $service['id']; ?>" 
                           class="btn btn-primary-custom w-100">Book Appointment</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-concierge-bell" style="font-size: 4rem; color: #ccc;"></i>
                <h4 class="mt-3 text-muted">No services available at the moment.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>