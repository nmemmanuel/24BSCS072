<?php
// ============================================================
//  includes/functions.php  –  Global helper functions
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

// ---- Security Helpers ----

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die(json_encode(['success' => false, 'message' => 'Invalid security token.']));
    }
}

function sanitize(string $str): string {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    header("Location: " . SITE_URL . $url);
    exit;
}

// ---- Auth Helpers ----

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        redirect('/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        http_response_code(403);
        die('Access denied.');
    }
}

// ---- Format Helpers ----

function formatPrice(float $amount): string {
    return CURRENCY_SYMBOL . ' ' . number_format($amount, 0, '.', ',');
}

function generateSlug(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function generateOrderNumber(): string {
    return 'KHF-' . strtoupper(substr(uniqid(), -6)) . '-' . date('Ymd');
}

// ---- Cart Helpers ----

function getSessionId(): string {
    if (empty($_SESSION['cart_session'])) {
        $_SESSION['cart_session'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['cart_session'];
}

function getCartCount(): int {
    $db = getDB();
    $sid = getSessionId();
    $uid = $_SESSION['user_id'] ?? null;

    if ($uid) {
        $stmt = $db->prepare("SELECT SUM(quantity) FROM carts WHERE user_id = ?");
        $stmt->execute([$uid]);
    } else {
        $stmt = $db->prepare("SELECT SUM(quantity) FROM carts WHERE session_id = ?");
        $stmt->execute([$sid]);
    }
    return (int)$stmt->fetchColumn();
}

function getCartItems(): array {
    $db = getDB();
    $sid = getSessionId();
    $uid = $_SESSION['user_id'] ?? null;

    $sql = "SELECT c.*, p.name, p.slug, p.price, p.discount_price, pi.image_path
            FROM carts c
            JOIN products p ON c.product_id = p.id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            WHERE ";
    if ($uid) {
        $stmt = $db->prepare($sql . "c.user_id = ?");
        $stmt->execute([$uid]);
    } else {
        $stmt = $db->prepare($sql . "c.session_id = ?");
        $stmt->execute([$sid]);
    }
    return $stmt->fetchAll();
}

function getCartTotal(): float {
    $items = getCartItems();
    $total = 0;
    foreach ($items as $item) {
        $price = $item['discount_price'] ?: $item['price'];
        $total += $price * $item['quantity'];
    }
    return $total;
}

// ---- Product Helpers ----

function getProductImage(array $product): string {
    // Returns a nice Unsplash fallback if no real image uploaded
    $fallbacks = [
        'sofa'    => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600',
        'bed'     => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600',
        'table'   => 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=600',
        'chair'   => 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=600',
        'desk'    => 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=600',
        'wardrobe'=> 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600',
        'patio'   => 'https://images.unsplash.com/photo-1600585152220-90363fe7e115?w=600',
        'dining'  => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?w=600',
    ];

    if (!empty($product['image_path'])) {
        $path = SITE_URL . '/uploads/products/' . $product['image_path'];
        // Return real uploaded image if exists
        $fullPath = __DIR__ . '/../uploads/products/' . $product['image_path'];
        if (file_exists($fullPath)) return $path;
    }

    // Keyword match for fallback
    $name = strtolower($product['name'] ?? '');
    foreach ($fallbacks as $keyword => $url) {
        if (str_contains($name, $keyword)) return $url;
    }

    return 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600';
}

// ---- Flash Messages ----

function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function renderFlash(): string {
    $flash = getFlash();
    if (!$flash) return '';
    $color = $flash['type'] === 'success' ? 'green' : ($flash['type'] === 'error' ? 'red' : 'blue');
    return "<div class='flash-msg flash-{$color}'>" . sanitize($flash['message']) . "</div>";
}

// ---- Email (basic PHP mail wrapper) ----

function sendEmail(string $to, string $subject, string $htmlBody): bool {
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . SITE_NAME . " <" . SITE_EMAIL . ">\r\n";
    return mail($to, $subject, $htmlBody, $headers);
}

function orderConfirmationEmail(array $order, array $items): string {
    $itemsHtml = '';
    foreach ($items as $item) {
        $itemsHtml .= "<tr>
            <td style='padding:8px;border-bottom:1px solid #eee'>{$item['product_name']}</td>
            <td style='padding:8px;border-bottom:1px solid #eee'>{$item['quantity']}</td>
            <td style='padding:8px;border-bottom:1px solid #eee'>" . formatPrice($item['subtotal']) . "</td>
        </tr>";
    }
    return "
    <div style='font-family:sans-serif;max-width:600px;margin:0 auto'>
        <div style='background:#1a1a2e;padding:20px;text-align:center'>
            <h1 style='color:#d4a853;margin:0'>Kasozi Home Furniture</h1>
        </div>
        <div style='padding:30px'>
            <h2>Order Confirmed! 🎉</h2>
            <p>Thank you for your order. We'll contact you shortly.</p>
            <p><strong>Order #:</strong> {$order['order_number']}</p>
            <p><strong>Delivery to:</strong> {$order['delivery_address']}, {$order['district']}</p>
            <table style='width:100%;border-collapse:collapse'>
                <thead><tr style='background:#f5f5f5'>
                    <th style='padding:8px;text-align:left'>Item</th>
                    <th style='padding:8px;text-align:left'>Qty</th>
                    <th style='padding:8px;text-align:left'>Subtotal</th>
                </tr></thead>
                <tbody>{$itemsHtml}</tbody>
            </table>
            <p style='margin-top:15px'><strong>Delivery Fee:</strong> " . formatPrice($order['delivery_fee']) . "</p>
            <h3 style='color:#d4a853'>Total: " . formatPrice($order['total']) . "</h3>
            <p style='color:#666;font-size:12px'>Questions? WhatsApp us: +256 700 000 000</p>
        </div>
    </div>";
}
