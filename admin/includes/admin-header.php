<?php
// ============================================
// FILE: admin/includes/admin-header.php
// ============================================
// Admin Header
// ============================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --admin-primary: #6a1b9a;
            --admin-sidebar: #1a0a2a;
            --admin-card-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0ebf5;
        }
        .admin-sidebar {
            background: var(--admin-sidebar);
            min-height: 100vh;
            padding: 20px 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar .brand {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        .admin-sidebar .brand i {
            color: #ce93d8;
            margin-right: 10px;
        }
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 24px;
            border-radius: 10px;
            margin: 4px 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .admin-sidebar .nav-link i {
            width: 24px;
            margin-right: 10px;
        }
        .admin-content {
            padding: 25px 30px;
        }
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px 25px;
            box-shadow: var(--admin-card-shadow);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .admin-topbar {
            background: #fff;
            border-radius: 16px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: var(--admin-card-shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-topbar h4 {
            margin: 0;
            font-weight: 700;
            color: var(--admin-primary);
        }
        .admin-topbar .admin-user {
            color: #666;
            font-weight: 500;
        }
        .admin-topbar .admin-user i {
            color: var(--admin-primary);
            margin-right: 8px;
        }
        .btn-admin {
            background: var(--admin-primary);
            border: none;
            color: #fff;
            padding: 8px 24px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-admin:hover {
            background: #4a148c;
            color: #fff;
            transform: translateY(-2px);
        }
        .btn-admin-outline {
            border: 2px solid var(--admin-primary);
            color: var(--admin-primary);
            background: transparent;
            padding: 6px 22px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-admin-outline:hover {
            background: var(--admin-primary);
            color: #fff;
        }
        .table-admin {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--admin-card-shadow);
        }
        .table-admin thead {
            background: #f8f5fc;
        }
        .table-admin th {
            font-weight: 600;
            border-bottom: 2px solid #e8e0f0;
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
        @media (max-width: 768px) {
            .admin-sidebar {
                min-height: auto;
                height: auto;
                position: relative;
            }
            .admin-content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<div class="container-fluid px-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-2 col-lg-2 admin-sidebar d-none d-md-block">
            <div class="brand">
                <i class="fas fa-crown"></i> Admin
            </div>
            <nav class="nav flex-column">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-services.php' ? 'active' : ''; ?>" href="manage-services.php">
                    <i class="fas fa-concierge-bell"></i> Services
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-products.php' ? 'active' : ''; ?>" href="manage-products.php">
                    <i class="fas fa-box"></i> Products
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-appointments.php' ? 'active' : ''; ?>" href="manage-appointments.php">
                    <i class="fas fa-calendar-check"></i> Appointments
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-orders.php' ? 'active' : ''; ?>" href="manage-orders.php">
                    <i class="fas fa-shopping-cart"></i> Orders
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-users.php' ? 'active' : ''; ?>" href="manage-users.php">
                    <i class="fas fa-users"></i> Users
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-messages.php' ? 'active' : ''; ?>" href="manage-messages.php">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a class="nav-link text-danger" href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 col-lg-10 admin-content">
            <!-- Top Bar -->
            <div class="admin-topbar">
                <h4><i class="fas fa-crown text-warning me-2"></i> <?php echo $page_title ?? 'Dashboard'; ?></h4>
                <div class="admin-user">
                    <i class="fas fa-user-circle"></i>
                    <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>
                    <a href="../logout.php" class="btn btn-sm btn-outline-danger ms-3">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>