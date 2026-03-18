<?php
// dashboard.php  – Customer dashboard
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$db  = getDB();
$uid = $_SESSION['user_id'];

$user = $db->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$uid]);
$user = $user->fetch();

$orders = $db->prepare("
    SELECT o.*, COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON oi.order_id = o.id
    WHERE o.user_id = ?
    GROUP BY o.id
    ORDER BY o.created_at DESC
");
$orders->execute([$uid]);
$orders = $orders->fetchAll();

$wlCount = $db->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
$wlCount->execute([$uid]);
$wlCount = $wlCount->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    verify_csrf();
    $db->prepare("UPDATE users SET name=?, phone=?, address=?, district=? WHERE id=?")
       ->execute([sanitize($_POST['name']), sanitize($_POST['phone']), sanitize($_POST['address']), sanitize($_POST['district']), $uid]);
    $_SESSION['user_name'] = sanitize($_POST['name']);
    setFlash('success', 'Profile updated.');
    redirect('/dashboard.php');
}

$pageTitle = 'My Account – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';

$statusColors = ['pending'=>'status-pending','processing'=>'status-processing','shipped'=>'status-shipped','delivered'=>'status-delivered','cancelled'=>'status-cancelled'];
$statusIcons  = ['pending'=>'fa-clock','processing'=>'fa-cog','shipped'=>'fa-truck','delivered'=>'fa-check-circle','cancelled'=>'fa-times-circle'];
?>
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="font-display text-3xl font-black text-dark">My <span class="text-gold">Account</span></h1>
            <p class="text-gray-500 mt-1">Welcome back, <strong><?= sanitize($user['name']) ?></strong></p>
        </div>
        <a href="<?= SITE_URL ?>/shop.php" class="btn-gold text-sm hidden md:flex"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        <?php
        $delivered  = count(array_filter($orders, fn($o) => $o['order_status']==='delivered'));
        $inProgress = count(array_filter($orders, fn($o) => in_array($o['order_status'],['pending','processing','shipped'])));
        $stats = [['Total Orders',count($orders)],['Delivered',$delivered],['In Progress',$inProgress],['Wishlisted',$wlCount]];
        foreach ($stats as [$label,$val]): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
            <div class="text-3xl font-black text-gold mb-1"><?= $val ?></div>
            <div class="text-xs text-gray-400 uppercase tracking-wide"><?= $label ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Orders -->
        <div class="lg:col-span-2">
            <h2 class="font-semibold text-dark text-lg mb-4">Order History</h2>
            <?php if (empty($orders)): ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
                <i class="fas fa-box-open text-5xl text-gray-200 mb-4 block"></i>
                <p class="text-gray-400">No orders yet.</p>
                <a href="<?= SITE_URL ?>/shop.php" class="btn-gold mt-4 text-sm">Start Shopping</a>
            </div>
            <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($orders as $o):
                    $steps = ['pending','processing','shipped','delivered'];
                    $step  = array_search($o['order_status'], $steps);
                    if ($step === false) $step = -1;
                ?>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="font-bold text-dark text-sm"><?= sanitize($o['order_number']) ?></p>
                            <p class="text-xs text-gray-400"><?= date('M j, Y', strtotime($o['created_at'])) ?></p>
                        </div>
                        <span class="status-badge <?= $statusColors[$o['order_status']] ?? '' ?>">
                            <i class="fas <?= $statusIcons[$o['order_status']] ?? 'fa-circle' ?> text-xs"></i>
                            <?= ucfirst($o['order_status']) ?>
                        </span>
                    </div>
                    <?php if ($o['order_status'] !== 'cancelled'): ?>
                    <div class="flex items-center gap-1 mb-1">
                        <?php foreach ($steps as $i => $s): ?>
                        <div class="flex-1 h-1.5 rounded-full <?= $i <= $step ? 'bg-gold' : 'bg-gray-200' ?>"></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex justify-between text-xs text-gray-400 mb-3">
                        <span>Ordered</span><span>Processing</span><span>Shipped</span><span>Delivered</span>
                    </div>
                    <?php endif; ?>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500"><?= $o['item_count'] ?> item(s) · <?= sanitize($o['district']) ?></span>
                        <span class="font-bold text-gold"><?= formatPrice($o['total']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Profile -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-semibold text-dark mb-5">My Profile</h2>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="update_profile" value="1">
                    <?php foreach (['name'=>'Full Name','phone'=>'Phone','district'=>'District'] as $f => $l): ?>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1 block"><?= $l ?></label>
                        <input type="text" name="<?= $f ?>" value="<?= sanitize($user[$f] ?? '') ?>" required
                               class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                    </div>
                    <?php endforeach; ?>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1 block">Address</label>
                        <textarea name="address" rows="2" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-gold/30 outline-none resize-none"><?= sanitize($user['address'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn-dark w-full justify-center text-sm">Save Changes</button>
                </form>
            </div>
            <div class="bg-dark rounded-2xl p-5">
                <h3 class="text-white font-semibold mb-3 text-sm">Need Help?</h3>
                <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hi+Kasozi+Furniture!"
                   class="flex items-center gap-3 bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-xl transition-colors text-sm font-medium mb-2">
                    <i class="fab fa-whatsapp text-lg"></i> Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
