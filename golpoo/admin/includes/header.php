<?php
/**
 * Golpoo Admin - Header
 */

require_once __DIR__ . '/../../config/database.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>অ্যাডমিন প্যানেল - <?php echo SITE_NAME; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">

    <style>
        body {
            background: var(--gray-100);
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <a href="<?php echo SITE_URL; ?>/admin/" class="logo">
                <span class="logo-icon"><i class="fas fa-spa"></i></span>
                <span class="logo-text" style="-webkit-text-fill-color: white;"><?php echo SITE_NAME; ?></span>
            </a>

            <nav>
                <ul class="admin-nav">
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/" class="<?php echo $currentPage === 'index' ? 'active' : ''; ?>">
                            <i class="fas fa-home"></i> ড্যাশবোর্ড
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="<?php echo $currentPage === 'orders' || $currentPage === 'order' ? 'active' : ''; ?>">
                            <i class="fas fa-shopping-bag"></i> অর্ডার
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/products.php" class="<?php echo $currentPage === 'products' || $currentPage === 'product-edit' ? 'active' : ''; ?>">
                            <i class="fas fa-box"></i> পণ্য
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="<?php echo $currentPage === 'categories' ? 'active' : ''; ?>">
                            <i class="fas fa-tags"></i> ক্যাটাগরি
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/brands.php" class="<?php echo $currentPage === 'brands' ? 'active' : ''; ?>">
                            <i class="fas fa-star"></i> ব্র্যান্ড
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/customers.php" class="<?php echo $currentPage === 'customers' ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i> গ্রাহক
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/settings.php" class="<?php echo $currentPage === 'settings' ? 'active' : ''; ?>">
                            <i class="fas fa-cog"></i> সেটিংস
                        </a>
                    </li>
                    <li style="margin-top: 2rem; border-top: 1px solid var(--gray-700); padding-top: 1rem;">
                        <a href="<?php echo SITE_URL; ?>" target="_blank">
                            <i class="fas fa-external-link-alt"></i> সাইট দেখুন
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/logout.php">
                            <i class="fas fa-sign-out-alt"></i> লগআউট
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <!-- Top Bar -->
            <div class="admin-header">
                <h1 style="font-size: 1.5rem;"><?php echo $pageTitle ?? 'অ্যাডমিন প্যানেল'; ?></h1>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <span>স্বাগতম, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'অ্যাডমিন'); ?></span>
                </div>
            </div>

            <!-- Flash Message -->
            <?php $flash = getFlash(); if ($flash): ?>
            <div class="flash-message flash-<?php echo $flash['type']; ?>" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: var(--radius-md);">
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>
