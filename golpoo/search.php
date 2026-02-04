<?php
/**
 * Golpoo - Search Page
 */

require_once __DIR__ . '/config/database.php';

$query = clean($_GET['q'] ?? '');

if (empty($query)) {
    redirect(SITE_URL . '/products.php');
}

// Redirect to products page with search query
redirect(SITE_URL . '/products.php?q=' . urlencode($query));
