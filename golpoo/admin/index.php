<?php
/**
 * Golpoo Admin - Dashboard
 */

require_once __DIR__ . '/../config/database.php';

// Check admin access
if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

// Get dashboard statistics
$stats = [];

// Total Orders
$stmt = db()->query("SELECT COUNT(*) FROM orders");
$stats['total_orders'] = $stmt->fetchColumn();

// Total Revenue
$stmt = db()->query("SELECT SUM(total) FROM orders WHERE payment_status = 'paid' OR payment_method = 'cod'");
$stats['total_revenue'] = $stmt->fetchColumn() ?? 0;

// Total Products
$stmt = db()->query("SELECT COUNT(*) FROM products WHERE is_active = 1");
$stats['total_products'] = $stmt->fetchColumn();

// Total Customers
$stmt = db()->query("SELECT COUNT(*) FROM users WHERE is_admin = 0");
$stats['total_customers'] = $stmt->fetchColumn();

// Pending Orders
$stmt = db()->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'");
$stats['pending_orders'] = $stmt->fetchColumn();

// Recent Orders
$stmt = db()->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
$recentOrders = $stmt->fetchAll();

// Low Stock Products
$stmt = db()->query("SELECT * FROM products WHERE stock_quantity <= 5 AND is_active = 1 ORDER BY stock_quantity ASC LIMIT 10");
$lowStockProducts = $stmt->fetchAll();

$pageTitle = 'ড্যাশবোর্ড';
include __DIR__ . '/includes/header.php';
?>

<!-- Stats Cards -->
<div class="admin-stats">
    <div class="admin-stat-card">
        <h4>মোট অর্ডার</h4>
        <div class="value"><?php echo $stats['total_orders']; ?></div>
    </div>
    <div class="admin-stat-card">
        <h4>মোট বিক্রয়</h4>
        <div class="value"><?php echo formatPrice($stats['total_revenue']); ?></div>
    </div>
    <div class="admin-stat-card">
        <h4>মোট পণ্য</h4>
        <div class="value"><?php echo $stats['total_products']; ?></div>
    </div>
    <div class="admin-stat-card">
        <h4>পেন্ডিং অর্ডার</h4>
        <div class="value" style="color: var(--warning);"><?php echo $stats['pending_orders']; ?></div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Recent Orders -->
    <div class="admin-card">
        <h3>সাম্প্রতিক অর্ডার</h3>
        <?php if (empty($recentOrders)): ?>
            <p>কোনো অর্ডার নেই</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>অর্ডার নং</th>
                        <th>গ্রাহক</th>
                        <th>মোট</th>
                        <th>স্ট্যাটাস</th>
                        <th>তারিখ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td>
                            <a href="<?php echo SITE_URL; ?>/admin/order.php?id=<?php echo $order['id']; ?>">
                                <?php echo $order['order_number']; ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td><?php echo formatPrice($order['total']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                <?php
                                $statuses = [
                                    'pending' => 'পেন্ডিং',
                                    'confirmed' => 'কনফার্মড',
                                    'processing' => 'প্রসেসিং',
                                    'shipped' => 'শিপড',
                                    'delivered' => 'ডেলিভার্ড',
                                    'cancelled' => 'বাতিল'
                                ];
                                echo $statuses[$order['order_status']] ?? $order['order_status'];
                                ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <div style="margin-top: 1rem;">
            <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-outline btn-sm">সব অর্ডার দেখুন</a>
        </div>
    </div>

    <!-- Low Stock Products -->
    <div class="admin-card">
        <h3>কম স্টক</h3>
        <?php if (empty($lowStockProducts)): ?>
            <p>সব পণ্যের স্টক যথেষ্ট আছে</p>
        <?php else: ?>
            <ul style="list-style: none;">
                <?php foreach ($lowStockProducts as $product): ?>
                <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-200); display: flex; justify-content: space-between; align-items: center;">
                    <span><?php echo htmlspecialchars($product['name_bn']); ?></span>
                    <span style="background: <?php echo $product['stock_quantity'] == 0 ? 'var(--danger)' : 'var(--warning)'; ?>; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem;">
                        <?php echo $product['stock_quantity']; ?> টি
                    </span>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
