<?php
/**
 * Database Configuration
 * Update these settings for your cPanel/hosting environment
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'golpoo_db');
define('DB_USER', 'root');          // Change to your cPanel database username
define('DB_PASS', '');              // Change to your cPanel database password
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_URL', 'https://golpoo.com');  // Change to your domain
define('SITE_NAME', 'গল্পু');
define('SITE_NAME_EN', 'Golpoo');
define('SITE_TAGLINE', 'আপনার সৌন্দর্যের সঙ্গী');

// Currency
define('CURRENCY_SYMBOL', '৳');

// Shipping
define('SHIPPING_DHAKA', 60);
define('SHIPPING_OUTSIDE', 120);
define('FREE_SHIPPING_MIN', 2000);

// Image Upload
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Dhaka');

/**
 * Database Connection Class
 */
class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->conn = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}

/**
 * Helper Functions
 */

// Get database connection
function db() {
    return Database::getInstance()->getConnection();
}

// Sanitize input
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Format price with currency
function formatPrice($price) {
    return CURRENCY_SYMBOL . number_format($price, 0);
}

// Generate slug
function generateSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    return rtrim($slug, '-');
}

// Generate order number
function generateOrderNumber() {
    return 'GP' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Get current user
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Redirect function
function redirect($url) {
    header("Location: " . $url);
    exit;
}

// Flash message
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Cart functions
function getCart() {
    return $_SESSION['cart'] ?? [];
}

function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

function updateCartQuantity($productId, $quantity) {
    if ($quantity <= 0) {
        removeFromCart($productId);
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function getCartCount() {
    $cart = getCart();
    return array_sum($cart);
}

function getCartTotal() {
    $cart = getCart();
    $total = 0;

    if (!empty($cart)) {
        $ids = implode(',', array_keys($cart));
        $stmt = db()->query("SELECT id, price, sale_price FROM products WHERE id IN ($ids)");
        $products = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        foreach ($cart as $id => $qty) {
            $stmt = db()->prepare("SELECT price, sale_price FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            if ($product) {
                $price = $product['sale_price'] ?? $product['price'];
                $total += $price * $qty;
            }
        }
    }

    return $total;
}

// Get settings
function getSetting($key, $default = '') {
    static $settings = null;

    if ($settings === null) {
        $stmt = db()->query("SELECT setting_key, setting_value FROM settings");
        $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    return $settings[$key] ?? $default;
}
