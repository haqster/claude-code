<?php
/**
 * Product Card Component
 * Used in product listings
 */

$hasDiscount = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
$currentPrice = $hasDiscount ? $product['sale_price'] : $product['price'];
$discountPercent = $hasDiscount ? round((($product['price'] - $product['sale_price']) / $product['price']) * 100) : 0;
?>
<div class="product-card">
    <div class="product-image">
        <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $product['slug']; ?>">
            <?php if (!empty($product['image'])): ?>
                <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name_bn']); ?>">
            <?php else: ?>
                <img src="<?php echo SITE_URL; ?>/images/product-placeholder.jpg" alt="<?php echo htmlspecialchars($product['name_bn']); ?>">
            <?php endif; ?>
        </a>

        <!-- Badges -->
        <div class="product-badges">
            <?php if ($hasDiscount): ?>
                <span class="badge badge-sale">-<?php echo $discountPercent; ?>%</span>
            <?php endif; ?>
            <?php if (!empty($product['is_new'])): ?>
                <span class="badge badge-new">নতুন</span>
            <?php endif; ?>
            <?php if (!empty($product['is_bestseller'])): ?>
                <span class="badge badge-bestseller">বেস্ট সেলার</span>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="product-actions">
            <button class="product-action-btn add-to-wishlist" data-product-id="<?php echo $product['id']; ?>" title="উইশলিস্টে যোগ করুন">
                <i class="far fa-heart"></i>
            </button>
            <button class="product-action-btn quick-view" data-product-id="<?php echo $product['id']; ?>" title="দ্রুত দেখুন">
                <i class="far fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="product-info">
        <?php if (!empty($product['brand_name'])): ?>
            <div class="product-brand"><?php echo htmlspecialchars($product['brand_name']); ?></div>
        <?php endif; ?>

        <h3 class="product-title">
            <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $product['slug']; ?>">
                <?php echo htmlspecialchars($product['name_bn']); ?>
            </a>
        </h3>

        <div class="product-price">
            <span class="price-current"><?php echo formatPrice($currentPrice); ?></span>
            <?php if ($hasDiscount): ?>
                <span class="price-original"><?php echo formatPrice($product['price']); ?></span>
            <?php endif; ?>
        </div>

        <button class="btn btn-primary btn-sm add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
            <i class="fas fa-shopping-cart"></i> কার্টে যোগ করুন
        </button>
    </div>
</div>
