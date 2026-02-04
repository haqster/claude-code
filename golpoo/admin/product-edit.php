<?php
/**
 * Golpoo Admin - Product Add/Edit
 */

require_once __DIR__ . '/../config/database.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

if ($productId > 0) {
    $stmt = db()->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        setFlash('error', 'পণ্যটি পাওয়া যায়নি');
        redirect(SITE_URL . '/admin/products.php');
    }
}

// Get categories and brands
$stmt = db()->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY name_bn");
$categories = $stmt->fetchAll();

$stmt = db()->query("SELECT * FROM brands WHERE is_active = 1 ORDER BY name");
$brands = $stmt->fetchAll();

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $nameBn = clean($_POST['name_bn'] ?? '');
    $slug = generateSlug($name ?: $nameBn);
    $description = clean($_POST['description'] ?? '');
    $descriptionBn = clean($_POST['description_bn'] ?? '');
    $shortDesc = clean($_POST['short_description'] ?? '');
    $shortDescBn = clean($_POST['short_description_bn'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $salePrice = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $sku = clean($_POST['sku'] ?? '');
    $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
    $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $brandId = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isBestseller = isset($_POST['is_bestseller']) ? 1 : 0;
    $isNew = isset($_POST['is_new']) ? 1 : 0;
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    // Validation
    if (empty($nameBn)) $errors[] = 'বাংলা নাম দিন';
    if ($price <= 0) $errors[] = 'সঠিক মূল্য দিন';

    // Check slug uniqueness
    $checkSlug = db()->prepare("SELECT id FROM products WHERE slug = ? AND id != ?");
    $checkSlug->execute([$slug, $productId]);
    if ($checkSlug->fetch()) {
        $slug = $slug . '-' . time();
    }

    // Handle image upload
    $image = $product['image'] ?? null;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9\.]/', '', $_FILES['image']['name']);
        $uploadPath = $uploadDir . $filename;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $image = $filename;
            } else {
                $errors[] = 'ছবি আপলোড করতে সমস্যা হয়েছে';
            }
        } else {
            $errors[] = 'শুধুমাত্র JPG, PNG, GIF বা WebP ফরম্যাটের ছবি আপলোড করুন';
        }
    }

    if (empty($errors)) {
        if ($productId > 0) {
            // Update
            $stmt = db()->prepare("UPDATE products SET
                name = ?, name_bn = ?, slug = ?, description = ?, description_bn = ?,
                short_description = ?, short_description_bn = ?, price = ?, sale_price = ?,
                sku = ?, stock_quantity = ?, category_id = ?, brand_id = ?, image = ?,
                is_featured = ?, is_bestseller = ?, is_new = ?, is_active = ?
                WHERE id = ?");
            $stmt->execute([
                $name, $nameBn, $slug, $description, $descriptionBn,
                $shortDesc, $shortDescBn, $price, $salePrice,
                $sku, $stockQuantity, $categoryId, $brandId, $image,
                $isFeatured, $isBestseller, $isNew, $isActive, $productId
            ]);
            setFlash('success', 'পণ্য আপডেট হয়েছে');
        } else {
            // Insert
            $stmt = db()->prepare("INSERT INTO products
                (name, name_bn, slug, description, description_bn, short_description, short_description_bn,
                 price, sale_price, sku, stock_quantity, category_id, brand_id, image,
                 is_featured, is_bestseller, is_new, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $name, $nameBn, $slug, $description, $descriptionBn, $shortDesc, $shortDescBn,
                $price, $salePrice, $sku, $stockQuantity, $categoryId, $brandId, $image,
                $isFeatured, $isBestseller, $isNew, $isActive
            ]);
            setFlash('success', 'নতুন পণ্য যোগ হয়েছে');
        }
        redirect(SITE_URL . '/admin/products.php');
    }
}

$pageTitle = $productId ? 'পণ্য সম্পাদনা' : 'নতুন পণ্য';
include __DIR__ . '/includes/header.php';
?>

<div style="margin-bottom: 1rem;">
    <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-left"></i> পণ্য লিস্টে ফিরুন
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="flash-message flash-error" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: var(--radius-md);">
    <ul style="margin: 0; padding-left: 1.5rem;">
        <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <!-- Main Content -->
        <div>
            <div class="admin-card">
                <h3>পণ্যের তথ্য</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label>বাংলা নাম *</label>
                        <input type="text" name="name_bn" class="form-control" required
                               value="<?php echo htmlspecialchars($product['name_bn'] ?? ($_POST['name_bn'] ?? '')); ?>">
                    </div>
                    <div class="form-group">
                        <label>ইংরেজি নাম</label>
                        <input type="text" name="name" class="form-control"
                               value="<?php echo htmlspecialchars($product['name'] ?? ($_POST['name'] ?? '')); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>সংক্ষিপ্ত বিবরণ (বাংলা)</label>
                    <textarea name="short_description_bn" class="form-control" rows="2"><?php echo htmlspecialchars($product['short_description_bn'] ?? ($_POST['short_description_bn'] ?? '')); ?></textarea>
                </div>

                <div class="form-group">
                    <label>বিস্তারিত বিবরণ (বাংলা)</label>
                    <textarea name="description_bn" class="form-control" rows="5"><?php echo htmlspecialchars($product['description_bn'] ?? ($_POST['description_bn'] ?? '')); ?></textarea>
                </div>
            </div>

            <div class="admin-card">
                <h3>মূল্য ও স্টক</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label>মূল্য (৳) *</label>
                        <input type="number" name="price" class="form-control" required step="0.01" min="0"
                               value="<?php echo $product['price'] ?? ($_POST['price'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>অফার মূল্য (৳)</label>
                        <input type="number" name="sale_price" class="form-control" step="0.01" min="0"
                               value="<?php echo $product['sale_price'] ?? ($_POST['sale_price'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>SKU</label>
                        <input type="text" name="sku" class="form-control"
                               value="<?php echo htmlspecialchars($product['sku'] ?? ($_POST['sku'] ?? '')); ?>">
                    </div>
                    <div class="form-group">
                        <label>স্টক পরিমাণ</label>
                        <input type="number" name="stock_quantity" class="form-control" min="0"
                               value="<?php echo $product['stock_quantity'] ?? ($_POST['stock_quantity'] ?? 0); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <div class="admin-card">
                <h3>প্রকাশ</h3>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1"
                               <?php echo (!$productId || ($product['is_active'] ?? 0)) ? 'checked' : ''; ?>>
                        সক্রিয় (ওয়েবসাইটে দেখাবে)
                    </label>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1"
                               <?php echo ($product['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                        ফিচার্ড পণ্য
                    </label>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_bestseller" value="1"
                               <?php echo ($product['is_bestseller'] ?? 0) ? 'checked' : ''; ?>>
                        বেস্ট সেলার
                    </label>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_new" value="1"
                               <?php echo ($product['is_new'] ?? 0) ? 'checked' : ''; ?>>
                        নতুন এসেছে
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-save"></i> <?php echo $productId ? 'আপডেট করুন' : 'যোগ করুন'; ?>
                </button>
            </div>

            <div class="admin-card">
                <h3>ছবি</h3>

                <?php if (!empty($product['image'])): ?>
                <div style="margin-bottom: 1rem;">
                    <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['image']; ?>"
                         alt="" style="max-width: 100%; border-radius: var(--radius-md);">
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>পণ্যের ছবি</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small style="color: var(--gray-500);">JPG, PNG, GIF বা WebP (সর্বোচ্চ 5MB)</small>
                </div>
            </div>

            <div class="admin-card">
                <h3>ক্যাটাগরি ও ব্র্যান্ড</h3>

                <div class="form-group">
                    <label>ক্যাটাগরি</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- নির্বাচন করুন --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"
                                    <?php echo (($product['category_id'] ?? '') == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo $cat['name_bn']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>ব্র্যান্ড</label>
                    <select name="brand_id" class="form-control">
                        <option value="">-- নির্বাচন করুন --</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?php echo $brand['id']; ?>"
                                    <?php echo (($product['brand_id'] ?? '') == $brand['id']) ? 'selected' : ''; ?>>
                                <?php echo $brand['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
