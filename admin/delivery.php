<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $district = sanitize($_POST['district']);
    $fee      = (float)$_POST['fee'];
    $days     = (int)$_POST['days'];
    $zone     = sanitize($_POST['zone_name']??'');
    if (isset($_POST['zone_id']) && is_numeric($_POST['zone_id'])) {
        $db->prepare("UPDATE delivery_zones SET district=?,zone_name=?,fee=?,estimated_days=? WHERE id=?")->execute([$district,$zone,$fee,$days,(int)$_POST['zone_id']]);
        setFlash('success','Zone updated.');
    } else {
        $db->prepare("INSERT INTO delivery_zones (district,zone_name,fee,estimated_days) VALUES (?,?,?,?)")->execute([$district,$zone,$fee,$days]);
        setFlash('success','Zone added.');
    }
    redirect('/admin/delivery.php');
}
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM delivery_zones WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Deleted.'); redirect('/admin/delivery.php');
}
$zones = $db->query("SELECT * FROM delivery_zones ORDER BY district")->fetchAll();
$pageTitle = 'Delivery Zones – Admin';
include __DIR__ . '/views/admin_header.php';
?>
<div class="p-6 lg:p-8">
    <h1 class="font-display text-2xl font-black text-dark mb-6">Delivery Zones</h1>
    <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-semibold text-dark mb-4">Add / Edit Zone</h2>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">District *</label><input type="text" name="district" required placeholder="e.g. Kampala Central" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
                <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Zone Name / Notes</label><input type="text" name="zone_name" placeholder="e.g. Includes Nakasero, Kololo" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Fee (UGX) *</label><input type="number" name="fee" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
                    <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Est. Days *</label><input type="number" name="days" required min="1" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
                </div>
                <button type="submit" class="btn-gold text-sm"><i class="fas fa-plus"></i> Add Zone</button>
            </form>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full"><thead><tr class="text-xs text-gray-400 uppercase tracking-wide bg-stone-50 border-b"><th class="text-left px-4 py-3">District</th><th class="text-left px-4 py-3">Fee</th><th class="text-left px-4 py-3">Days</th><th class="px-4 py-3">Del</th></tr></thead>
            <tbody>
            <?php foreach($zones as $z): ?>
            <tr class="border-b border-gray-50 hover:bg-stone-50">
                <td class="px-4 py-2.5 text-sm font-semibold text-dark"><?= sanitize($z['district']) ?></td>
                <td class="px-4 py-2.5 text-sm text-gold font-bold"><?= formatPrice($z['fee']) ?></td>
                <td class="px-4 py-2.5 text-sm text-gray-500"><?= $z['estimated_days'] ?> day(s)</td>
                <td class="px-4 py-2.5 text-center"><a href="?delete=<?= $z['id'] ?>" onclick="return confirm('Delete?')" class="text-red-400 hover:text-red-600 text-sm"><i class="fas fa-trash"></i></a></td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/admin_footer.php'; ?>
