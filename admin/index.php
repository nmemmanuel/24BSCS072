<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();

$stats = [
    'total_orders'   => $db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'total_revenue'  => $db->query("SELECT SUM(total) FROM orders WHERE payment_status='paid'")->fetchColumn(),
    'total_products' => $db->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'total_users'    => $db->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn(),
    'pending_orders' => $db->query("SELECT COUNT(*) FROM orders WHERE order_status='pending'")->fetchColumn(),
    'custom_requests'=> $db->query("SELECT COUNT(*) FROM custom_orders WHERE status='pending'")->fetchColumn(),
];

$recent_orders = $db->query("SELECT o.*,COALESCE(u.name,o.guest_name) as customer_name FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT 8")->fetchAll();
$top_products  = $db->query("SELECT p.name, SUM(oi.quantity) as sold, SUM(oi.subtotal) as revenue FROM order_items oi JOIN products p ON oi.product_id=p.id GROUP BY p.id ORDER BY sold DESC LIMIT 5")->fetchAll();
$pageTitle = 'Admin Dashboard – ' . SITE_NAME;
include __DIR__ . '/views/admin_header.php';
?>
<div class="p-6 lg:p-8">
    <div class="mb-8">
        <h1 class="font-display text-3xl font-black text-dark">Dashboard</h1>
        <p class="text-gray-400 mt-1">Welcome back, <?= sanitize($_SESSION['user_name']) ?></p>
    </div>
    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
        <?php
        $cards = [
            ['Total Orders',    $stats['total_orders'],    'fa-shopping-cart','bg-blue-50 text-blue-600'],
            ['Revenue',         CURRENCY_SYMBOL.' '.number_format($stats['total_revenue'],0), 'fa-money-bill','bg-green-50 text-green-600'],
            ['Products',        $stats['total_products'],  'fa-couch',        'bg-purple-50 text-purple-600'],
            ['Customers',       $stats['total_users'],     'fa-users',        'bg-yellow-50 text-yellow-600'],
            ['Pending Orders',  $stats['pending_orders'],  'fa-clock',        'bg-orange-50 text-orange-600'],
            ['Custom Requests', $stats['custom_requests'], 'fa-pencil-ruler', 'bg-pink-50 text-pink-600'],
        ];
        foreach ($cards as [$label,$val,$icon,$cls]): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-9 h-9 rounded-xl <?= explode(' ',$cls)[0] ?> flex items-center justify-center">
                    <i class="fas <?= $icon ?> <?= explode(' ',$cls)[1] ?>"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-dark"><?= $val ?: '0' ?></div>
            <div class="text-xs text-gray-400 mt-1"><?= $label ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Recent Orders -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h2 class="font-semibold text-dark">Recent Orders</h2>
                <a href="<?= SITE_URL ?>/admin/orders.php" class="text-gold text-sm hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead><tr class="text-xs text-gray-400 uppercase tracking-wide border-b border-gray-50">
                        <th class="text-left px-5 py-3">Order</th>
                        <th class="text-left px-5 py-3">Customer</th>
                        <th class="text-left px-5 py-3">Total</th>
                        <th class="text-left px-5 py-3">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr></thead>
                    <tbody>
                    <?php foreach($recent_orders as $o): ?>
                    <tr class="border-b border-gray-50 hover:bg-stone-50 transition-colors">
                        <td class="px-5 py-3 text-sm font-semibold text-dark"><?= sanitize($o['order_number']) ?></td>
                        <td class="px-5 py-3 text-sm text-gray-600"><?= sanitize($o['customer_name'] ?? 'Guest') ?></td>
                        <td class="px-5 py-3 text-sm font-semibold text-gold"><?= formatPrice($o['total']) ?></td>
                        <td class="px-5 py-3"><span class="status-badge status-<?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span></td>
                        <td class="px-5 py-3"><a href="<?= SITE_URL ?>/admin/orders.php?view=<?= $o['id'] ?>" class="text-gold text-xs hover:underline">View</a></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Top Products -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="p-5 border-b border-gray-100">
                <h2 class="font-semibold text-dark">Top Products</h2>
            </div>
            <div class="p-5 space-y-4">
                <?php foreach($top_products as $i => $p): ?>
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-stone-100 text-xs font-bold text-gray-500 flex items-center justify-center"><?= $i+1 ?></span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-dark truncate"><?= sanitize($p['name']) ?></p>
                        <p class="text-xs text-gray-400"><?= $p['sold'] ?> sold</p>
                    </div>
                    <p class="text-xs font-bold text-gold"><?= formatPrice($p['revenue']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/admin_footer.php'; ?>
