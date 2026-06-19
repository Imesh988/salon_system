<?php
// ============================================
// FILE: includes/header.php
// ============================================
// Site Header with Navigation
// ============================================

// Include database config if not already included
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Salon & Shop'; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #6a1b9a;
            --secondary-color: #ce93d8;
            --accent-color: #f8bbd0;
            --dark-color: #2a1a3a;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f5fc;
            padding-top: 70px;
        }
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-color), #4a148c);
            box-shadow: 0 4px 20px rgba(106, 27, 154, 0.3);
            padding: 12px 0;
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: #fff;
            letter-spacing: 1px;
        }
        .navbar-custom .navbar-brand i {
            color: var(--accent-color);
            margin-right: 10px;
        }
        .navbar-custom .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            padding: 8px 18px !important;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .navbar-custom .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: #fff !important;
            transform: translateY(-2px);
        }
        .navbar-custom .nav-link i {
            margin-right: 6px;
        }
        .navbar-custom .dropdown-menu {
            background: #fff;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            border-radius: 12px;
            padding: 8px 0;
        }
        .navbar-custom .dropdown-item {
            color: var(--dark-color);
            padding: 10px 24px;
            font-weight: 500;
        }
        .navbar-custom .dropdown-item:hover {
            background: #f3e5f5;
            color: var(--primary-color);
        }
        .navbar-custom .badge-cart {
            background: #ff6f00;
            color: #fff;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-left: -8px;
            margin-top: -12px;
            position: relative;
            top: -8px;
        }
        .navbar-custom .btn-login {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.4);
            color: #fff !important;
            border-radius: 25px;
            padding: 6px 22px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .navbar-custom .btn-login:hover {
            background: #fff;
            color: var(--primary-color) !important;
            transform: translateY(-2px);
        }
        .page-banner {
            background: linear-gradient(135deg, var(--primary-color), #7b1fa2);
            color: #fff;
            padding: 40px 0;
            margin-bottom: 30px;
            border-radius: 0 0 30px 30px;
        }
        .page-banner h1 {
            font-weight: 700;
            font-size: 2.5rem;
        }
        .page-banner .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
        }
        .page-banner .breadcrumb-item a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }
        .page-banner .breadcrumb-item.active {
            color: #fff;
        }
        .card-hover {
            transition: all 0.3s ease;
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(106, 27, 154, 0.15);
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), #7b1fa2);
            border: none;
            padding: 10px 30px;
            border-radius: 30px;
            font-weight: 600;
            color: #fff;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(106, 27, 154, 0.4);
            color: #fff;
        }
        .btn-outline-primary-custom {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 8px 28px;
            border-radius: 30px;
            font-weight: 600;
            background: transparent;
            transition: all 0.3s ease;
        }
        .btn-outline-primary-custom:hover {
            background: var(--primary-color);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(106, 27, 154, 0.3);
        }
        .footer-custom {
            background: linear-gradient(135deg, #1a0a2a, var(--dark-color));
            color: rgba(255,255,255,0.8);
            padding: 60px 0 30px;
            margin-top: 50px;
        }
        .footer-custom h5 {
            color: #fff;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .footer-custom a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .footer-custom a:hover {
            color: var(--accent-color);
            padding-left: 5px;
        }
        .footer-custom .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: #fff;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        .footer-custom .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }
        .section-title {
            position: relative;
            margin-bottom: 40px;
            font-weight: 700;
            color: var(--dark-color);
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }
        .section-title.text-center:after {
            left: 50%;
            transform: translateX(-50%);
        }
        .product-card .card-img-top {
            height: 220px;
            object-fit: cover;
        }
        .product-card .price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.3rem;
        }
        .product-card .old-price {
            color: #999;
            text-decoration: line-through;
            font-size: 0.9rem;
            margin-left: 10px;
        }
        .service-card .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .status-badge {
            padding: 4px 16px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-pending { background: #fff3e0; color: #e65100; }
        .status-confirmed { background: #e3f2fd; color: #0d47a1; }
        .status-completed { background: #e8f5e9; color: #1b5e20; }
        .status-cancelled { background: #fce4ec; color: #b71c1c; }
        .status-in-progress { background: #fff3e0; color: #e65100; }
        .status-delivered { background: #e8f5e9; color: #1b5e20; }
        .status-active { background: #e8f5e9; color: #1b5e20; }
        .status-inactive { background: #fce4ec; color: #b71c1c; }
        .toast-container {
            position: fixed;
            top: 90px;
            right: 20px;
            z-index: 9999;
        }
        .img-thumbnail-custom {
            border-radius: 12px;
            object-fit: cover;
        }
        @media (max-width: 768px) {
            .navbar-custom .navbar-brand {
                font-size: 1.2rem;
            }
            .page-banner h1 {
                font-size: 1.8rem;
            }
            body {
                padding-top: 60px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-spa"></i> Glow & Grace
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="services.php"><i class="fas fa-concierge-bell"></i> Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="products.php"><i class="fas fa-shopping-bag"></i> Products</a>
                </li>
                <?php if (isLoggedIn()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-id-card"></i> My Profile</a></li>
                        <li><a class="dropdown-item" href="appointments.php"><i class="fas fa-calendar-check"></i> My Appointments</a></li>
                        <li><a class="dropdown-item" href="orders.php"><i class="fas fa-box"></i> My Orders</a></li>
                        <li><a class="dropdown-item" href="wishlist.php"><i class="fas fa-heart"></i> Wishlist</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="cart.php">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge-cart"><?php echo getCartCount($_SESSION['user_id']); ?></span>
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link btn-login" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-login" href="register.php"><i class="fas fa-user-plus"></i> Register</a>
                </li>
                <?php endif; ?>
            </ul>
            <?php if (isAdminLoggedIn()): ?>
            <a href="admin/" class="btn btn-sm btn-light ms-2" style="border-radius:30px;">
                <i class="fas fa-crown text-warning"></i> Admin
            </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Toast Notification Container -->
<div class="toast-container">
    <?php if (isset($_SESSION['success'])): ?>
    <div class="toast align-items-center text-white bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
    <div class="toast align-items-center text-white bg-danger border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
</div>