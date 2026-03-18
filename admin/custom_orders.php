<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();
if (isset($_POST['update_co'])) {
    verify_csrf();
    $db->prepare("UPDATE custom_orders SET status=?,admin_notes=? WHERE id=?")->execute([sanitize($_POST['status']),sanitize($_POST['admin_notes']),(int)$_POST['co_id']]);
    setFlash('success','Updated.'); redirect('/admin/custom_orders.php');
}
$cos = $db->query("SELECT co.*,p.name as product_name FROM custom_orders co LEFT JOIN products p ON co.product_id=p.id ORDER BY co.created_at DESC")->fetchAll();
$pageTitle = 'Custom Orders – Admin';
include __DIR__ . '/views/admin_header.php';
?>
<div class="p-6 lg:p-8">
    <h1 class="font-display text-2xl font-black text-dark mb-6">Custom Order Requests</h1>
    <div class="space-y-4">
        <?php foreach($cos as $co): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="font-bold text-dark"><?= sanitize($co['name']) ?></h3>
                    <p class="text-sm text-gray-500"><?= sanitize($co['email']) ?> · <?= sanitize($co['phone']??'') ?></p>
                    <?php if($co['product_name']): ?><p class="text-xs text-gold mt-1">Re: <?= sanitize($co['product_name']) ?></p><?php endif; ?>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700"><?= ucfirst($co['status']) ?></span>
            </div>
            <div class="bg-stone-50 rounded-xl p-4 mb-4">
                <p class="text-sm text-gray-600 whitespace-pre-wrap"><?= sanitize($co['specifications']) ?></p>
                <?php if($co['budget_range']): ?><p class="text-xs text-gray-400 mt-2">Budget: <?= sanitize($co['budget_range']) ?></p><?php endif; ?>
            </div>
            <form method="POST" class="flex gap-3 items-start flex-wrap">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="update_co" value="1">
                <input type="hidden" name="co_id" value="<?= $co['id'] ?>">
                <select name="status" class="border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-gold/30">
                    <?php foreach(['pending','reviewed','quoted','confirmed','completed'] as $s): ?>
                    <option value="<?= $s ?>" <?= $co['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="admin_notes" value="<?= sanitize($co['admin_notes']??'') ?>" placeholder="Admin notes..." class="flex-1 border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-gold/30">
                <button type="submit" class="btn-gold text-sm">Update</button>
                <a href="https://wa.me/<?= $co['phone'] ?>" target="_blank" class="bg-green-600 text-white px-3 py-2 rounded-xl text-sm hover:bg-green-700 transition-colors"><i class="fab fa-whatsapp"></i></a>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include __DIR__ . '/views/admin_footer.php'; ?>
