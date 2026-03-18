<?php
// ============================================================
//  api/cart.php  –  Cart AJAX API
// ============================================================
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

// Verify CSRF
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    echo json_encode(['success' => false, 'message' => 'Invalid token']);
    exit;
}

$db = getDB();
$sid = getSessionId();
$uid = $_SESSION['user_id'] ?? null;

function cartResponse(bool $ok, string $msg = '', array $extra = []): void {
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $extra));
    exit;
}

switch ($action) {

    case 'add':
        $productId   = (int)($data['product_id'] ?? 0);
        $variantInfo = substr(sanitize($data['variant_info'] ?? ''), 0, 200);
        $qty         = max(1, (int)($data['quantity'] ?? 1));

        // Validate product exists and has stock
        $product = $db->prepare("SELECT id, stock FROM products WHERE id = ? AND status = 'active'");
        $product->execute([$productId]);
        $product = $product->fetch();

        if (!$product) cartResponse(false, 'Product not found.');
        if ($product['stock'] < $qty) cartResponse(false, 'Insufficient stock.');

        // Check if already in cart
        if ($uid) {
            $existing = $db->prepare("SELECT id, quantity FROM carts WHERE user_id = ? AND product_id = ? AND variant_info = ?");
            $existing->execute([$uid, $productId, $variantInfo]);
        } else {
            $existing = $db->prepare("SELECT id, quantity FROM carts WHERE session_id = ? AND product_id = ? AND variant_info = ?");
            $existing->execute([$sid, $productId, $variantInfo]);
        }
        $existing = $existing->fetch();

        if ($existing) {
            $db->prepare("UPDATE carts SET quantity = quantity + ? WHERE id = ?")
               ->execute([$qty, $existing['id']]);
        } else {
            $db->prepare("INSERT INTO carts (session_id, user_id, product_id, variant_info, quantity) VALUES (?, ?, ?, ?, ?)")
               ->execute([$uid ? null : $sid, $uid, $productId, $variantInfo, $qty]);
        }

        cartResponse(true, 'Added to cart!', ['cart_count' => getCartCount()]);

    case 'update':
        $cartId = (int)($data['cart_id'] ?? 0);
        $qty    = max(1, (int)($data['quantity'] ?? 1));

        if ($uid) {
            $stmt = $db->prepare("SELECT c.id, p.price, p.discount_price FROM carts c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.user_id = ?");
            $stmt->execute([$cartId, $uid]);
        } else {
            $stmt = $db->prepare("SELECT c.id, p.price, p.discount_price FROM carts c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.session_id = ?");
            $stmt->execute([$cartId, $sid]);
        }
        $cart = $stmt->fetch();
        if (!$cart) cartResponse(false, 'Cart item not found.');

        $db->prepare("UPDATE carts SET quantity = ? WHERE id = ?")->execute([$qty, $cartId]);

        $price = $cart['discount_price'] ?: $cart['price'];
        $total = getCartTotal();
        cartResponse(true, 'Updated', [
            'cart_count'    => getCartCount(),
            'item_subtotal' => (int)($price * $qty),
            'cart_total'    => (int)$total,
        ]);

    case 'remove':
        $cartId = (int)($data['cart_id'] ?? 0);
        if ($uid) {
            $db->prepare("DELETE FROM carts WHERE id = ? AND user_id = ?")->execute([$cartId, $uid]);
        } else {
            $db->prepare("DELETE FROM carts WHERE id = ? AND session_id = ?")->execute([$cartId, $sid]);
        }
        cartResponse(true, 'Removed', ['cart_count' => getCartCount(), 'cart_total' => (int)getCartTotal()]);

    default:
        cartResponse(false, 'Unknown action');
}
