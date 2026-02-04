<?php
/**
 * Golpoo - Cart AJAX Handler
 */

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : (isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0);
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

$response = ['success' => false, 'message' => ''];

switch ($action) {
    case 'add':
        if ($productId > 0) {
            // Verify product exists and is active
            $stmt = db()->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
            $stmt->execute([$productId]);
            $product = $stmt->fetch();

            if ($product) {
                if ($product['stock_quantity'] >= $quantity) {
                    addToCart($productId, $quantity);
                    $response['success'] = true;
                    $response['message'] = 'পণ্যটি কার্টে যোগ হয়েছে';
                    $response['cart_count'] = getCartCount();
                    $response['cart_total'] = getCartTotal();
                } else {
                    $response['message'] = 'দুঃখিত, পর্যাপ্ত স্টক নেই';
                }
            } else {
                $response['message'] = 'পণ্যটি পাওয়া যায়নি';
            }
        }
        break;

    case 'update':
        if ($productId > 0) {
            updateCartQuantity($productId, $quantity);
            $response['success'] = true;
            $response['message'] = 'কার্ট আপডেট হয়েছে';
            $response['cart_count'] = getCartCount();
            $response['cart_total'] = getCartTotal();
        }
        break;

    case 'remove':
        if ($productId > 0) {
            removeFromCart($productId);
            $response['success'] = true;
            $response['message'] = 'পণ্যটি সরানো হয়েছে';
            $response['cart_count'] = getCartCount();
            $response['cart_total'] = getCartTotal();
        }
        break;

    case 'clear':
        clearCart();
        $response['success'] = true;
        $response['message'] = 'কার্ট খালি করা হয়েছে';
        $response['cart_count'] = 0;
        $response['cart_total'] = 0;
        break;

    case 'get':
        $response['success'] = true;
        $response['cart'] = getCart();
        $response['cart_count'] = getCartCount();
        $response['cart_total'] = getCartTotal();
        break;

    default:
        $response['message'] = 'অবৈধ অ্যাকশন';
}

echo json_encode($response);
