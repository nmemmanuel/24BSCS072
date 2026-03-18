<?php
// ============================================================
//  product.php  –  Single product detail page
// ============================================================
require_once __DIR__ . '/includes/functions.php';

$db = getDB();

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) redirect('/shop.php');

// Fetch product
$stmt = $db->prepare("
    SELECT p.*, c.name as cat_name, c.slug as cat_slug
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.slug = ? AND p.status = 'active'
");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = '404 Not Found';
    include __DIR__ . '/views/partials/header.php';
    echo '<div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <h1 class="font-display text-6xl text-gold font-black">404</h1>
            <p class="text-gray-400 mb-6">Product not found.</p>
            <a href="' . SITE_URL . '/shop.php" class="btn-gold">Back to Shop</a>
        </div></div>';
    include __DIR__ . '/views/partials/footer.php';
    exit;
}

// Fetch images
$images = $db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC");
$images->execute([$product['id']]);
$images = $images->fetchAll();

// Fetch variants grouped by type
$variants = $db->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY variant_type, variant_value");
$variants->execute([$product['id']]);
$variantsByType = [];
foreach ($variants->fetchAll() as $v) {
    $variantsByType[$v['variant_type']][] = $v;
}

// Fetch reviews
$reviews = $db->prepare("
    SELECT r.*, u.name as user_name 
    FROM reviews r JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ? AND r.approved = 1
    ORDER BY r.created_at DESC LIMIT 10
");
$reviews->execute([$product['id']]);
$reviews = $reviews->fetchAll();
$avgRating = count($reviews) ? round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1) : 0;

// Fetch related products
$related = $db->prepare("
    SELECT p.*, pi.image_path FROM products p
    LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
    WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
    LIMIT 4
");
$related->execute([$product['category_id'], $product['id']]);
$related = $related->fetchAll();

// Check if in wishlist
$inWishlist = false;
if (isLoggedIn()) {
    $wl = $db->prepare("SELECT 1 FROM wishlist WHERE user_id = ? AND product_id = ?");
    $wl->execute([$_SESSION['user_id'], $product['id']]);
    $inWishlist = (bool)$wl->fetchColumn();
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    requireLogin();
    verify_csrf();
    $rating  = (int)$_POST['rating'];
    $comment = sanitize($_POST['comment']);
    if ($rating >= 1 && $rating <= 5 && $comment) {
        // Check if user already reviewed
        $exists = $db->prepare("SELECT id FROM reviews WHERE product_id = ? AND user_id = ?");
        $exists->execute([$product['id'], $_SESSION['user_id']]);
        if (!$exists->fetch()) {
            $ins = $db->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
            $ins->execute([$product['id'], $_SESSION['user_id'], $rating, $comment]);
            setFlash('success', 'Review submitted! It will appear after approval.');
        } else {
            setFlash('error', 'You have already reviewed this product.');
        }
    }
    redirect('/product.php?slug=' . $slug);
}

// Handle custom order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_custom'])) {
    verify_csrf();
    $stmt = $db->prepare("INSERT INTO custom_orders (product_id, user_id, name, email, phone, specifications, budget_range)
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $product['id'],
        $_SESSION['user_id'] ?? null,
        sanitize($_POST['co_name']),
        sanitize($_POST['co_email']),
        sanitize($_POST['co_phone']),
        sanitize($_POST['co_specs']),
        sanitize($_POST['co_budget']),
    ]);
    setFlash('success', 'Custom order request sent! We\'ll contact you within 24 hours.');
    redirect('/product.php?slug=' . $slug);
}

$pageTitle = sanitize($product['name']) . ' – ' . SITE_NAME;
$pageDesc  = sanitize($product['short_description']);
include __DIR__ . '/views/partials/header.php';
?>

<!-- Breadcrumb -->
<div class="bg-white border-b py-3">
    <div class="max-w-7xl mx-auto px-4 text-sm text-gray-500">
        <a href="<?= SITE_URL ?>/" class="hover:text-gold">Home</a>
        <span class="mx-2">›</span>
        <a href="<?= SITE_URL ?>/shop.php?category=<?= $product['cat_slug'] ?>" class="hover:text-gold"><?= $product['cat_name'] ?></a>
        <span class="mx-2">›</span>
        <span class="text-dark"><?= sanitize($product['name']) ?></span>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <!-- ===== PRODUCT MAIN ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-20">

        <!-- Images -->
        <div>
            <!-- Main Image -->
            <div class="zoom-container mb-4 bg-gray-50 rounded-2xl overflow-hidden" style="height:460px">
                <img id="mainProductImg"
                     src="<?= getProductImage(array_merge($product, ['image_path' => $images[0]['image_path'] ?? ''])) ?>"
                     alt="<?= sanitize($product['name']) ?>"
                     class="w-full h-full object-cover transition-opacity duration-300">
            </div>
            <!-- Thumbnails -->
            <?php if (count($images) > 1): ?>
            <div class="flex gap-3 flex-wrap">
                <?php foreach ($images as $i => $img): ?>
                <button class="product-thumb w-20 h-20 rounded-xl overflow-hidden border-2 <?= $i === 0 ? 'border-gold ring-2 ring-gold' : 'border-gray-200' ?> hover:border-gold transition-colors"
                        data-full="<?= getProductImage(array_merge($product, ['image_path' => $img['image_path']])) ?>">
                    <img src="<?= getProductImage(array_merge($product, ['image_path' => $img['image_path']])) ?>"
                         class="w-full h-full object-cover" alt="View <?= $i+1 ?>">
                </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div>
            <p class="text-gold text-xs font-bold uppercase tracking-[3px] mb-2"><?= $product['cat_name'] ?></p>
            <h1 class="font-display text-3xl md:text-4xl font-black text-dark mb-4"><?= sanitize($product['name']) ?></h1>

            <!-- Rating -->
            <?php if ($avgRating > 0): ?>
            <div class="flex items-center gap-2 mb-4">
                <div class="stars"><?= str_repeat('★', round($avgRating)) . str_repeat('☆', 5 - round($avgRating)) ?></div>
                <span class="text-sm text-gray-500"><?= $avgRating ?>/5 (<?= count($reviews) ?> reviews)</span>
            </div>
            <?php endif; ?>

            <!-- Price -->
            <div class="mb-6">
                <span id="productDisplayPrice" class="text-4xl font-black text-gold" 
                      data-price="">
                    <?php if ($product['discount_price']): ?>
                        <?= formatPrice($product['discount_price']) ?>
                    <?php else: ?>
                        <?= formatPrice($product['price']) ?>
                    <?php endif; ?>
                </span>
                <input type="hidden" id="productBasePrice" data-price="<?= $product['discount_price'] ?: $product['price'] ?>">
                <?php if ($product['discount_price']): ?>
                    <span class="text-gray-400 text-lg line-through ml-2"><?= formatPrice($product['price']) ?></span>
                    <span class="badge-sale ml-2"><?= round((1 - $product['discount_price']/$product['price'])*100) ?>% OFF</span>
                <?php endif; ?>
            </div>

            <!-- Short Description -->
            <p class="text-gray-600 mb-6 leading-relaxed"><?= sanitize($product['short_description']) ?></p>

            <!-- Specs -->
            <div class="bg-stone-50 rounded-xl p-4 mb-6 grid grid-cols-2 gap-3">
                <?php if ($product['material']): ?>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider">Material</p>
                    <p class="text-sm font-semibold text-dark"><?= sanitize($product['material']) ?></p>
                </div>
                <?php endif; ?>
                <?php if ($product['dimensions']): ?>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider">Dimensions</p>
                    <p class="text-sm font-semibold text-dark"><?= sanitize($product['dimensions']) ?></p>
                </div>
                <?php endif; ?>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider">Stock</p>
                    <p class="text-sm font-semibold <?= $product['stock'] > 0 ? 'text-green-600' : 'text-red-500' ?>">
                        <?= $product['stock'] > 0 ? "In Stock ({$product['stock']} units)" : 'Out of Stock' ?>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider">Category</p>
                    <p class="text-sm font-semibold text-dark"><?= $product['cat_name'] ?></p>
                </div>
            </div>

            <!-- Variants -->
            <?php foreach ($variantsByType as $type => $variants): ?>
            <div class="mb-5">
                <p class="text-sm font-semibold text-dark mb-2 capitalize"><?= $type ?>:</p>
                <div class="flex gap-2 flex-wrap">
                    <?php foreach ($variants as $v): ?>
                    <button class="variant-btn px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:border-gold hover:text-gold transition-all"
                            data-variant-id="<?= $v['id'] ?>"
                            data-variant-type="<?= $v['variant_type'] ?>"
                            data-variant-value="<?= sanitize($v['variant_value']) ?>"
                            data-price-adj="<?= $v['price_adjustment'] ?>">
                        <?= sanitize($v['variant_value']) ?>
                        <?php if ($v['price_adjustment'] > 0): ?>
                            <span class="text-xs text-gray-400">(+<?= formatPrice($v['price_adjustment']) ?>)</span>
                        <?php elseif ($v['price_adjustment'] < 0): ?>
                            <span class="text-xs text-green-500">(<?= formatPrice($v['price_adjustment']) ?>)</span>
                        <?php endif; ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (!empty($variantsByType)): ?>
            <p id="selectedVariants" class="text-xs text-gray-400 mb-4">No variant selected</p>
            <?php endif; ?>

            <!-- Quantity + Add to Cart -->
            <?php if ($product['stock'] > 0): ?>
            <div class="flex gap-3 mb-6">
                <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                    <button onclick="const i=document.getElementById('qtyInput'); if(i.value>1) i.value--;" 
                            class="px-4 py-3 hover:bg-gray-50 text-gray-600 font-bold transition-colors">−</button>
                    <input type="number" id="qtyInput" value="1" min="1" max="<?= $product['stock'] ?>"
                           class="w-14 text-center border-x border-gray-200 py-3 outline-none text-sm font-semibold">
                    <button onclick="const i=document.getElementById('qtyInput'); if(i.value<<?= $product['stock'] ?>) i.value++;" 
                            class="px-4 py-3 hover:bg-gray-50 text-gray-600 font-bold transition-colors">+</button>
                </div>
                <button id="mainAddToCart" data-product-id="<?= $product['id'] ?>"
                        class="flex-1 btn-gold justify-center text-base">
                    <i class="fas fa-shopping-bag"></i> Add to Cart
                </button>
            </div>
            <?php else: ?>
            <div class="bg-red-50 text-red-600 rounded-xl p-4 mb-6 text-sm font-medium">
                <i class="fas fa-exclamation-circle mr-2"></i>Currently out of stock.
                <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hi!+Can+I+be+notified+when+<?= urlencode($product['name']) ?>+is+back+in+stock?" 
                   class="underline ml-1">Notify me when available</a>
            </div>
            <?php endif; ?>

            <!-- Wishlist + Share -->
            <div class="flex gap-3">
                <button onclick="toggleWishlist(<?= $product['id'] ?>, this)"
                        class="flex items-center gap-2 border border-gray-200 px-4 py-2 rounded-lg text-sm hover:border-red-300 hover:text-red-500 transition-colors">
                    <i class="<?= $inWishlist ? 'fas text-red-500' : 'far' ?> fa-heart"></i>
                    <?= $inWishlist ? 'Wishlisted' : 'Add to Wishlist' ?>
                </button>
                <a href="https://wa.me/?text=Check+out+<?= urlencode($product['name']) ?>+at+Kasozi+Furniture!+<?= urlencode(SITE_URL.'/product.php?slug='.$slug) ?>"
                   target="_blank"
                   class="flex items-center gap-2 border border-gray-200 px-4 py-2 rounded-lg text-sm hover:border-green-500 hover:text-green-600 transition-colors">
                    <i class="fab fa-whatsapp"></i> Share
                </a>
            </div>
        </div>
    </div>

    <!-- ===== TABS: Description / Reviews / Custom Order ===== -->
    <div class="mb-20">
        <div class="flex border-b border-gray-200 mb-8 gap-1">
            <?php foreach (['description'=>'Description', 'reviews'=>"Reviews ({$avgRating}★)", 'custom'=>'Request Custom'] as $tab => $label): ?>
            <button onclick="switchTab('<?= $tab ?>', this)"
                    class="tab-btn px-6 py-3 text-sm font-semibold border-b-2 transition-colors
                           <?= $tab === 'description' ? 'border-gold text-gold' : 'border-transparent text-gray-500 hover:text-gold' ?>"
                    id="tab-<?= $tab ?>">
                <?= $label ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Description Tab -->
        <div id="panel-description" class="tab-panel">
            <div class="prose max-w-none text-gray-600 leading-relaxed">
                <?= nl2br(sanitize($product['description'])) ?>
            </div>
        </div>

        <!-- Reviews Tab -->
        <div id="panel-reviews" class="tab-panel hidden">
            <?php if (count($reviews) > 0): ?>
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <?php foreach ($reviews as $r): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-full bg-gold/20 flex items-center justify-center text-gold font-bold">
                            <?= $r['user_name'][0] ?>
                        </div>
                        <div>
                            <p class="font-semibold text-dark text-sm"><?= sanitize($r['user_name']) ?></p>
                            <p class="text-xs text-gray-400"><?= date('M j, Y', strtotime($r['created_at'])) ?></p>
                        </div>
                        <div class="ml-auto stars text-sm"><?= str_repeat('★', $r['rating']) ?><?= str_repeat('☆', 5 - $r['rating']) ?></div>
                    </div>
                    <p class="text-gray-600 text-sm"><?= sanitize($r['comment']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-gray-400 mb-8">No reviews yet. Be the first to review this product!</p>
            <?php endif; ?>

            <!-- Add Review Form -->
            <?php if (isLoggedIn()): ?>
            <div class="bg-stone-50 rounded-2xl p-6 max-w-lg">
                <h3 class="font-semibold text-dark mb-4">Write a Review</h3>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="submit_review" value="1">
                    <input type="hidden" id="ratingInput" name="rating" value="">
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Your Rating:</p>
                        <div class="star-rating text-2xl">
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                    <textarea name="comment" placeholder="Share your experience..." required
                              class="w-full border border-gray-200 rounded-xl p-3 text-sm resize-none h-24 focus:ring-2 focus:ring-gold/30 outline-none mb-4"></textarea>
                    <button type="submit" class="btn-gold text-sm">Submit Review</button>
                </form>
            </div>
            <?php else: ?>
            <p class="text-gray-500 text-sm">
                <a href="<?= SITE_URL ?>/login.php" class="text-gold font-semibold hover:underline">Login</a> to leave a review.
            </p>
            <?php endif; ?>
        </div>

        <!-- Custom Order Tab -->
        <div id="panel-custom" class="tab-panel hidden" id="custom">
            <div class="max-w-xl">
                <p class="text-gray-600 mb-6">Want this product in a different size, colour, or material? Fill in your requirements and we'll create a personalised quote within 24 hours.</p>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="submit_custom" value="1">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Your Name *</label>
                            <input type="text" name="co_name" required
                                   value="<?= isLoggedIn() ? sanitize($_SESSION['user_name'] ?? '') : '' ?>"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Phone *</label>
                            <input type="tel" name="co_phone" required
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none" placeholder="+256...">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Email *</label>
                        <input type="email" name="co_email" required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Custom Specifications *</label>
                        <textarea name="co_specs" required placeholder="Describe your requirements: dimensions, colours, materials, modifications..." rows="5"
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Budget Range (USh)</label>
                        <select name="co_budget" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                            <option value="">Select range...</option>
                            <option>Under 500,000</option>
                            <option>500,000 – 1,000,000</option>
                            <option>1,000,000 – 3,000,000</option>
                            <option>3,000,000 – 5,000,000</option>
                            <option>Over 5,000,000</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-gold">
                        <i class="fas fa-paper-plane"></i> Submit Custom Request
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== RELATED PRODUCTS ===== -->
    <?php if (!empty($related)): ?>
    <div>
        <h2 class="section-title mb-8">You May Also <span>Like</span></h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ($related as $r): ?>
            <a href="<?= SITE_URL ?>/product.php?slug=<?= $r['slug'] ?>" class="product-card bg-white shadow-sm block">
                <div class="overflow-hidden h-48 bg-gray-100">
                    <img src="<?= getProductImage($r) ?>" alt="<?= sanitize($r['name']) ?>"
                         class="product-img w-full h-full object-cover">
                </div>
                <div class="p-4">
                    <h4 class="font-semibold text-sm text-dark mb-1 line-clamp-2"><?= sanitize($r['name']) ?></h4>
                    <p class="text-gold font-bold text-sm"><?= formatPrice($r['discount_price'] ?: $r['price']) ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('border-gold', 'text-gold');
        b.classList.add('border-transparent', 'text-gray-500');
    });
    document.getElementById('panel-' + tab).classList.remove('hidden');
    btn.classList.add('border-gold', 'text-gold');
    btn.classList.remove('border-transparent', 'text-gray-500');
}
</script>

<?php include __DIR__ . '/views/partials/footer.php'; ?>
