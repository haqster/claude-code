<?php
/**
 * Golpoo - Category Page
 */

require_once __DIR__ . '/config/database.php';

if (empty($_GET['slug'])) {
    redirect(SITE_URL . '/products.php');
}

$slug = clean($_GET['slug']);

// Get category
$stmt = db()->prepare("SELECT * FROM categories WHERE slug = ? AND is_active = 1");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    setFlash('error', 'ক্যাটাগরিটি পাওয়া যায়নি');
    redirect(SITE_URL . '/products.php');
}

$pageTitle = $category['name_bn'];

// Redirect to products page with category filter
redirect(SITE_URL . '/products.php?category=' . $slug);
