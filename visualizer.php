<?php
require_once __DIR__ . '/includes/functions.php';
$db = getDB();
$products = $db->query("SELECT p.name, p.slug, pi.image_path FROM products p LEFT JOIN product_images pi ON pi.product_id=p.id AND pi.is_primary=1 WHERE p.status='active' LIMIT 20")->fetchAll();
$pageTitle = 'Room Visualizer – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>
<div class="max-w-5xl mx-auto px-4 py-12">
    <div class="text-center mb-10">
        <h1 class="section-title mb-3">Room <span>Visualizer</span></h1>
        <p class="section-subtitle mx-auto">Upload a photo of your room and drag furniture onto it to see how it looks!</p>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-semibold text-dark mb-3 text-sm">1. Upload Your Room</h3>
                <label class="block w-full border-2 border-dashed border-gray-200 rounded-xl p-6 text-center cursor-pointer hover:border-gold transition-colors">
                    <i class="fas fa-camera text-3xl text-gray-300 mb-2 block"></i>
                    <span class="text-sm text-gray-400">Click to upload room photo</span>
                    <input type="file" id="roomUpload" accept="image/*" class="hidden">
                </label>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-semibold text-dark mb-3 text-sm">2. Choose Furniture</h3>
                <select id="furnitureSelect" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                    <option value="">-- Select product --</option>
                    <?php foreach($products as $p): ?>
                    <option value="<?= getProductImage($p) ?>"><?= sanitize($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-2">
                <h3 class="font-semibold text-dark mb-3 text-sm">3. Actions</h3>
                <button id="downloadViz" class="btn-gold w-full justify-center text-sm"><i class="fas fa-download"></i> Download Image</button>
                <button onclick="document.getElementById('visualizerCanvas').getContext('2d').clearRect(0,0,700,450)" class="btn-dark w-full justify-center text-sm"><i class="fas fa-trash"></i> Clear Canvas</button>
            </div>
        </div>
        <div class="md:col-span-2">
            <canvas id="visualizerCanvas" width="700" height="450" class="w-full bg-stone-100 rounded-2xl border-2 border-dashed border-gray-200"></canvas>
            <p class="text-xs text-gray-400 text-center mt-2"><i class="fas fa-info-circle"></i> Drag the furniture image to position it in your room</p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
