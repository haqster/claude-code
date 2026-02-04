<?php
require_once __DIR__ . '/../config/database.php';

// Get categories for navigation
$stmt = db()->query("SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY sort_order");
$navCategories = $stmt->fetchAll();

// Get cart count
$cartCount = getCartCount();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="গল্পু - বাংলাদেশের সেরা স্কিনকেয়ার ও বিউটি প্রোডাক্ট শপ। ১০০% অরিজিনাল পণ্য।">
    <meta name="keywords" content="স্কিনকেয়ার, বিউটি, প্রসাধনী, বাংলাদেশ, অনলাইন শপ">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME . ' - ' . SITE_TAGLINE; ?></title>

    <!-- Google Fonts - Bangla -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>/images/favicon.png">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <span><i class="fas fa-phone-alt"></i> <?php echo getSetting('site_phone', '+880 1700-000000'); ?></span>
                    <span><i class="fas fa-envelope"></i> <?php echo getSetting('site_email', 'info@golpoo.com'); ?></span>
                </div>
                <div class="top-bar-right">
                    <span><i class="fas fa-truck"></i> ঢাকায় ডেলিভারি <?php echo formatPrice(SHIPPING_DHAKA); ?></span>
                    <span><i class="fas fa-gift"></i> <?php echo formatPrice(FREE_SHIPPING_MIN); ?>+ অর্ডারে ফ্রি ডেলিভারি</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="<?php echo SITE_URL; ?>" class="logo">
                    <span class="logo-icon"><i class="fas fa-spa"></i></span>
                    <span class="logo-text"><?php echo SITE_NAME; ?></span>
                </a>

                <!-- Search Bar -->
                <div class="search-bar">
                    <form action="<?php echo SITE_URL; ?>/search.php" method="GET">
                        <input type="text" name="q" placeholder="পণ্য খুঁজুন..." autocomplete="off">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>

                <!-- Header Actions -->
                <div class="header-actions">
                    <?php if (isLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>/account.php" class="header-action" title="আমার অ্যাকাউন্ট">
                            <i class="fas fa-user"></i>
                            <span>অ্যাকাউন্ট</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login.php" class="header-action" title="লগইন">
                            <i class="fas fa-user"></i>
                            <span>লগইন</span>
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo SITE_URL; ?>/wishlist.php" class="header-action" title="উইশলিস্ট">
                        <i class="fas fa-heart"></i>
                        <span>উইশলিস্ট</span>
                    </a>

                    <a href="<?php echo SITE_URL; ?>/cart.php" class="header-action cart-icon" title="কার্ট">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count"><?php echo $cartCount; ?></span>
                        <span>কার্ট</span>
                    </a>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="main-nav">
        <div class="container">
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo SITE_URL; ?>">হোম</a></li>
                <?php foreach ($navCategories as $cat): ?>
                    <li><a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $cat['slug']; ?>"><?php echo $cat['name_bn']; ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?php echo SITE_URL; ?>/products.php">সকল পণ্য</a></li>
                <li class="nav-highlight"><a href="<?php echo SITE_URL; ?>/products.php?sale=1"><i class="fas fa-tags"></i> অফার</a></li>
            </ul>
        </div>
    </nav>

    <!-- Flash Message -->
    <?php $flash = getFlash(); if ($flash): ?>
    <div class="flash-message flash-<?php echo $flash['type']; ?>">
        <div class="container">
            <?php echo $flash['message']; ?>
            <button class="flash-close">&times;</button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="main-content">
