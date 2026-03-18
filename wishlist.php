<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$db  = getDB();
$uid = $_SESSION['user_id'];
$items = $db->prepare("SELECT p.*, pi.image_path FROM wishlist w JOIN products p ON w.product_id=p.id LEFT JOIN product_images pi ON pi.product_id=p.id AND pi.is_primary=1 WHERE w.user_id=? ORDER BY w.created_at DESC");
$items->execute([$uid]);
$items = $items->fetchAll();
$pageTitle = 'My Wishlist – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<h1 class="font-display text-3xl font-black text-dark mb-8">My <span class="text-gold">Wishlist</span></h1>
<?php if(empty($items)): ?>
<div class="text-center py-24 bg-white rounded-3xl shadow-sm border">
    <i class="fas fa-heart text-6xl text-gray-200 mb-6 block"></i>
    <h2 class="font-display text-2xl text-gray-400 mb-3">Your wishlist is empty</h2>
    <a href="<?= SITE_URL ?>/shop.php" class="btn-gold mt-4">Browse Products</a>
</div>
<?php else: ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<?php foreach($items as $p): ?>
<div class="product-card bg-white shadow-sm" data-product-id="<?= $p['id'] ?>">
    <div class="relative overflow-hidden h-52 bg-gray-100">
        <a href="<?= SITE_URL ?>/product.php?slug=<?= $p['slug'] ?>">
            <img src="<?= getProductImage($p) ?>" alt="<?= sanitize($p['name']) ?>" class="product-img w-full h-full object-cover">
        </a>
        <button onclick="toggleWishlist(<?= $p['id'] ?>,this);setTimeout(()=>this.closest('.product-card').remove(),500)" class="absolute top-3 right-3 bg-white w-9 h-9 rounded-full flex items-center justify-center shadow-md">
            <i class="fas fa-heart text-red-500"></i>
        </button>
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-dark mb-1 text-sm"><a href="<?= SITE_URL ?>/product.php?slug=<?= $p['slug'] ?>" class="hover:text-gold"><?= sanitize($p['name']) ?></a></h3>
        <div class="flex items-center justify-between mt-2">
            <span class="font-bold text-gold"><?= formatPrice($p['discount_price'] ?: $p['price']) ?></span>
            <?php if($p['stock']>0): ?><button onclick="addToCart(<?= $p['id'] ?>)" class="add-to-cart-btn text-xs bg-dark text-white px-3 py-1.5 rounded-lg">Add to Cart</button><?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
