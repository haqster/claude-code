<?php
/**
 * Golpoo Admin - Products List
 */

require_once __DIR__ . '/../config/database.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = db()->prepare("UPDATE products SET is_active = 0 WHERE id = ?");
    $stmt->execute([$deleteId]);
    setFlash('success', 'পণ্যটি মুছে ফেলা হয়েছে');
    redirect(SITE_URL . '/admin/products.php');
}

// Filters
$where = ['1=1'];
$params = [];

if (!empty($_GET['category'])) {
    $where[] = 'p.category_id = ?';
    $params[] = (int)$_GET['category'];
}

if (!empty($_GET['search'])) {
    $search = '%' . clean($_GET['search']) . '%';
    $where[] = '(p.name_bn LIKE ? OR p.name LIKE ? OR p.sku LIKE ?)';
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Get total count
$countSql = "SELECT COUNT(*) FROM products p WHERE " . implode(' AND ', $where);
$stmt = db()->prepare($countSql);
$stmt->execute($params);
$totalProducts = $stmt->fetchColumn();
$totalPages = ceil($totalProducts / $perPage);

// Get products
$sql = "SELECT p.*, c.name_bn as category_name, b.name as brand_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN brands b ON p.brand_id = b.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY p.created_at DESC
        LIMIT $perPage OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$stmt = db()->query("SELECT * FROM categories ORDER BY name_bn");
$categories = $stmt->fetchAll();

$pageTitle = 'পণ্য';
include __DIR__ . '/includes/header.php';
?>

<!-- Toolbar -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
        <input type="text" name="search" class="form-control" placeholder="পণ্য খুঁজুন..."
               value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        <select name="category" class="form-control">
            <option value="">সকল ক্যাটাগরি</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo $cat['name_bn']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> খুঁজুন
        </button>
    </form>

    <a href="<?php echo SITE_URL; ?>/admin/product-edit.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> নতুন পণ্য
    </a>
</div>

<!-- Products Table -->
<div class="admin-card">
    <h3>সকল পণ্য (<?php echo $totalProducts; ?>)</h3>

    <?php if (empty($products)): ?>
        <p>কোনো পণ্য পাওয়া যায়নি</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ছবি</th>
                    <th>নাম</th>
                    <th>ক্যাটাগরি</th>
                    <th>মূল্য</th>
                    <th>স্টক</th>
                    <th>স্ট্যাটাস</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td>
                        <div style="width: 60px; height: 60px; border-radius: var(--radius-sm); overflow: hidden; background: var(--gray-100);">
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['image']; ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <strong><?php echo htmlspecialchars($product['name_bn']); ?></strong>
                        <?php if ($product['sku']): ?>
                            <br><small style="color: var(--gray-500);">SKU: <?php echo $product['sku']; ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $product['category_name'] ?? '-'; ?></td>
                    <td>
                        <?php if ($product['sale_price']): ?>
                            <span style="text-decoration: line-through; color: var(--gray-500);"><?php echo formatPrice($product['price']); ?></span><br>
                            <strong style="color: var(--primary);"><?php echo formatPrice($product['sale_price']); ?></strong>
                        <?php else: ?>
                            <?php echo formatPrice($product['price']); ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span style="background: <?php echo $product['stock_quantity'] <= 5 ? ($product['stock_quantity'] == 0 ? 'var(--danger)' : 'var(--warning)') : 'var(--success)'; ?>; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem;">
                            <?php echo $product['stock_quantity']; ?> টি
                        </span>
                    </td>
                    <td>
                        <?php if ($product['is_active']): ?>
                            <span style="color: var(--success);"><i class="fas fa-check-circle"></i> সক্রিয়</span>
                        <?php else: ?>
                            <span style="color: var(--danger);"><i class="fas fa-times-circle"></i> নিষ্ক্রিয়</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="<?php echo SITE_URL; ?>/admin/product-edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline" title="সম্পাদনা">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?php echo SITE_URL; ?>/admin/products.php?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline" style="color: var(--danger);" onclick="return confirm('পণ্যটি মুছতে চান?')" title="মুছুন">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination" style="margin-top: 1.5rem;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="<?php echo SITE_URL; ?>/admin/products.php?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"
                   class="<?php echo $page == $i ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
