<?php
// ============================================================
//  cart.php  –  Shopping cart
// ============================================================
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Your Cart – ' . SITE_NAME;
$items = getCartItems();
$subtotal = getCartTotal();

include __DIR__ . '/views/partials/header.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="font-display text-3xl font-black text-dark mb-8">Shopping <span class="text-gold">Cart</span></h1>

    <?php if (empty($items)): ?>
    <div class="text-center py-24 bg-white rounded-3xl shadow-sm">
        <i class="fas fa-shopping-bag text-6xl text-gray-200 mb-6 block"></i>
        <h2 class="font-display text-2xl text-gray-400 mb-3">Your cart is empty</h2>
        <p class="text-gray-400 mb-8">Looks like you haven't added anything yet.</p>
        <a href="<?= SITE_URL ?>/shop.php" class="btn-gold">Start Shopping</a>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4" id="cartItemsContainer">
            <?php foreach ($items as $item): ?>
            <?php $price = $item['discount_price'] ?: $item['price']; ?>
            <div class="cart-item" id="cart-item-<?= $item['id'] ?>" style="transition: opacity 0.3s, transform 0.3s">
                <img src="<?= getProductImage($item) ?>" alt="<?= sanitize($item['name']) ?>"
                     class="w-24 h-24 object-cover rounded-xl flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-semibold text-dark text-sm leading-tight">
                                <a href="<?= SITE_URL ?>/product.php?slug=<?= $item['slug'] ?>" class="hover:text-gold transition-colors">
                                    <?= sanitize($item['name']) ?>
                                </a>
                            </h3>
                            <?php if ($item['variant_info']): ?>
                            <p class="text-xs text-gray-400 mt-1"><?= sanitize($item['variant_info']) ?></p>
                            <?php endif; ?>
                        </div>
                        <button onclick="removeFromCart(<?= $item['id'] ?>)" class="text-gray-300 hover:text-red-500 transition-colors ml-2">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="flex items-center justify-between mt-3">
                        <div class="flex items-center gap-2">
                            <button onclick="const i=document.getElementById('qty-<?= $item['id'] ?>'); if(i.value>1){i.value--; updateCartQty(<?= $item['id'] ?>, i.value);}" class="qty-btn">−</button>
                            <input type="number" id="qty-<?= $item['id'] ?>" value="<?= $item['quantity'] ?>" min="1"
                                   onchange="updateCartQty(<?= $item['id'] ?>, this.value)"
                                   class="w-12 text-center text-sm font-semibold border border-gray-200 rounded-lg py-1 outline-none">
                            <button onclick="const i=document.getElementById('qty-<?= $item['id'] ?>'); i.value++; updateCartQty(<?= $item['id'] ?>, i.value);" class="qty-btn">+</button>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400 line-through"><?= $item['discount_price'] ? formatPrice($item['price']) : '' ?></p>
                            <p id="item-subtotal-<?= $item['id'] ?>" class="font-bold text-dark"><?= formatPrice($price * $item['quantity']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 h-fit sticky top-24">
            <h2 class="font-display text-xl font-bold text-dark mb-6">Order Summary</h2>
            <div class="space-y-3 mb-6">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal (<?= count($items) ?> items)</span>
                    <span id="cartTotal" class="font-semibold"><?= formatPrice($subtotal) ?></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Delivery</span>
                    <span class="text-gray-400">Calculated at checkout</span>
                </div>
            </div>
            <div class="border-t border-gray-100 pt-4 mb-6">
                <div class="flex justify-between font-bold text-lg">
                    <span>Estimated Total</span>
                    <span class="text-gold"><?= formatPrice($subtotal) ?></span>
                </div>
            </div>
            <a href="<?= SITE_URL ?>/checkout.php" class="btn-gold w-full justify-center text-base">
                <i class="fas fa-lock"></i> Proceed to Checkout
            </a>
            <a href="<?= SITE_URL ?>/shop.php" class="block text-center text-sm text-gray-400 hover:text-gold mt-4 transition-colors">
                ← Continue Shopping
            </a>

            <!-- Payment badges -->
            <div class="mt-6 border-t border-gray-100 pt-4">
                <p class="text-xs text-gray-400 text-center mb-2">Secure Payment via</p>
                <div class="flex flex-wrap gap-2 justify-center">
                    <span class="bg-gray-100 text-xs px-2 py-1 rounded text-gray-500">MTN MoMo</span>
                    <span class="bg-gray-100 text-xs px-2 py-1 rounded text-gray-500">Airtel Money</span>
                    <span class="bg-gray-100 text-xs px-2 py-1 rounded text-gray-500">Visa</span>
                    <span class="bg-gray-100 text-xs px-2 py-1 rounded text-gray-500">Mastercard</span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/views/partials/footer.php'; ?>
