<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Us – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>
<section class="relative py-24 overflow-hidden">
    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=1600&q=80" class="absolute inset-0 w-full h-full object-cover opacity-50">
    <div class="absolute inset-0 bg-white/80"></div>
    <div class="relative max-w-4xl mx-auto px-4 text-center">
        <p class="text-gold text-sm uppercase tracking-[4px] mb-3">Our Story</p>
        <h1 class="font-display text-5xl font-black text-dark mb-6">Built on a Passion<br>for <span class="text-gold">Beautiful Homes</span></h1>
        <p class="text-gray-600 text-lg leading-relaxed max-w-2xl mx-auto">Founded in 2018, Kasozi Home Furniture was born from a simple belief: every Ugandan home deserves world-class furniture without flying abroad. We blend local craftsmanship with global design sensibilities to create pieces that last a lifetime.<br><br><span class="text-gold"><i><b>"WORK FOR MONEY DESIGN FOR LOVE"</b></i></p>
    </div>
</section>
<section class="max-w-6xl mx-auto px-4 py-20">
    <div class="grid md:grid-cols-3 gap-8 text-center">
        <?php foreach([['2,000+','Happy Customers'],['6','Years of Craft'],['33+','Expert Craftsmen']] as [$n,$l]): ?>
        <div class="fade-up">
            <div class="font-display text-6xl font-black text-gold mb-2"><?= $n ?></div>
            <div class="text-gray-500"><?= $l ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<section class="bg-stone-50 py-20">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-up">
                <h2 class="section-title mb-6">Why Choose <span>Kasozi Home?</span></h2>
                <?php foreach(['Locally made with sustainably sourced African timber','Every piece covered by a 2-year structural warranty','Free design consultations at our Kampala showroom','Delivery across all major Ugandan districts','Custom orders crafted to your exact specifications'] as $point): ?>
                <div class="flex items-start gap-3 mb-4">
                    <div class="w-6 h-6 bg-gold rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fas fa-check text-white text-xs"></i>
                    </div>
                    <p class="text-gray-600"><?= $point ?></p>
                </div>
                <?php endforeach; ?>
                <a href="<?= SITE_URL ?>/contact.php" class="btn-gold mt-6">Get in Touch</a>
            </div>
            <div class="fade-up">
                <img src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=800&q=80" class="rounded-3xl shadow-xl w-full object-cover h-96">
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
