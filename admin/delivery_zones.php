<?php
// admin/delivery_zones.php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM delivery_zones WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Zone deleted.'); redirect('/admin/delivery_zones.php');
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $id = (int)($_POST['id']??0);
    $district = sanitize($_POST['district']); $zone_name = sanitize($_POST['zone_name']);
    $fee = (float)$_POST['fee']; $days = (int)$_POST['estimated_days'];
    if ($id) {
        $db->prepare("UPDATE delivery_zones SET district=?,zone_name=?,fee=?,estimated_days=? WHERE id=?")->execute([$district,$zone_name,$fee,$days,$id]);
        setFlash('success','Zone updated.');
    } else {
        $db->prepare("INSERT INTO delivery_zones(district,zone_name,fee,estimated_days) VALUES(?,?,?,?)")->execute([$district,$zone_name,$fee,$days]);
        setFlash('success','Zone added!');
    }
    redirect('/admin/delivery_zones.php');
}
$editZone = null;
if (isset($_GET['edit'])) { $s=$db->prepare("SELECT * FROM delivery_zones WHERE id=?"); $s->execute([(int)$_GET['edit']]); $editZone=$s->fetch(); }
$zones = $db->query("SELECT * FROM delivery_zones ORDER BY district")->fetchAll();
$pageTitle='Delivery Zones – Admin';
include __DIR__ . '/views/layout.php';
?>
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold">Delivery Zones (<?= count($zones) ?>)</h2>
    <button onclick="document.getElementById('zoneModal').classList.remove('hidden')" class="btn-gold text-sm"><i class="fas fa-plus"></i> Add Zone</button>
</div>
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-stone-50 border-b"><tr class="text-left text-xs text-gray-400 uppercase tracking-wider">
        <th class="px-4 py-3">District</th><th class="px-4 py-3">Zone</th><th class="px-4 py-3">Fee</th><th class="px-4 py-3">Days</th><th class="px-4 py-3">Actions</th>
    </tr></thead><tbody class="divide-y divide-gray-50">
        <?php foreach ($zones as $z): ?>
        <tr class="hover:bg-stone-50">
            <td class="px-4 py-3 font-semibold"><?= sanitize($z['district']) ?></td>
            <td class="px-4 py-3 text-gray-500 text-xs"><?= sanitize($z['zone_name']) ?></td>
            <td class="px-4 py-3 font-bold text-gold"><?= formatPrice($z['fee']) ?></td>
            <td class="px-4 py-3"><?= $z['estimated_days'] ?> day(s)</td>
            <td class="px-4 py-3">
                <a href="?edit=<?= $z['id'] ?>" onclick="document.getElementById('zoneModal').classList.remove('hidden')" class="text-gold hover:underline text-xs mr-3">Edit</a>
                <a href="?delete=<?= $z['id'] ?>" data-confirm="Delete this zone?" class="text-red-400 hover:underline text-xs">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody></table>
</div>

<div id="zoneModal" class="<?= $editZone?'':'hidden' ?> fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-dark/50" onclick="document.getElementById('zoneModal').classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md mx-4 z-10">
        <h2 class="font-semibold text-dark mb-5"><?= $editZone?'Edit':'Add' ?> Zone</h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" value="<?= $editZone['id']??0 ?>">
            <div><label class="block text-sm font-medium mb-1">District *</label>
                <input type="text" name="district" required value="<?= sanitize($editZone['district']??'') ?>"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div><label class="block text-sm font-medium mb-1">Zone Name</label>
                <input type="text" name="zone_name" value="<?= sanitize($editZone['zone_name']??'') ?>"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-sm font-medium mb-1">Fee (USh) *</label>
                    <input type="number" name="fee" step="500" required value="<?= $editZone['fee']??'' ?>"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
                <div><label class="block text-sm font-medium mb-1">Est. Days *</label>
                    <input type="number" name="estimated_days" min="1" required value="<?= $editZone['estimated_days']??'' ?>"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-gold flex-1 justify-center text-sm">Save</button>
                <button type="button" onclick="document.getElementById('zoneModal').classList.add('hidden')" class="flex-1 border border-gray-200 rounded-xl text-sm text-gray-600 py-2">Cancel</button>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/views/layout_end.php'; ?>
