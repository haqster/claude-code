<?php
/**
 * Golpoo - Single Product Page
 */

require_once __DIR__ . '/config/database.php';

if (empty($_GET['slug'])) {
    redirect(SITE_URL . '/products.php');
}

$slug = clean($_GET['slug']);

// Get product details
$stmt = db()->prepare("SELECT p.*, c.name_bn as category_name, c.slug as category_slug, b.name as brand_name
                       FROM products p
                       LEFT JOIN categories c ON p.category_id = c.id
                       LEFT JOIN brands b ON p.brand_id = b.id
                       WHERE p.slug = ? AND p.is_active = 1");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'পণ্যটি পাওয়া যায়নি');
    redirect(SITE_URL . '/products.php');
}

// Update view count
$stmt = db()->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
$stmt->execute([$product['id']]);

// Get related products
$stmt = db()->prepare("SELECT p.*, c.name_bn as category_name, b.name as brand_name
                       FROM products p
                       LEFT JOIN categories c ON p.category_id = c.id
                       LEFT JOIN brands b ON p.brand_id = b.id
                       WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1
                       ORDER BY RAND() LIMIT 4");
$stmt->execute([$product['category_id'], $product['id']]);
$relatedProducts = $stmt->fetchAll();

// Get product reviews
$stmt = db()->prepare("SELECT * FROM reviews WHERE product_id = ? AND is_approved = 1 ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$product['id']]);
$reviews = $stmt->fetchAll();

// Calculate average rating
$stmt = db()->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE product_id = ? AND is_approved = 1");
$stmt->execute([$product['id']]);
$ratingData = $stmt->fetch();
$avgRating = round($ratingData['avg_rating'] ?? 0, 1);
$totalReviews = $ratingData['total_reviews'] ?? 0;

$hasDiscount = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
$currentPrice = $hasDiscount ? $product['sale_price'] : $product['price'];
$discountPercent = $hasDiscount ? round((($product['price'] - $product['sale_price']) / $product['price']) * 100) : 0;

$pageTitle = $product['name_bn'];

include __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="<?php echo SITE_URL; ?>">হোম</a></li>
            <?php if ($product['category_name']): ?>
                <li><a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $product['category_slug']; ?>"><?php echo $product['category_name']; ?></a></li>
            <?php endif; ?>
            <li><?php echo $product['name_bn']; ?></li>
        </ul>
    </div>
</div>

<!-- Product Detail -->
<section class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="product-main-image">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name_bn']); ?>" id="mainImage">
                    <?php else: ?>
                        <img src="<?php echo SITE_URL; ?>/images/product-placeholder.jpg" alt="<?php echo htmlspecialchars($product['name_bn']); ?>" id="mainImage">
                    <?php endif; ?>

                    <?php if ($hasDiscount): ?>
                        <span class="badge badge-sale" style="position: absolute; top: 1rem; left: 1rem; font-size: 1rem; padding: 0.5rem 1rem;">-<?php echo $discountPercent; ?>% ছাড়</span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product['images'])): ?>
                <div class="product-thumbs">
                    <div class="product-thumb active" onclick="changeImage('<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['image']; ?>')">
                        <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['image']; ?>" alt="">
                    </div>
                    <?php
                    $images = json_decode($product['images'], true);
                    if ($images):
                        foreach ($images as $img):
                    ?>
                    <div class="product-thumb" onclick="changeImage('<?php echo SITE_URL; ?>/uploads/products/<?php echo $img; ?>')">
                        <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $img; ?>" alt="">
                    </div>
                    <?php endforeach; endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Product Info -->
            <div class="product-detail-info">
                <?php if ($product['brand_name']): ?>
                    <div class="product-brand" style="font-size: 0.875rem; color: var(--primary); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($product['brand_name']); ?></div>
                <?php endif; ?>

                <h1><?php echo htmlspecialchars($product['name_bn']); ?></h1>

                <div class="product-meta">
                    <div class="product-rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="<?php echo $i <= $avgRating ? 'fas' : 'far'; ?> fa-star"></i>
                        <?php endfor; ?>
                        <span>(<?php echo $totalReviews; ?> রিভিউ)</span>
                    </div>
                    <?php if ($product['sku']): ?>
                        <span>SKU: <?php echo $product['sku']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="product-detail-price">
                    <span class="price-current"><?php echo formatPrice($currentPrice); ?></span>
                    <?php if ($hasDiscount): ?>
                        <span class="price-original"><?php echo formatPrice($product['price']); ?></span>
                        <span class="discount-percent">-<?php echo $discountPercent; ?>% ছাড়</span>
                    <?php endif; ?>
                </div>

                <?php if ($product['short_description_bn']): ?>
                    <p class="product-short-desc"><?php echo htmlspecialchars($product['short_description_bn']); ?></p>
                <?php endif; ?>

                <!-- Stock Status -->
                <div style="margin-bottom: 1.5rem;">
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <span style="color: var(--success);"><i class="fas fa-check-circle"></i> স্টকে আছে (<?php echo $product['stock_quantity']; ?> টি)</span>
                    <?php else: ?>
                        <span style="color: var(--danger);"><i class="fas fa-times-circle"></i> স্টকে নেই</span>
                    <?php endif; ?>
                </div>

                <!-- Quantity Selector -->
                <div class="quantity-selector">
                    <label>পরিমাণ:</label>
                    <div class="quantity-input">
                        <button type="button" onclick="changeQuantity(-1)">-</button>
                        <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>">
                        <button type="button" onclick="changeQuantity(1)">+</button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="product-detail-actions">
                    <button class="btn btn-primary btn-lg" onclick="addToCartDetail(<?php echo $product['id']; ?>)" <?php echo $product['stock_quantity'] <= 0 ? 'disabled' : ''; ?>>
                        <i class="fas fa-shopping-cart"></i> কার্টে যোগ করুন
                    </button>
                    <button class="btn btn-outline btn-lg add-to-wishlist" data-product-id="<?php echo $product['id']; ?>">
                        <i class="far fa-heart"></i>
                    </button>
                </div>

                <!-- Product Features -->
                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-200);">
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fas fa-truck" style="color: var(--primary); font-size: 1.25rem;"></i>
                            <div>
                                <strong>দ্রুত ডেলিভারি</strong>
                                <p style="font-size: 0.875rem; color: var(--gray-600);">ঢাকায় ১-২ দিন</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fas fa-undo" style="color: var(--primary); font-size: 1.25rem;"></i>
                            <div>
                                <strong>সহজ রিটার্ন</strong>
                                <p style="font-size: 0.875rem; color: var(--gray-600);">৭ দিনের মধ্যে</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fas fa-shield-alt" style="color: var(--primary); font-size: 1.25rem;"></i>
                            <div>
                                <strong>১০০% অরিজিনাল</strong>
                                <p style="font-size: 0.875rem; color: var(--gray-600);">গ্যারান্টিসহ</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fas fa-headset" style="color: var(--primary); font-size: 1.25rem;"></i>
                            <div>
                                <strong>সাপোর্ট</strong>
                                <p style="font-size: 0.875rem; color: var(--gray-600);">২৪/৭ সেবা</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Description -->
        <?php if ($product['description_bn']): ?>
        <div style="margin-top: 3rem; padding: 2rem; background: var(--white); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 1.25rem; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid var(--primary);">পণ্যের বিবরণ</h3>
            <div style="line-height: 1.8; color: var(--gray-700);">
                <?php echo nl2br(htmlspecialchars($product['description_bn'])); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Reviews Section -->
        <div style="margin-top: 3rem; padding: 2rem; background: var(--white); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 1.25rem; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid var(--primary);">
                রিভিউ (<?php echo $totalReviews; ?>)
            </h3>

            <?php if (empty($reviews)): ?>
                <p style="color: var(--gray-600);">এখনো কোনো রিভিউ নেই। প্রথম রিভিউ দিন!</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                <div style="padding: 1rem 0; border-bottom: 1px solid var(--gray-200);">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <strong><?php echo htmlspecialchars($review['customer_name'] ?? 'গ্রাহক'); ?></strong>
                        <span style="color: var(--gray-500); font-size: 0.875rem;"><?php echo date('d M Y', strtotime($review['created_at'])); ?></span>
                    </div>
                    <div style="color: var(--warning); margin-bottom: 0.5rem;">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="<?php echo $i <= $review['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <?php if ($review['comment']): ?>
                        <p style="color: var(--gray-700);"><?php echo htmlspecialchars($review['comment']); ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
<section class="section" style="background: var(--gray-100);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">সম্পর্কিত পণ্য</h2>
        </div>
        <div class="products-grid">
            <?php foreach ($relatedProducts as $product): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.product-thumb').forEach(el => el.classList.remove('active'));
    event.currentTarget.classList.add('active');
}

function changeQuantity(delta) {
    const input = document.getElementById('quantity');
    const newValue = parseInt(input.value) + delta;
    const max = parseInt(input.max);
    if (newValue >= 1 && newValue <= max) {
        input.value = newValue;
    }
}

function addToCartDetail(productId) {
    const quantity = document.getElementById('quantity').value;
    addToCart(productId, quantity);
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
