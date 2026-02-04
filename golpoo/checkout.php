<?php
/**
 * Golpoo - Checkout Page
 */

require_once __DIR__ . '/config/database.php';

$pageTitle = 'চেকআউট';

// Check if cart is empty
$cart = getCart();
if (empty($cart)) {
    setFlash('error', 'আপনার কার্ট খালি');
    redirect(SITE_URL . '/cart.php');
}

// Get cart items
$cartItems = [];
$subtotal = 0;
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

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $name = clean($_POST['name'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $address = clean($_POST['address'] ?? '');
    $city = clean($_POST['city'] ?? 'dhaka');
    $paymentMethod = clean($_POST['payment_method'] ?? 'cod');
    $notes = clean($_POST['notes'] ?? '');

    if (empty($name)) $errors[] = 'নাম দিন';
    if (empty($phone)) $errors[] = 'ফোন নম্বর দিন';
    if (empty($address)) $errors[] = 'ঠিকানা দিন';

    // Validate phone number (Bangladesh)
    if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $errors[] = 'সঠিক ফোন নম্বর দিন';
    }

    if (empty($errors)) {
        // Calculate totals
        $shippingCost = $city === 'dhaka' ? SHIPPING_DHAKA : SHIPPING_OUTSIDE;
        if ($subtotal >= FREE_SHIPPING_MIN) $shippingCost = 0;
        $grandTotal = $subtotal + $shippingCost;

        // Create order
        $orderNumber = generateOrderNumber();

        try {
            db()->beginTransaction();

            // Insert order
            $stmt = db()->prepare("INSERT INTO orders (order_number, user_id, customer_name, customer_email, customer_phone, shipping_address, shipping_city, subtotal, shipping_cost, total, payment_method, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $orderNumber,
                isLoggedIn() ? $_SESSION['user_id'] : null,
                $name,
                $email,
                $phone,
                $address,
                $city,
                $subtotal,
                $shippingCost,
                $grandTotal,
                $paymentMethod,
                $notes
            ]);
            $orderId = db()->lastInsertId();

            // Insert order items
            $stmt = db()->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($cartItems as $item) {
                $stmt->execute([
                    $orderId,
                    $item['product']['id'],
                    $item['product']['name_bn'],
                    $item['quantity'],
                    $item['price'],
                    $item['total']
                ]);

                // Update stock
                $updateStock = db()->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                $updateStock->execute([$item['quantity'], $item['product']['id']]);
            }

            db()->commit();

            // Clear cart
            clearCart();

            // Redirect to success page
            $_SESSION['order_success'] = [
                'order_number' => $orderNumber,
                'total' => $grandTotal,
                'payment_method' => $paymentMethod
            ];
            redirect(SITE_URL . '/order-success.php');

        } catch (Exception $e) {
            db()->rollBack();
            $errors[] = 'অর্ডার প্রসেস করতে সমস্যা হয়েছে। আবার চেষ্টা করুন।';
        }
    }
}

// Calculate shipping
$shippingCost = $subtotal >= FREE_SHIPPING_MIN ? 0 : SHIPPING_DHAKA;
$grandTotal = $subtotal + $shippingCost;

// Get user info if logged in
$user = getCurrentUser();

include __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="<?php echo SITE_URL; ?>">হোম</a></li>
            <li><a href="<?php echo SITE_URL; ?>/cart.php">কার্ট</a></li>
            <li>চেকআউট</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container">
        <h1 style="font-size: 1.75rem; margin-bottom: 1.5rem;">চেকআউট</h1>

        <?php if (!empty($errors)): ?>
        <div class="flash-message flash-error" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: var(--radius-md);">
            <ul style="margin: 0; padding-left: 1.5rem;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem;">
                <!-- Billing Details -->
                <div>
                    <div class="admin-card">
                        <h3>বিলিং তথ্য</h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label>আপনার নাম *</label>
                                <input type="text" name="name" class="form-control" required
                                       value="<?php echo $user['name'] ?? ($_POST['name'] ?? ''); ?>"
                                       placeholder="পুরো নাম লিখুন">
                            </div>
                            <div class="form-group">
                                <label>ফোন নম্বর *</label>
                                <input type="tel" name="phone" class="form-control" required
                                       value="<?php echo $user['phone'] ?? ($_POST['phone'] ?? ''); ?>"
                                       placeholder="01XXXXXXXXX">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>ইমেইল (ঐচ্ছিক)</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?php echo $user['email'] ?? ($_POST['email'] ?? ''); ?>"
                                   placeholder="your@email.com">
                        </div>

                        <div class="form-group">
                            <label>সম্পূর্ণ ঠিকানা *</label>
                            <textarea name="address" class="form-control" required rows="3"
                                      placeholder="বাড়ি নম্বর, রাস্তা, এলাকা, থানা"><?php echo $user['address'] ?? ($_POST['address'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>শহর/এলাকা *</label>
                            <select name="city" class="form-control" id="citySelect" onchange="updateShipping()">
                                <option value="dhaka" <?php echo (isset($_POST['city']) && $_POST['city'] == 'dhaka') ? 'selected' : ''; ?>>ঢাকা সিটি</option>
                                <option value="outside" <?php echo (isset($_POST['city']) && $_POST['city'] == 'outside') ? 'selected' : ''; ?>>ঢাকার বাইরে</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>অর্ডার নোট (ঐচ্ছিক)</label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="বিশেষ কোনো নির্দেশনা থাকলে লিখুন"><?php echo $_POST['notes'] ?? ''; ?></textarea>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="admin-card">
                        <h3>পেমেন্ট পদ্ধতি</h3>

                        <div style="display: grid; gap: 1rem;">
                            <label style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border: 2px solid var(--gray-200); border-radius: var(--radius-md); cursor: pointer; transition: all var(--transition-fast);">
                                <input type="radio" name="payment_method" value="cod" checked style="width: 20px; height: 20px;">
                                <div>
                                    <strong>ক্যাশ অন ডেলিভারি</strong>
                                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;">পণ্য হাতে পেয়ে টাকা দিন</p>
                                </div>
                            </label>

                            <label style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border: 2px solid var(--gray-200); border-radius: var(--radius-md); cursor: pointer; transition: all var(--transition-fast);">
                                <input type="radio" name="payment_method" value="bkash" style="width: 20px; height: 20px;">
                                <div>
                                    <strong>বিকাশ</strong>
                                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;">বিকাশে পেমেন্ট করুন: <?php echo getSetting('bkash_number', '01700000000'); ?></p>
                                </div>
                            </label>

                            <label style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border: 2px solid var(--gray-200); border-radius: var(--radius-md); cursor: pointer; transition: all var(--transition-fast);">
                                <input type="radio" name="payment_method" value="nagad" style="width: 20px; height: 20px;">
                                <div>
                                    <strong>নগদ</strong>
                                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;">নগদে পেমেন্ট করুন: <?php echo getSetting('nagad_number', '01800000000'); ?></p>
                                </div>
                            </label>

                            <label style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border: 2px solid var(--gray-200); border-radius: var(--radius-md); cursor: pointer; transition: all var(--transition-fast);">
                                <input type="radio" name="payment_method" value="rocket" style="width: 20px; height: 20px;">
                                <div>
                                    <strong>রকেট</strong>
                                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;">রকেটে পেমেন্ট করুন: <?php echo getSetting('rocket_number', '01900000000'); ?></p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div>
                    <div class="cart-summary" style="position: sticky; top: 100px;">
                        <h3>আপনার অর্ডার</h3>

                        <!-- Order Items -->
                        <div style="max-height: 300px; overflow-y: auto; margin-bottom: 1rem;">
                            <?php foreach ($cartItems as $item): ?>
                            <div style="display: flex; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid var(--gray-200);">
                                <div style="width: 60px; height: 60px; border-radius: var(--radius-sm); overflow: hidden; flex-shrink: 0;">
                                    <?php if (!empty($item['product']['image'])): ?>
                                        <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $item['product']['image']; ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <img src="<?php echo SITE_URL; ?>/images/product-placeholder.jpg" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php endif; ?>
                                </div>
                                <div style="flex: 1;">
                                    <h4 style="font-size: 0.875rem; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($item['product']['name_bn']); ?></h4>
                                    <p style="font-size: 0.75rem; color: var(--gray-600);">পরিমাণ: <?php echo $item['quantity']; ?></p>
                                </div>
                                <div style="font-weight: 600; color: var(--primary);">
                                    <?php echo formatPrice($item['total']); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="cart-summary-row">
                            <span>সাবটোটাল</span>
                            <span><?php echo formatPrice($subtotal); ?></span>
                        </div>

                        <div class="cart-summary-row">
                            <span>ডেলিভারি চার্জ</span>
                            <span id="shippingCost">
                                <?php if ($shippingCost > 0): ?>
                                    <?php echo formatPrice($shippingCost); ?>
                                <?php else: ?>
                                    <span style="color: var(--success);">ফ্রি</span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="cart-summary-row cart-summary-total">
                            <span>সর্বমোট</span>
                            <span id="grandTotal"><?php echo formatPrice($grandTotal); ?></span>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top: 1.5rem;">
                            <i class="fas fa-check-circle"></i> অর্ডার কনফার্ম করুন
                        </button>

                        <p style="font-size: 0.75rem; color: var(--gray-600); margin-top: 1rem; text-align: center;">
                            অর্ডার করার মাধ্যমে আপনি আমাদের
                            <a href="<?php echo SITE_URL; ?>/terms.php" style="color: var(--primary);">শর্তাবলী</a> মেনে নিচ্ছেন
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
const subtotal = <?php echo $subtotal; ?>;
const freeShippingMin = <?php echo FREE_SHIPPING_MIN; ?>;
const shippingDhaka = <?php echo SHIPPING_DHAKA; ?>;
const shippingOutside = <?php echo SHIPPING_OUTSIDE; ?>;

function updateShipping() {
    const city = document.getElementById('citySelect').value;
    let shipping = city === 'dhaka' ? shippingDhaka : shippingOutside;

    if (subtotal >= freeShippingMin) {
        shipping = 0;
    }

    const grandTotal = subtotal + shipping;

    document.getElementById('shippingCost').innerHTML = shipping > 0
        ? '৳' + shipping.toLocaleString('bn-BD')
        : '<span style="color: var(--success);">ফ্রি</span>';

    document.getElementById('grandTotal').textContent = '৳' + grandTotal.toLocaleString('bn-BD');
}

// Highlight selected payment method
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('input[name="payment_method"]').forEach(r => {
            r.closest('label').style.borderColor = 'var(--gray-200)';
        });
        this.closest('label').style.borderColor = 'var(--primary)';
    });
});
</script>

<style>
@media (max-width: 768px) {
    .container > form > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
