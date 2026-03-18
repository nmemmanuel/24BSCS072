<?php
require_once __DIR__ . '/includes/functions.php';
$orderNum = sanitize($_GET['order'] ?? '');
$db = getDB();
$order = null;
if ($orderNum) {
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$orderNum]);
    $order = $stmt->fetch();
}
$pageTitle = 'Order Confirmed – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>
<div class="min-h-[70vh] flex items-center justify-center py-16 px-4">
    <div class="max-w-lg w-full text-center">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
            <i class="fas fa-check-circle text-5xl text-green-500"></i>
        </div>
        <h1 class="font-display text-4xl font-black text-dark mb-3">Order Confirmed!</h1>
        <?php if ($order): ?>
        <p class="text-gray-500 mb-2">Order <strong class="text-dark"><?= sanitize($order['order_number']) ?></strong> placed successfully.</p>
        <p class="text-gray-500 mb-8">We'll contact you to confirm delivery to <strong><?= sanitize($order['district']) ?></strong>.</p>
        <div class="bg-stone-50 rounded-2xl p-6 text-left mb-8 grid grid-cols-2 gap-4 text-sm">
            <div><p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Total</p><p class="font-bold text-gold text-lg"><?= formatPrice($order['total']) ?></p></div>
            <div><p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Delivery</p><p class="font-semibold"><?= formatPrice($order['delivery_fee']) ?></p></div>
            <div><p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Payment</p><p class="font-semibold capitalize"><?= $order['payment_status'] ?></p></div>
            <div><p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Status</p><p class="font-semibold capitalize text-gold"><?= $order['order_status'] ?></p></div>
        </div>
        <?php endif; ?>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="<?= SITE_URL ?>/dashboard.php" class="btn-dark">View My Orders</a>
            <a href="<?= SITE_URL ?>/shop.php" class="btn-gold">Continue Shopping</a>
        </div>
        <p class="text-sm text-gray-400 mt-6">Questions? <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" class="text-gold hover:underline">WhatsApp us</a> anytime.</p>
    </div>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
