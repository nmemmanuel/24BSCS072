<?php
// 404.php
require_once __DIR__ . '/includes/functions.php';
http_response_code(404);
$pageTitle = '404 – Page Not Found';
include __DIR__ . '/views/partials/header.php';
?>
<div class="min-h-screen flex items-center justify-center bg-stone-50 px-4">
    <div class="text-center">
        <h1 class="font-display text-[120px] font-black text-gold leading-none">404</h1>
        <h2 class="font-display text-2xl font-bold text-dark mb-3">Page Not Found</h2>
        <p class="text-gray-500 mb-8">The page you're looking for doesn't exist or has been moved.</p>
        <div class="flex gap-4 justify-center">
            <a href="<?= SITE_URL ?>/" class="btn-gold">Go Home</a>
            <a href="<?= SITE_URL ?>/shop.php" class="btn-dark">Shop All</a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
