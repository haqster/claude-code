<?php
/**
 * Golpoo Admin - Single Order View
 */

require_once __DIR__ . '/../config/database.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$orderId) {
    setFlash('error', 'অবৈধ অর্ডার');
    redirect(SITE_URL . '/admin/orders.php');
}

// Get order details
$stmt = db()->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('error', 'অর্ডারটি পাওয়া যায়নি');
    redirect(SITE_URL . '/admin/orders.php');
}

// Get order items
$stmt = db()->prepare("SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = clean($_POST['status'] ?? '');
    $paymentStatus = clean($_POST['payment_status'] ?? '');

    $validStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    $validPaymentStatuses = ['pending', 'paid', 'failed'];

    if (in_array($status, $validStatuses) || in_array($paymentStatus, $validPaymentStatuses)) {
        $stmt = db()->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE id = ?");
        $stmt->execute([$status, $paymentStatus, $orderId]);
        setFlash('success', 'অর্ডার আপডেট হয়েছে');
        redirect(SITE_URL . '/admin/order.php?id=' . $orderId);
    }
}

$statuses = [
    'pending' => 'পেন্ডিং',
    'confirmed' => 'কনফার্মড',
    'processing' => 'প্রসেসিং',
    'shipped' => 'শিপড',
    'delivered' => 'ডেলিভার্ড',
    'cancelled' => 'বাতিল'
];

$paymentStatuses = [
    'pending' => 'পেন্ডিং',
    'paid' => 'পেইড',
    'failed' => 'ব্যর্থ'
];

$paymentMethods = [
    'cod' => 'ক্যাশ অন ডেলিভারি',
    'bkash' => 'বিকাশ',
    'nagad' => 'নগদ',
    'rocket' => 'রকেট'
];

$pageTitle = 'অর্ডার #' . $order['order_number'];
include __DIR__ . '/includes/header.php';
?>

<div style="margin-bottom: 1rem;">
    <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-left"></i> অর্ডার লিস্টে ফিরুন
    </a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Order Details -->
    <div>
        <!-- Order Items -->
        <div class="admin-card">
            <h3>অর্ডারের পণ্য</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>পণ্য</th>
                        <th>মূল্য</th>
                        <th>পরিমাণ</th>
                        <th>মোট</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): ?>
                    <tr>
                        <td style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); overflow: hidden; background: var(--gray-100);">
                                <?php if (!empty($item['image'])): ?>
                                    <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $item['image']; ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php endif; ?>
                            </div>
                            <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                        </td>
                        <td><?php echo formatPrice($item['price']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td style="font-weight: 600;"><?php echo formatPrice($item['total']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right;"><strong>সাবটোটাল:</strong></td>
                        <td><?php echo formatPrice($order['subtotal']); ?></td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: right;"><strong>ডেলিভারি চার্জ:</strong></td>
                        <td><?php echo formatPrice($order['shipping_cost']); ?></td>
                    </tr>
                    <?php if ($order['discount'] > 0): ?>
                    <tr>
                        <td colspan="3" style="text-align: right;"><strong>ডিসকাউন্ট:</strong></td>
                        <td>-<?php echo formatPrice($order['discount']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr style="font-size: 1.25rem;">
                        <td colspan="3" style="text-align: right;"><strong>সর্বমোট:</strong></td>
                        <td style="color: var(--primary);"><strong><?php echo formatPrice($order['total']); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Customer Info -->
        <div class="admin-card">
            <h3>গ্রাহকের তথ্য</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <h4 style="font-size: 0.875rem; color: var(--gray-500); margin-bottom: 0.5rem;">যোগাযোগ</h4>
                    <p><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></p>
                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
                    <?php if ($order['customer_email']): ?>
                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <h4 style="font-size: 0.875rem; color: var(--gray-500); margin-bottom: 0.5rem;">শিপিং ঠিকানা</h4>
                    <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                    <p><strong><?php echo $order['shipping_city'] === 'dhaka' ? 'ঢাকা সিটি' : 'ঢাকার বাইরে'; ?></strong></p>
                </div>
            </div>

            <?php if ($order['notes']): ?>
            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--gray-200);">
                <h4 style="font-size: 0.875rem; color: var(--gray-500); margin-bottom: 0.5rem;">অর্ডার নোট</h4>
                <p><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Order Status -->
    <div>
        <div class="admin-card">
            <h3>অর্ডার স্ট্যাটাস</h3>

            <form method="POST">
                <div class="form-group">
                    <label>অর্ডার স্ট্যাটাস</label>
                    <select name="status" class="form-control">
                        <?php foreach ($statuses as $key => $label): ?>
                            <option value="<?php echo $key; ?>" <?php echo $order['order_status'] == $key ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>পেমেন্ট স্ট্যাটাস</label>
                    <select name="payment_status" class="form-control">
                        <?php foreach ($paymentStatuses as $key => $label): ?>
                            <option value="<?php echo $key; ?>" <?php echo $order['payment_status'] == $key ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-save"></i> আপডেট করুন
                </button>
            </form>
        </div>

        <div class="admin-card">
            <h3>পেমেন্ট তথ্য</h3>
            <p><strong>পদ্ধতি:</strong> <?php echo $paymentMethods[$order['payment_method']] ?? $order['payment_method']; ?></p>
            <p><strong>স্ট্যাটাস:</strong>
                <span class="status-badge status-<?php echo $order['payment_status']; ?>">
                    <?php echo $paymentStatuses[$order['payment_status']] ?? $order['payment_status']; ?>
                </span>
            </p>
            <?php if ($order['transaction_id']): ?>
            <p><strong>ট্রানজেকশন ID:</strong> <?php echo htmlspecialchars($order['transaction_id']); ?></p>
            <?php endif; ?>
        </div>

        <div class="admin-card">
            <h3>অর্ডার তথ্য</h3>
            <p><strong>অর্ডার নং:</strong> <?php echo $order['order_number']; ?></p>
            <p><strong>তারিখ:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
            <p><strong>আপডেট:</strong> <?php echo date('d M Y, h:i A', strtotime($order['updated_at'])); ?></p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
