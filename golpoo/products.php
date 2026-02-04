<?php
/**
 * Golpoo - Products Listing Page
 */

require_once __DIR__ . '/config/database.php';

$pageTitle = 'সকল পণ্য';

// Build query based on filters
$where = ['p.is_active = 1'];
$params = [];

// Category filter
if (!empty($_GET['category'])) {
    $where[] = 'c.slug = ?';
    $params[] = clean($_GET['category']);
}

// Brand filter
if (!empty($_GET['brand'])) {
    $where[] = 'b.slug = ?';
    $params[] = clean($_GET['brand']);
}

// Sale filter
if (!empty($_GET['sale'])) {
    $where[] = 'p.sale_price IS NOT NULL AND p.sale_price < p.price';
    $pageTitle = 'অফার সমূহ';
}

// Bestseller filter
if (!empty($_GET['bestseller'])) {
    $where[] = 'p.is_bestseller = 1';
    $pageTitle = 'বেস্ট সেলার';
}

// New arrivals filter
if (!empty($_GET['new'])) {
    $where[] = 'p.is_new = 1';
    $pageTitle = 'নতুন এসেছে';
}

// Search filter
if (!empty($_GET['q'])) {
    $searchTerm = '%' . clean($_GET['q']) . '%';
    $where[] = '(p.name_bn LIKE ? OR p.name LIKE ? OR p.description_bn LIKE ?)';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $pageTitle = 'সার্চ রেজাল্ট: ' . clean($_GET['q']);
}

// Price range filter
if (!empty($_GET['min_price'])) {
    $where[] = 'COALESCE(p.sale_price, p.price) >= ?';
    $params[] = (int)$_GET['min_price'];
}
if (!empty($_GET['max_price'])) {
    $where[] = 'COALESCE(p.sale_price, p.price) <= ?';
    $params[] = (int)$_GET['max_price'];
}

// Sorting
$orderBy = 'p.created_at DESC';
if (!empty($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'price_low':
            $orderBy = 'COALESCE(p.sale_price, p.price) ASC';
            break;
        case 'price_high':
            $orderBy = 'COALESCE(p.sale_price, p.price) DESC';
            break;
        case 'name':
            $orderBy = 'p.name_bn ASC';
            break;
        case 'popular':
            $orderBy = 'p.views DESC';
            break;
    }
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

// Get total count
$countSql = "SELECT COUNT(*) FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE " . implode(' AND ', $where);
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
        ORDER BY $orderBy
        LIMIT $perPage OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for sidebar
$stmt = db()->query("SELECT c.*, COUNT(p.id) as product_count
                     FROM categories c
                     LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1
                     WHERE c.is_active = 1 AND c.parent_id IS NULL
                     GROUP BY c.id
                     ORDER BY c.sort_order");
$sidebarCategories = $stmt->fetchAll();

// Get brands for sidebar
$stmt = db()->query("SELECT b.*, COUNT(p.id) as product_count
                     FROM brands b
                     LEFT JOIN products p ON b.id = p.brand_id AND p.is_active = 1
                     WHERE b.is_active = 1
                     GROUP BY b.id
                     ORDER BY b.name");
$sidebarBrands = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="<?php echo SITE_URL; ?>">হোম</a></li>
            <li><?php echo $pageTitle; ?></li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem;">

            <!-- Sidebar Filters -->
            <aside class="products-sidebar">
                <!-- Categories -->
                <div class="filter-section">
                    <h4>ক্যাটাগরি</h4>
                    <ul class="filter-list">
                        <?php foreach ($sidebarCategories as $cat): ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $cat['slug']; ?>"
                               class="<?php echo (isset($_GET['category']) && $_GET['category'] == $cat['slug']) ? 'active' : ''; ?>">
                                <?php echo $cat['name_bn']; ?>
                                <span>(<?php echo $cat['product_count']; ?>)</span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Brands -->
                <div class="filter-section">
                    <h4>ব্র্যান্ড</h4>
                    <ul class="filter-list">
                        <?php foreach ($sidebarBrands as $brand): ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/products.php?brand=<?php echo $brand['slug']; ?>"
                               class="<?php echo (isset($_GET['brand']) && $_GET['brand'] == $brand['slug']) ? 'active' : ''; ?>">
                                <?php echo $brand['name']; ?>
                                <span>(<?php echo $brand['product_count']; ?>)</span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Price Range -->
                <div class="filter-section">
                    <h4>মূল্য</h4>
                    <form method="GET" action="">
                        <?php foreach ($_GET as $key => $value): ?>
                            <?php if (!in_array($key, ['min_price', 'max_price', 'page'])): ?>
                                <input type="hidden" name="<?php echo $key; ?>" value="<?php echo htmlspecialchars($value); ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <div style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <input type="number" name="min_price" placeholder="সর্বনিম্ন" class="form-control"
                                   value="<?php echo isset($_GET['min_price']) ? (int)$_GET['min_price'] : ''; ?>">
                            <input type="number" name="max_price" placeholder="সর্বোচ্চ" class="form-control"
                                   value="<?php echo isset($_GET['max_price']) ? (int)$_GET['max_price'] : ''; ?>">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm btn-block">ফিল্টার করুন</button>
                    </form>
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="products-main">
                <!-- Toolbar -->
                <div class="products-toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding: 1rem; background: var(--gray-100); border-radius: var(--radius-md);">
                    <div class="results-count">
                        মোট <strong><?php echo $totalProducts; ?></strong> টি পণ্য পাওয়া গেছে
                    </div>
                    <div class="sort-options">
                        <select onchange="window.location.href=this.value" class="form-control" style="width: auto;">
                            <option value="<?php echo SITE_URL; ?>/products.php?<?php echo http_build_query(array_merge($_GET, ['sort' => ''])); ?>">
                                সর্ট করুন
                            </option>
                            <option value="<?php echo SITE_URL; ?>/products.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'price_low'])); ?>"
                                    <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_low') ? 'selected' : ''; ?>>
                                মূল্য: কম থেকে বেশি
                            </option>
                            <option value="<?php echo SITE_URL; ?>/products.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'price_high'])); ?>"
                                    <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_high') ? 'selected' : ''; ?>>
                                মূল্য: বেশি থেকে কম
                            </option>
                            <option value="<?php echo SITE_URL; ?>/products.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'name'])); ?>"
                                    <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'name') ? 'selected' : ''; ?>>
                                নাম অনুযায়ী
                            </option>
                            <option value="<?php echo SITE_URL; ?>/products.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'popular'])); ?>"
                                    <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'popular') ? 'selected' : ''; ?>>
                                জনপ্রিয়তা অনুযায়ী
                            </option>
                        </select>
                    </div>
                </div>

                <?php if (empty($products)): ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h3>কোনো পণ্য পাওয়া যায়নি</h3>
                        <p>আপনার সার্চ বা ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন</p>
                        <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">সকল পণ্য দেখুন</a>
                    </div>
                <?php else: ?>
                    <!-- Products Grid -->
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <?php include __DIR__ . '/includes/product-card.php'; ?>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?php echo SITE_URL; ?>/products.php?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="<?php echo SITE_URL; ?>/products.php?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="<?php echo SITE_URL; ?>/products.php?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
.products-sidebar {
    position: sticky;
    top: 100px;
}

.filter-section {
    background: var(--white);
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    margin-bottom: 1rem;
}

.filter-section h4 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--primary);
}

.filter-list li {
    margin-bottom: 0.5rem;
}

.filter-list a {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem;
    border-radius: var(--radius-sm);
    color: var(--gray-700);
    transition: all var(--transition-fast);
}

.filter-list a:hover,
.filter-list a.active {
    background: var(--primary-light);
    color: var(--white);
}

.filter-list a span {
    color: var(--gray-500);
    font-size: 0.875rem;
}

.filter-list a:hover span,
.filter-list a.active span {
    color: rgba(255,255,255,0.8);
}

@media (max-width: 768px) {
    .products-sidebar {
        display: none;
    }

    section .container > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
