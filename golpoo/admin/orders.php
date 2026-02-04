<?php
/**
 * Golpoo Admin - Orders List
 */

require_once __DIR__ . '/../config/database.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = clean($_POST['status']);

    $validStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (in_array($status, $validStatuses)) {
        $stmt = db()->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        $stmt->execute([$status, $orderId]);
        setFlash('success', 'অর্ডার স্ট্যাটাস আপডেট হয়েছে');
    }
    redirect(SITE_URL . '/admin/orders.php');
}

// Filters
$where = ['1=1'];
$params = [];

if (!empty($_GET['status'])) {
    $where[] = 'order_status = ?';
    $params[] = clean($_GET['status']);
}

if (!empty($_GET['search'])) {
    $search = '%' . clean($_GET['search']) . '%';
    $where[] = '(order_number LIKE ? OR customer_name LIKE ? OR customer_phone LIKE ?)';
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Get total count
$countSql = "SELECT COUNT(*) FROM orders WHERE " . implode(' AND ', $where);
$stmt = db()->prepare($countSql);
$stmt->execute($params);
$totalOrders = $stmt->fetchColumn();
$totalPages = ceil($totalOrders / $perPage);

// Get orders
$sql = "SELECT * FROM orders WHERE " . implode(' AND ', $where) . " ORDER BY created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$statuses = [
    'pending' => 'পেন্ডিং',
    'confirmed' => 'কনফার্মড',
    'processing' => 'প্রসেসিং',
    'shipped' => 'শিপড',
    'delivered' => 'ডেলিভার্ড',
    'cancelled' => 'বাতিল'
];

$paymentMethods = [
    'cod' => 'ক্যাশ অন ডেলিভারি',
    'bkash' => 'বিকাশ',
    'nagad' => 'নগদ',
    'rocket' => 'রকেট'
];

$pageTitle = 'অর্ডার';
include __DIR__ . '/includes/header.php';
?>

<!-- Filters -->
<div class="admin-card" style="margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
        <div>
            <input type="text" name="search" class="form-control" placeholder="অর্ডার/নাম/ফোন খুঁজুন"
                   value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        </div>
        <div>
            <select name="status" class="form-control">
                <option value="">সকল স্ট্যাটাস</option>
                <?php foreach ($statuses as $key => $label): ?>
                    <option value="<?php echo $key; ?>" <?php echo (isset($_GET['status']) && $_GET['status'] == $key) ? 'selected' : ''; ?>>
                        <?php echo $label; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> খুঁজুন
        </button>
        <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-outline">রিসেট</a>
    </form>
</div>

<!-- Orders Table -->
<div class="admin-card">
    <h3>সকল অর্ডার (<?php echo $totalOrders; ?>)</h3>

    <?php if (empty($orders)): ?>
        <p>কোনো অর্ডার পাওয়া যায়নি</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>অর্ডার নং</th>
                    <th>গ্রাহক</th>
                    <th>ফোন</th>
                    <th>মোট</th>
                    <th>পেমেন্ট</th>
                    <th>স্ট্যাটাস</th>
                    <th>তারিখ</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>
                        <a href="<?php echo SITE_URL; ?>/admin/order.php?id=<?php echo $order['id']; ?>" style="font-weight: 600;">
                            <?php echo $order['order_number']; ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                    <td style="font-weight: 600;"><?php echo formatPrice($order['total']); ?></td>
                    <td><?php echo $paymentMethods[$order['payment_method']] ?? $order['payment_method']; ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <select name="status" class="form-control" style="width: auto; padding: 0.25rem 0.5rem; font-size: 0.875rem;" onchange="this.form.submit()">
                                <?php foreach ($statuses as $key => $label): ?>
                                    <option value="<?php echo $key; ?>" <?php echo $order['order_status'] == $key ? 'selected' : ''; ?>>
                                        <?php echo $label; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                    <td>
                        <a href="<?php echo SITE_URL; ?>/admin/order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination" style="margin-top: 1.5rem;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="<?php echo SITE_URL; ?>/admin/orders.php?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"
                   class="<?php echo $page == $i ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
