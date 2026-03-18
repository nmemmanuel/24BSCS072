<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();

// Update order status
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
    verify_csrf();
    $oid    = (int)$_POST['order_id'];
    $status = sanitize($_POST['order_status']);
    $db->prepare("UPDATE orders SET order_status=? WHERE id=?")->execute([$status,$oid]);
    // Email customer
    $ord = $db->prepare("SELECT o.*,COALESCE(u.email,o.guest_email) as email, COALESCE(u.name,o.guest_name) as cname FROM orders o LEFT JOIN users u ON o.user_id=u.id WHERE o.id=?");
    $ord->execute([$oid]);
    $ord = $ord->fetch();
    if ($ord['email']) {
        $body = "<h2>Order Update – {$ord['order_number']}</h2><p>Hi {$ord['cname']}, your order status has been updated to: <strong>".ucfirst($status)."</strong></p><p>Questions? WhatsApp: +256700000000</p>";
        sendEmail($ord['email'], "Order Update – {$ord['order_number']}", $body);
    }
    setFlash('success','Order status updated and customer notified.');
    redirect('/admin/orders.php');
}

$view = null;
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $view = $db->prepare("SELECT o.*,COALESCE(u.name,o.guest_name) as customer_name,COALESCE(u.email,o.guest_email) as customer_email FROM orders o LEFT JOIN users u ON o.user_id=u.id WHERE o.id=?");
    $view->execute([(int)$_GET['view']]);
    $view = $view->fetch();
    if ($view) {
        $viewItems = $db->prepare("SELECT * FROM order_items WHERE order_id=?");
        $viewItems->execute([$view['id']]);
        $viewItems = $viewItems->fetchAll();
    }
}

$orders = $db->query("SELECT o.*,COALESCE(u.name,o.guest_name) as customer_name FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC")->fetchAll();
$pageTitle = 'Manage Orders – Admin';
include __DIR__ . '/views/admin_header.php';
?>
<div class="p-6 lg:p-8">
    <h1 class="font-display text-2xl font-black text-dark mb-6">Orders</h1>

    <?php if($view): ?>
    <!-- Order Detail View -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="font-bold text-dark text-xl"><?= sanitize($view['order_number']) ?></h2>
                <p class="text-gray-400 text-sm"><?= date('M j, Y g:i A', strtotime($view['created_at'])) ?></p>
            </div>
            <a href="<?= SITE_URL ?>/admin/orders.php" class="text-sm text-gold hover:underline">← Back</a>
        </div>
        <div class="grid md:grid-cols-3 gap-6 mb-6">
            <div class="bg-stone-50 rounded-xl p-4">
                <h3 class="text-xs text-gray-400 uppercase tracking-wide mb-2">Customer</h3>
                <p class="font-semibold text-dark"><?= sanitize($view['customer_name']) ?></p>
                <p class="text-sm text-gray-500"><?= sanitize($view['customer_email']??'') ?></p>
                <p class="text-sm text-gray-500"><?= sanitize($view['guest_phone']??'') ?></p>
            </div>
            <div class="bg-stone-50 rounded-xl p-4">
                <h3 class="text-xs text-gray-400 uppercase tracking-wide mb-2">Delivery</h3>
                <p class="font-semibold text-dark"><?= sanitize($view['district']) ?></p>
                <p class="text-sm text-gray-500"><?= sanitize($view['delivery_address']) ?></p>
                <p class="text-sm text-gray-500">Fee: <?= formatPrice($view['delivery_fee']) ?></p>
            </div>
            <div class="bg-stone-50 rounded-xl p-4">
                <h3 class="text-xs text-gray-400 uppercase tracking-wide mb-2">Payment</h3>
                <p class="font-bold text-gold text-xl"><?= formatPrice($view['total']) ?></p>
                <p class="text-sm capitalize"><?= $view['payment_status'] ?></p>
                <p class="text-xs text-gray-400 mt-1">Ref: <?= sanitize($view['flutterwave_ref']??'-') ?></p>
            </div>
        </div>
        <!-- Items -->
        <h3 class="font-semibold text-dark mb-3">Items</h3>
        <div class="space-y-2 mb-6">
            <?php foreach($viewItems as $item): ?>
            <div class="flex justify-between items-center bg-stone-50 rounded-xl px-4 py-3">
                <div><p class="font-semibold text-dark text-sm"><?= sanitize($item['product_name']) ?></p><p class="text-xs text-gray-400"><?= sanitize($item['variant_info']??'') ?></p></div>
                <div class="text-right"><p class="text-xs text-gray-400">Qty: <?= $item['quantity'] ?></p><p class="font-bold text-gold"><?= formatPrice($item['subtotal']) ?></p></div>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Update Status Form -->
        <form method="POST" class="flex items-center gap-4 flex-wrap">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="update_status" value="1">
            <input type="hidden" name="order_id" value="<?= $view['id'] ?>">
            <select name="order_status" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $view['order_status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-gold text-sm"><i class="fas fa-sync"></i> Update Status & Notify</button>
        </form>
    </div>
    <?php endif; ?>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="text-xs text-gray-400 uppercase tracking-wide bg-stone-50 border-b border-gray-100">
                    <th class="text-left px-5 py-3">Order #</th>
                    <th class="text-left px-5 py-3">Customer</th>
                    <th class="text-left px-5 py-3">District</th>
                    <th class="text-left px-5 py-3">Total</th>
                    <th class="text-left px-5 py-3">Payment</th>
                    <th class="text-left px-5 py-3">Status</th>
                    <th class="text-left px-5 py-3">Date</th>
                    <th class="px-5 py-3">Actions</th>
                </tr></thead>
                <tbody>
                <?php foreach($orders as $o): ?>
                <tr class="border-b border-gray-50 hover:bg-stone-50 transition-colors">
                    <td class="px-5 py-3 text-sm font-semibold text-dark"><?= sanitize($o['order_number']) ?></td>
                    <td class="px-5 py-3 text-sm text-gray-600"><?= sanitize($o['customer_name']??'Guest') ?></td>
                    <td class="px-5 py-3 text-sm text-gray-500"><?= sanitize($o['district']) ?></td>
                    <td class="px-5 py-3 text-sm font-bold text-gold"><?= formatPrice($o['total']) ?></td>
                    <td class="px-5 py-3"><span class="status-badge status-<?= $o['payment_status'] ?>"><?= $o['payment_status'] ?></span></td>
                    <td class="px-5 py-3"><span class="status-badge status-<?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span></td>
                    <td class="px-5 py-3 text-xs text-gray-400"><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
                    <td class="px-5 py-3 text-center"><a href="?view=<?= $o['id'] ?>" class="text-gold text-sm hover:underline">View</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/admin_footer.php'; ?>
