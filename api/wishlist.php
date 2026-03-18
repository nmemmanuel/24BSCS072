<?php
// api/wishlist.php  –  Wishlist toggle
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to use wishlist.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    echo json_encode(['success' => false, 'message' => 'Invalid token']);
    exit;
}

$productId = (int)($data['product_id'] ?? 0);
$db = getDB();
$uid = $_SESSION['user_id'];

$check = $db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
$check->execute([$uid, $productId]);

if ($check->fetch()) {
    $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$uid, $productId]);
    echo json_encode(['success' => true, 'in_wishlist' => false]);
} else {
    $db->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$uid, $productId]);
    echo json_encode(['success' => true, 'in_wishlist' => true]);
}
