<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $name = sanitize($_POST['name']);
    $slug = generateSlug($name);
    $desc = sanitize($_POST['description'] ?? '');
    if (isset($_POST['cat_id']) && is_numeric($_POST['cat_id'])) {
        $db->prepare("UPDATE categories SET name=?,slug=?,description=? WHERE id=?")->execute([$name,$slug,$desc,(int)$_POST['cat_id']]);
        setFlash('success','Category updated.');
    } else {
        $db->prepare("INSERT INTO categories (name,slug,description) VALUES (?,?,?)")->execute([$name,$slug,$desc]);
        setFlash('success','Category added.');
    }
    redirect('/admin/categories.php');
}
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Deleted.'); redirect('/admin/categories.php');
}
$categories = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();
$pageTitle = 'Categories – Admin';
include __DIR__ . '/views/admin_header.php';
?>

<?php include __DIR__ . '/views/admin_footer.php'; ?>
