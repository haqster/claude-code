<?php
/**
 * Golpoo - Homepage
 * Bangla Skincare eCommerce Website
 */

require_once __DIR__ . '/config/database.php';

// Get featured products
$stmt = db()->query("SELECT p.*, c.name_bn as category_name, b.name as brand_name
                     FROM products p
                     LEFT JOIN categories c ON p.category_id = c.id
                     LEFT JOIN brands b ON p.brand_id = b.id
                     WHERE p.is_featured = 1 AND p.is_active = 1
                     ORDER BY p.created_at DESC LIMIT 8");
$featuredProducts = $stmt->fetchAll();

// Get bestseller products
$stmt = db()->query("SELECT p.*, c.name_bn as category_name, b.name as brand_name
                     FROM products p
                     LEFT JOIN categories c ON p.category_id = c.id
                     LEFT JOIN brands b ON p.brand_id = b.id
                     WHERE p.is_bestseller = 1 AND p.is_active = 1
                     ORDER BY p.created_at DESC LIMIT 8");
$bestsellerProducts = $stmt->fetchAll();

// Get all categories
$stmt = db()->query("SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY sort_order LIMIT 10");
$categories = $stmt->fetchAll();

// Get skin concerns
$stmt = db()->query("SELECT * FROM skin_concerns WHERE is_active = 1 LIMIT 10");
$skinConcerns = $stmt->fetchAll();

// Get new arrivals
$stmt = db()->query("SELECT p.*, c.name_bn as category_name, b.name as brand_name
                     FROM products p
                     LEFT JOIN categories c ON p.category_id = c.id
                     LEFT JOIN brands b ON p.brand_id = b.id
                     WHERE p.is_active = 1
                     ORDER BY p.created_at DESC LIMIT 4");
$newArrivals = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h1>আপনার ত্বকের যত্নে<br>বিশ্বস্ত সঙ্গী</h1>
                <p>বাংলাদেশের সেরা স্কিনকেয়ার প্রোডাক্ট শপ। পান ১০০% অরিজিনাল ও মানসম্পন্ন বিউটি প্রোডাক্ট সাশ্রয়ী মূল্যে।</p>
                <div class="hero-buttons">
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag"></i> শপিং করুন
                    </a>
                    <a href="<?php echo SITE_URL; ?>/products.php?sale=1" class="btn btn-outline btn-lg">
                        <i class="fas fa-tags"></i> অফার দেখুন
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <img src="<?php echo SITE_URL; ?>/images/banners/hero-skincare.jpg" alt="স্কিনকেয়ার প্রোডাক্ট">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">ক্যাটাগরি অনুযায়ী কিনুন</h2>
            <p class="section-subtitle">আপনার পছন্দের ক্যাটাগরি বেছে নিন</p>
        </div>
        <div class="categories-grid">
            <?php
            $categoryIcons = [
                'skin-care' => 'fa-spa',
                'hair-care' => 'fa-pump-soap',
                'makeup' => 'fa-palette',
                'body-care' => 'fa-hand-sparkles',
                'face-wash' => 'fa-hand-holding-droplet',
                'moisturizer' => 'fa-droplet',
                'sunscreen' => 'fa-sun',
                'serum' => 'fa-flask',
                'toner' => 'fa-spray-can',
                'lip-care' => 'fa-lips'
            ];
            foreach ($categories as $category):
                $icon = $categoryIcons[$category['slug']] ?? 'fa-box';
            ?>
            <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $category['slug']; ?>" class="category-card">
                <div class="category-icon">
                    <i class="fas <?php echo $icon; ?>"></i>
                </div>
                <h3><?php echo $category['name_bn']; ?></h3>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section" style="background: var(--gray-100);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">বেস্ট সেলার প্রোডাক্ট</h2>
            <p class="section-subtitle">সবচেয়ে জনপ্রিয় পণ্যসমূহ</p>
        </div>
        <div class="products-grid">
            <?php foreach ($bestsellerProducts as $product): ?>
            <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: var(--spacing-xl);">
            <a href="<?php echo SITE_URL; ?>/products.php?bestseller=1" class="btn btn-outline">
                সব দেখুন <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Promo Banners -->
<section class="section">
    <div class="container">
        <div class="promo-grid">
            <a href="<?php echo SITE_URL; ?>/products.php?sale=1" class="promo-card">
                <div style="background: linear-gradient(135deg, #ff6b9d, #c44569); padding: 2rem; border-radius: var(--radius-lg); color: white; text-align: center;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">বিশেষ অফার</h3>
                    <p style="font-size: 2.5rem; font-weight: 700;">৫০% পর্যন্ত ছাড়</p>
                    <p>সীমিত সময়ের জন্য</p>
                </div>
            </a>
            <a href="<?php echo SITE_URL; ?>/category.php?slug=skin-care" class="promo-card">
                <div style="background: linear-gradient(135deg, #a8e6cf, #56ab91); padding: 2rem; border-radius: var(--radius-lg); color: white; text-align: center;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">স্কিন কেয়ার</h3>
                    <p style="font-size: 2.5rem; font-weight: 700;">নতুন কালেকশন</p>
                    <p>প্রাকৃতিক উপাদানে তৈরি</p>
                </div>
            </a>
            <a href="<?php echo SITE_URL; ?>/products.php" class="promo-card">
                <div style="background: linear-gradient(135deg, #dda0dd, #9370db); padding: 2rem; border-radius: var(--radius-lg); color: white; text-align: center;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">ফ্রি ডেলিভারি</h3>
                    <p style="font-size: 2.5rem; font-weight: 700;"><?php echo formatPrice(FREE_SHIPPING_MIN); ?>+</p>
                    <p>অর্ডারে সারাদেশে</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Shop by Concern -->
<section class="section" style="background: var(--gray-100);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">সমস্যা অনুযায়ী সমাধান</h2>
            <p class="section-subtitle">আপনার ত্বকের সমস্যার জন্য সঠিক পণ্য খুঁজুন</p>
        </div>
        <div class="concerns-grid">
            <?php
            $concernImages = [
                'acne' => '👩‍🦱',
                'anti-aging' => '✨',
                'dark-spots' => '🔆',
                'dry-skin' => '💧',
                'oily-skin' => '🧴',
                'sensitive-skin' => '🌸',
                'pigmentation' => '🎯',
                'dark-circles' => '👁️',
                'sun-protection' => '☀️',
                'whitening' => '⭐'
            ];
            foreach ($skinConcerns as $concern):
            ?>
            <a href="<?php echo SITE_URL; ?>/products.php?concern=<?php echo $concern['slug']; ?>" class="concern-card">
                <div style="background: linear-gradient(135deg, var(--primary-light), var(--primary)); width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 1rem;">
                    <span style="font-size: 3rem; margin-bottom: 0.5rem;"><?php echo $concernImages[$concern['slug']] ?? '🎯'; ?></span>
                    <h3 style="color: white; font-size: 1rem;"><?php echo $concern['name_bn']; ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">নতুন এসেছে</h2>
            <p class="section-subtitle">সদ্য যোগ হওয়া পণ্যসমূহ</p>
        </div>
        <div class="products-grid">
            <?php foreach ($newArrivals as $product): ?>
            <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: var(--spacing-xl);">
            <a href="<?php echo SITE_URL; ?>/products.php?new=1" class="btn btn-outline">
                সব দেখুন <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number">১০০%</div>
                <div class="stat-label">অরিজিনাল প্রোডাক্ট</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <div class="stat-number">৫০০+</div>
                <div class="stat-label">বিউটি প্রোডাক্ট</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-star"></i></div>
                <div class="stat-number">৫০+</div>
                <div class="stat-label">বিশ্বস্ত ব্র্যান্ড</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-number">১০,০০০+</div>
                <div class="stat-label">সন্তুষ্ট গ্রাহক</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">ফিচার্ড প্রোডাক্ট</h2>
            <p class="section-subtitle">আমাদের বিশেষ বাছাই করা পণ্যসমূহ</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
            <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: var(--spacing-xl);">
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">
                সকল পণ্য দেখুন <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
