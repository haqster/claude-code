<?php
/**
 * Golpoo - Shopping Cart Page
 */

require_once __DIR__ . '/config/database.php';

$pageTitle = 'শপিং কার্ট';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update' && isset($_POST['product_id'], $_POST['quantity'])) {
        updateCartQuantity((int)$_POST['product_id'], (int)$_POST['quantity']);
        setFlash('success', 'কার্ট আপডেট হয়েছে');
    }

    if ($action === 'remove' && isset($_POST['product_id'])) {
        removeFromCart((int)$_POST['product_id']);
        setFlash('success', 'পণ্যটি কার্ট থেকে সরানো হয়েছে');
    }

    if ($action === 'clear') {
        clearCart();
        setFlash('success', 'কার্ট খালি করা হয়েছে');
    }

    redirect(SITE_URL . '/cart.php');
}

// Get cart items with product details
$cart = getCart();
$cartItems = [];
$subtotal = 0;

if (!empty($cart)) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    foreach ($products as $product) {
        $qty = $cart[$product['id']];
        $price = $product['sale_price'] ?? $product['price'];
        $total = $price * $qty;
        $subtotal += $total;

        $cartItems[] = [
            'product' => $product,
            'quantity' => $qty,
            'price' => $price,
            'total' => $total
        ];
    }
}

// Calculate shipping
$shippingCost = $subtotal >= FREE_SHIPPING_MIN ? 0 : SHIPPING_DHAKA;
$grandTotal = $subtotal + $shippingCost;

include __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="<?php echo SITE_URL; ?>">হোম</a></li>
            <li>শপিং কার্ট</li>
        </ul>
    </div>
</div>

<section class="cart-page">
    <div class="container">
        <h1 style="font-size: 1.75rem; margin-bottom: 1.5rem;">শপিং কার্ট</h1>

        <?php if (empty($cartItems)): ?>
            <!-- Empty Cart -->
            <div class="empty-state">
                <i class="fas fa-shopping-cart"></i>
                <h3>আপনার কার্ট খালি</h3>
                <p>আপনার কার্টে কোনো পণ্য নেই। এখনই শপিং শুরু করুন!</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> শপিং করুন
                </a>
            </div>
        <?php else: ?>
            <div class="cart-grid">
                <!-- Cart Items -->
                <div class="cart-items">
                    <!-- Cart Header -->
                    <div style="display: grid; grid-template-columns: 100px 1fr 150px 100px 100px 50px; gap: 1rem; padding: 1rem 1.5rem; background: var(--gray-100); font-weight: 600; border-radius: var(--radius-lg) var(--radius-lg) 0 0;">
                        <span></span>
                        <span>পণ্য</span>
                        <span>মূল্য</span>
                        <span>পরিমাণ</span>
                        <span>মোট</span>
                        <span></span>
                    </div>

                    <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $item['product']['slug']; ?>">
                                <?php if (!empty($item['product']['image'])): ?>
                                    <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $item['product']['image']; ?>" alt="">
                                <?php else: ?>
                                    <img src="<?php echo SITE_URL; ?>/images/product-placeholder.jpg" alt="">
                                <?php endif; ?>
                            </a>
                        </div>

                        <div class="cart-item-details">
                            <h4 class="cart-item-title">
                                <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $item['product']['slug']; ?>">
                                    <?php echo htmlspecialchars($item['product']['name_bn']); ?>
                                </a>
                            </h4>
                            <?php if ($item['product']['sku']): ?>
                                <p style="font-size: 0.875rem; color: var(--gray-500);">SKU: <?php echo $item['product']['sku']; ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="cart-item-price">
                            <?php echo formatPrice($item['price']); ?>
                        </div>

                        <div class="cart-item-quantity">
                            <form method="POST" style="display: flex; align-items: center;">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                <div class="quantity-input" style="display: flex; border: 1px solid var(--gray-300); border-radius: var(--radius-sm);">
                                    <button type="submit" name="quantity" value="<?php echo $item['quantity'] - 1; ?>" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">-</button>
                                    <span style="width: 40px; height: 30px; display: flex; align-items: center; justify-content: center; border-left: 1px solid var(--gray-300); border-right: 1px solid var(--gray-300);"><?php echo $item['quantity']; ?></span>
                                    <button type="submit" name="quantity" value="<?php echo $item['quantity'] + 1; ?>" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">+</button>
                                </div>
                            </form>
                        </div>

                        <div class="cart-item-total" style="font-weight: 600; color: var(--primary);">
                            <?php echo formatPrice($item['total']); ?>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                            <button type="submit" class="cart-item-remove" title="সরিয়ে ফেলুন">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                    <?php endforeach; ?>

                    <!-- Cart Actions -->
                    <div style="padding: 1rem 1.5rem; display: flex; justify-content: space-between; border-top: 1px solid var(--gray-200);">
                        <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> শপিং চালিয়ে যান
                        </a>
                        <form method="POST">
                            <input type="hidden" name="action" value="clear">
                            <button type="submit" class="btn btn-outline" onclick="return confirm('কার্ট খালি করতে চান?')">
                                <i class="fas fa-trash"></i> কার্ট খালি করুন
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3>অর্ডার সামারি</h3>

                    <div class="cart-summary-row">
                        <span>সাবটোটাল (<?php echo array_sum($cart); ?> পণ্য)</span>
                        <span><?php echo formatPrice($subtotal); ?></span>
                    </div>

                    <div class="cart-summary-row">
                        <span>ডেলিভারি চার্জ</span>
                        <?php if ($shippingCost > 0): ?>
                            <span><?php echo formatPrice($shippingCost); ?></span>
                        <?php else: ?>
                            <span style="color: var(--success);">ফ্রি</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($subtotal < FREE_SHIPPING_MIN): ?>
                    <div style="background: #fff3cd; padding: 0.75rem; border-radius: var(--radius-sm); margin: 1rem 0; font-size: 0.875rem;">
                        <i class="fas fa-info-circle"></i>
                        আরো <?php echo formatPrice(FREE_SHIPPING_MIN - $subtotal); ?> শপিং করলে ফ্রি ডেলিভারি পাবেন!
                    </div>
                    <?php endif; ?>

                    <div class="cart-summary-row cart-summary-total">
                        <span>সর্বমোট</span>
                        <span><?php echo formatPrice($grandTotal); ?></span>
                    </div>

                    <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary btn-lg btn-block" style="margin-top: 1.5rem;">
                        <i class="fas fa-lock"></i> চেকআউট করুন
                    </a>

                    <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--gray-200);">
                        <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.5rem;">আমরা গ্রহণ করি:</p>
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <span style="background: var(--gray-100); padding: 0.25rem 0.5rem; border-radius: var(--radius-sm); font-size: 0.75rem;">বিকাশ</span>
                            <span style="background: var(--gray-100); padding: 0.25rem 0.5rem; border-radius: var(--radius-sm); font-size: 0.75rem;">নগদ</span>
                            <span style="background: var(--gray-100); padding: 0.25rem 0.5rem; border-radius: var(--radius-sm); font-size: 0.75rem;">রকেট</span>
                            <span style="background: var(--gray-100); padding: 0.25rem 0.5rem; border-radius: var(--radius-sm); font-size: 0.75rem;">ক্যাশ অন ডেলিভারি</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
@media (max-width: 768px) {
    .cart-items > div:first-child {
        display: none;
    }

    .cart-item {
        grid-template-columns: 80px 1fr !important;
        gap: 1rem !important;
    }

    .cart-item-price,
    .cart-item-quantity,
    .cart-item-total {
        grid-column: 2;
    }

    .cart-item form:last-child {
        position: absolute;
        top: 1rem;
        right: 1rem;
    }

    .cart-item {
        position: relative;
    }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
