<?php
// blog.php  –  Public blog listing
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$posts = $db->query("
    SELECT bp.*, u.name as author_name
    FROM blog_posts bp
    LEFT JOIN users u ON bp.author_id = u.id
    WHERE bp.published = 1
    ORDER BY bp.created_at DESC
")->fetchAll();

$pageTitle = 'Blog – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>

<?php include __DIR__ . '/views/partials/footer.php'; ?>
