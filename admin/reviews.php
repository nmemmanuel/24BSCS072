<?php
// admin/reviews.php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();

if (isset($_GET['approve'])) {
    $db->prepare("UPDATE reviews SET approved=1 WHERE id=?")->execute([(int)$_GET['approve']]);
    setFlash('success','Review approved.'); redirect('/admin/reviews.php');
}
if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM reviews WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Review deleted.'); redirect('/admin/reviews.php');
}

$filter = $_GET['filter'] ?? 'pending';
$reviews = $db->prepare("
    SELECT r.*, u.name as user_name, p.name as product_name, p.slug as product_slug
    FROM reviews r JOIN users u ON r.user_id=u.id JOIN products p ON r.product_id=p.id
    WHERE r.approved = ?
    ORDER BY r.created_at DESC
");
$reviews->execute([$filter === 'approved' ? 1 : 0]);
$reviews = $reviews->fetchAll();

$pageTitle = 'Reviews – Admin';
include __DIR__ . '/views/layout.php';
?>
<div class="flex items-center gap-4 mb-6">
    <h2 class="text-lg font-semibold">Reviews</h2>
    <div class="flex gap-2">
        <a href="?filter=pending" class="<?= $filter!=='approved'?'btn-gold':'btn-dark' ?> text-xs py-1.5 px-4">Pending</a>
        <a href="?filter=approved" class="<?= $filter==='approved'?'btn-gold':'btn-dark' ?> text-xs py-1.5 px-4">Approved</a>
    </div>
</div>

<?php if (empty($reviews)): ?>
<div class="bg-white rounded-2xl p-12 text-center text-gray-400 border border-gray-100">
    <i class="fas fa-star text-4xl mb-4 text-gray-200 block"></i>
    No <?= $filter ?> reviews.
</div>
<?php else: ?>
<div class="space-y-4">
    <?php foreach ($reviews as $r): ?>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <span class="font-semibold text-dark"><?= sanitize($r['user_name']) ?></span>
                    <div class="stars text-sm"><?= str_repeat('★',$r['rating']) ?><?= str_repeat('☆',5-$r['rating']) ?></div>
                    <span class="text-xs text-gray-400"><?= date('M j, Y', strtotime($r['created_at'])) ?></span>
                </div>
                <p class="text-xs text-gray-400 mb-2">On: <a href="<?= SITE_URL ?>/product.php?slug=<?= $r['product_slug'] ?>" target="_blank" class="text-gold hover:underline"><?= sanitize($r['product_name']) ?></a></p>
                <p class="text-gray-600 text-sm"><?= sanitize($r['comment']) ?></p>
            </div>
            <div class="flex gap-2 ml-4">
                <?php if (!$r['approved']): ?>
                <a href="?approve=<?= $r['id'] ?>" class="text-green-500 hover:text-green-700 text-xs font-semibold border border-green-200 rounded-lg px-3 py-1">Approve</a>
                <?php endif; ?>
                <a href="?delete=<?= $r['id'] ?>" data-confirm="Delete this review?" class="text-red-400 hover:text-red-600 text-xs font-semibold border border-red-200 rounded-lg px-3 py-1">Delete</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/views/layout_end.php'; ?>
