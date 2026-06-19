<?php
// ============================================
// FILE: includes/footer.php
// ============================================
// Site Footer
// ============================================
?>
<!-- Footer -->
<footer class="footer-custom">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5><i class="fas fa-spa text-accent"></i> Glow & Grace</h5>
                <p class="mt-3">Your one-stop destination for premium beauty services and quality products. We help you look and feel your best.</p>
                <div class="social-icons mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="services.php">Services</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="about.php">About Us</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Services</h5>
                <ul class="list-unstyled">
                    <li><a href="services.php">Hair Styling</a></li>
                    <li><a href="services.php">Makeup</a></li>
                    <li><a href="services.php">Spa & Massage</a></li>
                    <li><a href="services.php">Nail Art</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Contact Info</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-map-marker-alt me-2"></i> 123 Beauty Lane, Colombo</li>
                    <li><i class="fas fa-phone me-2"></i> +94 77 123 4567</li>
                    <li><i class="fas fa-envelope me-2"></i> info@glowandgrace.com</li>
                    <li><i class="fas fa-clock me-2"></i> Mon-Sat: 9:00 AM - 7:00 PM</li>
                </ul>
            </div>
        </div>
        <hr class="border-light opacity-25 my-4">
        <div class="text-center">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Glow & Grace. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery (for AJAX) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Custom JS -->
<script>
    // Auto-hide toasts after 4 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const toasts = document.querySelectorAll('.toast');
        toasts.forEach(function(toast) {
            setTimeout(function() {
                const bsToast = new bootstrap.Toast(toast);
                bsToast.hide();
            }, 4000);
        });
    });

    // Add to cart via AJAX
    function addToCart(productId) {
        $.ajax({
            url: 'ajax/add-to-cart.php',
            type: 'POST',
            data: { product_id: productId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update cart badge
                    $('.badge-cart').text(response.cart_count);
                    // Show toast notification
                    showToast('success', response.message);
                } else {
                    showToast('danger', response.message || 'Something went wrong');
                }
            },
            error: function() {
                showToast('danger', 'Failed to add to cart');
            }
        });
    }

    // Add to wishlist via AJAX
    function addToWishlist(productId) {
        $.ajax({
            url: 'ajax/add-to-wishlist.php',
            type: 'POST',
            data: { product_id: productId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message);
                    if (response.action === 'added') {
                        $('.wishlist-btn[data-product="' + productId + '"]').html('<i class="fas fa-heart text-danger"></i>');
                    } else {
                        $('.wishlist-btn[data-product="' + productId + '"]').html('<i class="far fa-heart"></i>');
                    }
                } else {
                    showToast('danger', response.message || 'Something went wrong');
                }
            },
            error: function() {
                showToast('danger', 'Failed to update wishlist');
            }
        });
    }

    // Show toast notification
    function showToast(type, message) {
        const bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
        const toastHtml = `
            <div class="toast align-items-center text-white ${bgClass} border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        $('.toast-container').append(toastHtml);
        setTimeout(function() {
            $('.toast-container .toast:last').remove();
        }, 4000);
    }

    // Update cart quantity
    function updateCartQuantity(cartId, action) {
        $.ajax({
            url: 'ajax/update-cart.php',
            type: 'POST',
            data: { cart_id: cartId, action: action },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    showToast('danger', response.message || 'Failed to update');
                }
            },
            error: function() {
                showToast('danger', 'Failed to update cart');
            }
        });
    }

    // Remove from cart
    function removeFromCart(cartId) {
        if (confirm('Are you sure you want to remove this item?')) {
            $.ajax({
                url: 'ajax/remove-from-cart.php',
                type: 'POST',
                data: { cart_id: cartId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        showToast('danger', response.message || 'Failed to remove');
                    }
                },
                error: function() {
                    showToast('danger', 'Failed to remove from cart');
                }
            });
        }
    }
</script>
</body>
</html>