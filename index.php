<?php
// ============================================================
//  index.php  –  Homepage
// ============================================================
require_once __DIR__ . '/includes/functions.php';

$pageTitle = SITE_NAME . ' – Premium Furniture in Uganda';
$pageDesc  = 'Shop modern, handcrafted home furniture in Uganda. Sofas, beds, dining sets and more. Delivered across Uganda.';

$db = getDB();

// Fetch featured products
$featured = $db->query("
    SELECT p.*, pi.image_path,
           (SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND approved = 1) as avg_rating
    FROM products p
    LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
    WHERE p.featured = 1 AND p.status = 'active'
    LIMIT 4
")->fetchAll();

// Fetch new arrivals
$newArrivals = $db->query("
    SELECT p.*, pi.image_path
    FROM products p
    LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
    WHERE p.new_arrival = 1 AND p.status = 'active'
    LIMIT 6
")->fetchAll();

// Fetch categories
$categories = $db->query("SELECT * FROM categories LIMIT 6")->fetchAll();

include __DIR__ . '/views/partials/header.php';
?>

<!-- ===== HERO SLIDER ===== -->
<section class="hero-slider relative h-[85vh] min-h-[500px] overflow-hidden bg-dark">

    <!-- Slide 1 -->
    <div class="hero-slide active absolute inset-0">
        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=1600&q=80" 
             alt="Modern living room" class="w-full h-full object-cover opacity-70">
        <div class="absolute inset-0 bg-gradient-to-r from-dark/90 via-dark/50 to-transparent"></div>
        <div class="absolute inset-0 flex items-center px-8 md:px-20">
            <div class="max-w-2xl">
                <p class="text-gold text-sm font-semibold uppercase tracking-[4px] mb-4 fade-up">New Collection 2025</p>
                <h1 class="font-display text-5xl md:text-7xl font-black text-white leading-tight mb-6 fade-up">
                    Crafted for<br><span class="text-gold">Modern Living</span>
                </h1>
                <p class="text-gray-300 text-lg mb-8 max-w-lg fade-up">Discover furniture that tells your story — handcrafted with precision, delivered across Uganda.</p>
                <div class="flex gap-4 flex-wrap fade-up">
                    <a href="<?= SITE_URL ?>/shop.php" class="btn-gold text-base">
                        <i class="fas fa-store"></i> Shop Now
                    </a>
                    <a href="<?= SITE_URL ?>/shop.php?featured=1" class="border border-white/40 text-white px-6 py-3 rounded-lg hover:bg-white/10 transition-colors text-base font-medium">
                        View Featured
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2 -->
    <div class="hero-slide absolute inset-0">
        <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=1600&q=80" 
             alt="Luxury bedroom" class="w-full h-full object-cover opacity-70">
        <div class="absolute inset-0 bg-gradient-to-r from-dark/90 via-dark/50 to-transparent"></div>
        <div class="absolute inset-0 flex items-center px-8 md:px-20">
            <div class="max-w-2xl">
                <p class="text-gold text-sm font-semibold uppercase tracking-[4px] mb-4">Bedroom Collection</p>
                <h1 class="font-display text-5xl md:text-7xl font-black text-white leading-tight mb-6">
                    Dream in<br><span class="text-gold">Luxury</span>
                </h1>
                <p class="text-gray-300 text-lg mb-8 max-w-lg">Transform your bedroom into a sanctuary with our premium beds and wardrobes.</p>
                <a href="<?= SITE_URL ?>/shop.php?category=bedroom" class="btn-gold text-base">
                    <i class="fas fa-bed"></i> Shop Bedroom
                </a>
            </div>
        </div>
    </div>

    <!-- Slide 3 -->
    <div class="hero-slide absolute inset-0">
        <img src="https://images.unsplash.com/photo-1617806118233-18e1de247200?w=1600&q=80" 
             alt="Dining room" class="w-full h-full object-cover opacity-70">
        <div class="absolute inset-0 bg-gradient-to-r from-dark/90 via-dark/50 to-transparent"></div>
        <div class="absolute inset-0 flex items-center px-8 md:px-20">
            <div class="max-w-2xl">
                <p class="text-gold text-sm font-semibold uppercase tracking-[4px] mb-4">Dining Collection</p>
                <h1 class="font-display text-5xl md:text-7xl font-black text-white leading-tight mb-6">
                    Gather &<br><span class="text-gold">Celebrate</span>
                </h1>
                <p class="text-gray-300 text-lg mb-8 max-w-lg">Beautiful dining sets for the moments that matter most.</p>
                <a href="<?= SITE_URL ?>/shop.php?category=dining-room" class="btn-gold text-base">
                    <i class="fas fa-utensils"></i> Shop Dining
                </a>
            </div>
        </div>
    </div>

    <!-- Slider Controls -->
    <button id="sliderPrev" class="absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-gold text-white w-12 h-12 rounded-full flex items-center justify-center transition-all backdrop-blur-sm">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button id="sliderNext" class="absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-gold text-white w-12 h-12 rounded-full flex items-center justify-center transition-all backdrop-blur-sm">
        <i class="fas fa-chevron-right"></i>
    </button>

    <!-- Dots -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-20">
        <button class="slider-dot h-2 w-6 rounded-full bg-gold transition-all"></button>
        <button class="slider-dot h-2 w-2 rounded-full bg-white/50 transition-all"></button>
        <button class="slider-dot h-2 w-2 rounded-full bg-white/50 transition-all"></button>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 right-8 text-white/50 text-xs rotate-90 tracking-widest animate-bounce">SCROLL</div>
</section>

<!-- ===== TRUST BADGES ===== -->
<section class="bg-white border-y border-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="flex items-center gap-3 justify-center">
            <i class="fas fa-truck text-gold text-2xl"></i>
            <div class="text-left">
                <p class="font-semibold text-sm text-dark">Fast Delivery</p>
                <p class="text-xs text-gray-500">Across Uganda</p>
            </div>
        </div>
        <div class="flex items-center gap-3 justify-center">
            <i class="fas fa-shield-alt text-gold text-2xl"></i>
            <div class="text-left">
                <p class="font-semibold text-sm text-dark">2-Year Warranty</p>
                <p class="text-xs text-gray-500">On all products</p>
            </div>
        </div>
        <div class="flex items-center gap-3 justify-center">
            <i class="fas fa-undo text-gold text-2xl"></i>
            <div class="text-left">
                <p class="font-semibold text-sm text-dark">Easy Returns</p>
                <p class="text-xs text-gray-500">30-day policy</p>
            </div>
        </div>
        <div class="flex items-center gap-3 justify-center">
            <i class="fas fa-headset text-gold text-2xl"></i>
            <div class="text-left">
                <p class="font-semibold text-sm text-dark">24/7 Support</p>
                <p class="text-xs text-gray-500">WhatsApp & call</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== CATEGORIES ===== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center mb-12">
        <h2 class="section-title fade-up">Shop by <span>Category</span></h2>
        <p class="section-subtitle mx-auto mt-3 fade-up">From cosy living rooms to productive home offices</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
        <?php
        $catImages = [
            'living-room' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600',
            'bedroom'     => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600',
            'dining-room' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?w=600',
            'office'      => 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=600',
            'outdoor'     => 'https://images.unsplash.com/photo-1600585152220-90363fe7e115?w=600',
            'kitchen'     => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600',
        ];
        foreach ($categories as $i => $cat):
            $height = ($i === 0 || $i === 3) ? 'h-64 md:h-80' : 'h-52 md:h-64';
        ?>
        <a href="<?= SITE_URL ?>/shop.php?category=<?= $cat['slug'] ?>" 
           class="category-card fade-up <?= $height ?>">
            <img src="<?= $catImages[$cat['slug']] ?? 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600' ?>" 
                 alt="<?= sanitize($cat['name']) ?>">
            <div class="category-info">
                <h3 class="text-white font-display font-bold text-xl"><?= sanitize($cat['name']) ?></h3>
                <p class="text-gold text-sm mt-1">Explore →</p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- ===== FEATURED PRODUCTS ===== -->
<section class="bg-stone-100 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="section-title fade-up">Featured <span>Picks</span></h2>
                <p class="section-subtitle mt-3 fade-up">Handpicked favourites our customers love most</p>
            </div>
            <a href="<?= SITE_URL ?>/shop.php?featured=1" class="hidden md:flex btn-dark text-sm">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($featured as $p): ?>
            <div class="product-card bg-white shadow-sm fade-up" data-product-id="<?= $p['id'] ?>">
                <div class="relative overflow-hidden h-56 bg-gray-100">
                    <img src="<?= getProductImage($p) ?>" alt="<?= sanitize($p['name']) ?>" 
                         class="product-img w-full h-full object-cover">
                    <!-- Badges -->
                    <div class="absolute top-3 left-3 flex flex-col gap-1">
                        <?php if ($p['discount_price']): ?>
                            <span class="badge-sale">Sale</span>
                        <?php endif; ?>
                        <?php if ($p['new_arrival']): ?>
                            <span class="badge-new">New</span>
                        <?php endif; ?>
                    </div>
                    <!-- Quick Actions -->
                    <div class="quick-actions absolute bottom-3 right-3 flex flex-col gap-2">
                        <button onclick="toggleWishlist(<?= $p['id'] ?>, this)" 
                                class="bg-white w-9 h-9 rounded-full flex items-center justify-center shadow-md hover:bg-red-50 transition-colors">
                            <i class="far fa-heart text-gray-500 hover:text-red-500"></i>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-xs text-gray-400 uppercase tracking-widest mb-1">Kasozi Home</p>
                    <h3 class="font-semibold text-dark mb-2 leading-tight"><?= sanitize($p['name']) ?></h3>
                    <?php if ($p['avg_rating']): ?>
                    <div class="flex items-center gap-1 mb-2">
                        <div class="stars text-sm"><?= str_repeat('★', round($p['avg_rating'])) . str_repeat('☆', 5 - round($p['avg_rating'])) ?></div>
                        <span class="text-xs text-gray-400">(<?= round($p['avg_rating'], 1) ?>)</span>
                    </div>
                    <?php endif; ?>
                    <div class="flex items-center justify-between">
                        <div>
                            <?php if ($p['discount_price']): ?>
                                <span class="text-gold font-bold"><?= formatPrice($p['discount_price']) ?></span>
                                <span class="text-gray-400 text-xs line-through ml-1"><?= formatPrice($p['price']) ?></span>
                            <?php else: ?>
                                <span class="text-dark font-bold"><?= formatPrice($p['price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <a href="<?= SITE_URL ?>/product.php?slug=<?= $p['slug'] ?>" 
                           class="text-gold text-sm font-semibold hover:underline">View →</a>
                    </div>
                    <button onclick="addToCart(<?= $p['id'] ?>)" 
                            class="add-to-cart-btn w-full mt-3 bg-dark text-white py-2 rounded-lg text-sm font-medium hover:bg-dark-mid transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-shopping-bag"></i> Add to Cart
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-8 md:hidden">
            <a href="<?= SITE_URL ?>/shop.php?featured=1" class="btn-dark">View All Featured</a>
        </div>
    </div>
</section>

<!-- ===== BANNER CTA ===== -->
<section class="relative py-24 overflow-hidden">
    <img src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=1600&q=80" 
         alt="Custom furniture" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-dark/75"></div>
    <div class="relative max-w-4xl mx-auto px-4 text-center">
        <p class="text-gold text-sm uppercase tracking-[4px] mb-4 fade-up">Bespoke Service</p>
        <h2 class="font-display text-4xl md:text-6xl font-black text-white mb-6 fade-up">
            Can't Find What You're<br><span class="text-gold">Looking For?</span>
        </h2>
        <p class="text-gray-300 text-lg mb-8 max-w-2xl mx-auto fade-up">
            We craft custom furniture to your exact specifications. Tell us your vision and we'll bring it to life.
        </p>
        <a href="<?= SITE_URL ?>/contact.php#custom" class="btn-gold text-base fade-up">
            <i class="fas fa-pencil-ruler"></i> Request Custom Order
        </a>
    </div>
</section>

<!-- ===== NEW ARRIVALS ===== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex justify-between items-end mb-12">
        <div>
            <h2 class="section-title fade-up">New <span>Arrivals</span></h2>
            <p class="section-subtitle mt-3 fade-up">Fresh styles just landed in our showroom</p>
        </div>
        <a href="<?= SITE_URL ?>/shop.php?new=1" class="hidden md:flex btn-gold text-sm">
            Shop New <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <?php foreach ($newArrivals as $p): ?>
        <a href="<?= SITE_URL ?>/product.php?slug=<?= $p['slug'] ?>" 
           class="group fade-up text-center">
            <div class="overflow-hidden rounded-2xl bg-gray-100 mb-3 aspect-square">
                <img src="<?= getProductImage($p) ?>" alt="<?= sanitize($p['name']) ?>"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>
            <h4 class="text-sm font-semibold text-dark group-hover:text-gold transition-colors line-clamp-2"><?= sanitize($p['name']) ?></h4>
            <p class="text-gold text-sm font-bold mt-1"><?= formatPrice($p['discount_price'] ?: $p['price']) ?></p>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="bg-dark py-20">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h2 class="section-title text-white mb-2 fade-up">What Our <span>Customers Say</span></h2>
        <p class="text-gray-400 mb-12 fade-up">Trusted by 2,000+ families across Uganda</p>
        <div class="grid md:grid-cols-3 gap-8">
            <?php
            $testimonials = [
                ['name'=>'Sarah K.','location'=>'Kampala','text'=>'The Milano sofa exceeded my expectations. Delivery was on time and the quality is superb!','rating'=>5],
                ['name'=>'David O.','location'=>'Entebbe','text'=>'Ordered the King Bed and wardrobe set. The craftsmanship is exceptional. Truly premium furniture.','rating'=>5],
                ['name'=>'Grace M.','location'=>'Jinja','text'=>'Custom order was handled professionally. They built my dining table exactly as I specified. Highly recommend!','rating'=>5],
            ];
            foreach ($testimonials as $t): ?>
            <div class="bg-dark-mid rounded-2xl p-8 text-left fade-up">
                <div class="stars text-lg mb-4"><?= str_repeat('★', $t['rating']) ?></div>
                <p class="text-gray-300 mb-6 italic">"<?= $t['text'] ?>"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gold/20 flex items-center justify-center text-gold font-bold">
                        <?= $t['name'][0] ?>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-sm"><?= $t['name'] ?></p>
                        <p class="text-gray-500 text-xs"><?= $t['location'] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== NEWSLETTER ===== -->
<section class="bg-gold/10 py-16 border-y border-gold/20">
    <div class="max-w-2xl mx-auto text-center px-4">
        <h2 class="font-display text-3xl font-bold text-dark mb-3 fade-up">Stay in the Loop</h2>
        <p class="text-gray-500 mb-8 fade-up">Get exclusive deals, new arrivals and style inspiration delivered to your inbox.</p>
        <form class="flex gap-3 max-w-md mx-auto fade-up" onsubmit="event.preventDefault(); showToast('Thank you for subscribing! 🎉', 'success')">
            <input type="email" placeholder="Enter your email" required
                   class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-gold/50 focus:border-gold outline-none text-sm">
            <button type="submit" class="btn-gold whitespace-nowrap">Subscribe</button>
        </form>
    </div>
</section>

<?php include __DIR__ . '/views/partials/footer.php'; ?>
