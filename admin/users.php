<?php
// admin/users.php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();
$users = $db->query("SELECT u.*, COUNT(o.id) as order_count, SUM(o.total) as total_spent FROM users u LEFT JOIN orders o ON o.user_id=u.id WHERE u.role='customer' GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
$pageTitle='Customers – Admin';
include __DIR__ . '/views/layout.php';
?>
<h2 class="text-lg font-semibold mb-6">Customers (<?= count($users) ?>)</h2>
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm"><thead class="bg-stone-50 border-b"><tr class="text-left text-xs text-gray-400 uppercase tracking-wider">
            <th class="px-4 py-3">Customer</th><th class="px-4 py-3">Phone</th><th class="px-4 py-3">Location</th><th class="px-4 py-3">Orders</th><th class="px-4 py-3">Total Spent</th><th class="px-4 py-3">Joined</th>
        </tr></thead><tbody class="divide-y divide-gray-50">
            <?php foreach ($users as $u): ?>
            <tr class="hover:bg-stone-50">
                <td class="px-4 py-3"><p class="font-semibold"><?= sanitize($u['name']) ?></p><p class="text-xs text-gray-400"><?= sanitize($u['email']) ?></p></td>
                <td class="px-4 py-3 text-gray-500"><?= sanitize($u['phone']??'—') ?></td>
                <td class="px-4 py-3 text-gray-500"><?= sanitize($u['district']??'—') ?></td>
                <td class="px-4 py-3"><span class="bg-gold/10 text-gold font-bold text-xs px-2 py-1 rounded-full"><?= $u['order_count'] ?></span></td>
                <td class="px-4 py-3 font-semibold"><?= $u['total_spent'] ? formatPrice($u['total_spent']) : '—' ?></td>
                <td class="px-4 py-3 text-xs text-gray-400"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/views/layout_end.php'; ?>
