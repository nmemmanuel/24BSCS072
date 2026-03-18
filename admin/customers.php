<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();
$users = $db->query("SELECT u.*, COUNT(o.id) as order_count, SUM(o.total) as total_spent FROM users u LEFT JOIN orders o ON o.user_id=u.id WHERE u.role='customer' GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
$pageTitle = 'Customers – Admin';
include __DIR__ . '/views/admin_header.php';
?>
<div class="p-6 lg:p-8">
    <h1 class="font-display text-2xl font-black text-dark mb-6">Customers (<?= count($users) ?>)</h1>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full"><thead><tr class="text-xs text-gray-400 uppercase tracking-wide bg-stone-50 border-b">
                <th class="text-left px-5 py-3">Name</th><th class="text-left px-5 py-3">Email</th><th class="text-left px-5 py-3">Phone</th><th class="text-left px-5 py-3">Orders</th><th class="text-left px-5 py-3">Spent</th><th class="text-left px-5 py-3">Joined</th>
            </tr></thead><tbody>
            <?php foreach($users as $u): ?>
            <tr class="border-b border-gray-50 hover:bg-stone-50">
                <td class="px-5 py-3"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-gold/20 flex items-center justify-center text-gold font-bold text-sm"><?= $u['name'][0] ?></div><span class="font-semibold text-dark text-sm"><?= sanitize($u['name']) ?></span></div></td>
                <td class="px-5 py-3 text-sm text-gray-500"><?= sanitize($u['email']) ?></td>
                <td class="px-5 py-3 text-sm text-gray-500"><?= sanitize($u['phone']??'-') ?></td>
                <td class="px-5 py-3 text-sm font-semibold"><?= $u['order_count'] ?></td>
                <td class="px-5 py-3 text-sm font-bold text-gold"><?= formatPrice($u['total_spent']??0) ?></td>
                <td class="px-5 py-3 text-xs text-gray-400"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/admin_footer.php'; ?>
