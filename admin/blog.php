<?php
// admin/blog.php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM blog_posts WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Post deleted.'); redirect('/admin/blog.php');
}
if (isset($_GET['toggle'])) {
    $p = $db->prepare("SELECT published FROM blog_posts WHERE id=?"); $p->execute([(int)$_GET['toggle']]); $p=$p->fetch();
    if($p) { $db->prepare("UPDATE blog_posts SET published=? WHERE id=?")->execute([$p['published']?0:1,(int)$_GET['toggle']]); }
    redirect('/admin/blog.php');
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $id      = (int)($_POST['id']??0);
    $title   = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $excerpt = sanitize($_POST['excerpt']);
    $slug    = generateSlug($title);
    $pub     = isset($_POST['published']) ? 1 : 0;
    if ($id) {
        $db->prepare("UPDATE blog_posts SET title=?,slug=?,content=?,excerpt=?,published=? WHERE id=?")->execute([$title,$slug,$content,$excerpt,$pub,$id]);
        setFlash('success','Post updated.');
    } else {
        $db->prepare("INSERT INTO blog_posts(title,slug,content,excerpt,published,author_id) VALUES(?,?,?,?,?,?)")->execute([$title,$slug,$content,$excerpt,$pub,$_SESSION['user_id']]);
        setFlash('success','Post created!');
    }
    redirect('/admin/blog.php');
}

$editPost = null;
if (isset($_GET['edit'])) { $s=$db->prepare("SELECT * FROM blog_posts WHERE id=?"); $s->execute([(int)$_GET['edit']]); $editPost=$s->fetch(); }
$posts = $db->query("SELECT bp.*, u.name as author FROM blog_posts bp LEFT JOIN users u ON bp.author_id=u.id ORDER BY bp.created_at DESC")->fetchAll();
$pageTitle = 'Blog – Admin';
include __DIR__ . '/views/layout.php';
?>
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold">Blog Posts (<?= count($posts) ?>)</h2>
    <button onclick="document.getElementById('blogModal').classList.remove('hidden')" class="btn-gold text-sm"><i class="fas fa-plus"></i> New Post</button>
</div>
<div class="space-y-3">
    <?php foreach ($posts as $p): ?>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
        <div class="flex-1">
            <p class="font-semibold text-dark"><?= sanitize($p['title']) ?></p>
            <p class="text-xs text-gray-400 mt-1"><?= sanitize($p['author']??'Admin') ?> · <?= date('M j, Y', strtotime($p['created_at'])) ?></p>
        </div>
        <span class="<?= $p['published']?'bg-green-100 text-green-600':'bg-gray-100 text-gray-400' ?> text-xs font-bold px-3 py-1 rounded-full">
            <?= $p['published']?'Published':'Draft' ?>
        </span>
        <div class="flex gap-3">
            <a href="?toggle=<?= $p['id'] ?>" class="text-blue-400 hover:text-blue-600 text-sm"><?= $p['published']?'Unpublish':'Publish' ?></a>
            <a href="?edit=<?= $p['id'] ?>" onclick="document.getElementById('blogModal').classList.remove('hidden')" class="text-gold hover:underline text-sm">Edit</a>
            <a href="?delete=<?= $p['id'] ?>" data-confirm="Delete this post?" class="text-red-400 hover:text-red-600 text-sm">Delete</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<div id="blogModal" class="<?= $editPost?'':'hidden' ?> fixed inset-0 z-50 flex items-start justify-center pt-8 overflow-y-auto pb-8">
    <div class="absolute inset-0 bg-dark/60" onclick="document.getElementById('blogModal').classList.add('hidden')"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl mx-4 z-10 p-8">
        <h2 class="font-semibold text-dark mb-5"><?= $editPost?'Edit':'New' ?> Blog Post</h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" value="<?= $editPost['id']??0 ?>">
            <div><label class="block text-sm font-medium mb-1">Title *</label>
                <input type="text" name="title" required value="<?= sanitize($editPost['title']??'') ?>"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div><label class="block text-sm font-medium mb-1">Excerpt</label>
                <textarea name="excerpt" rows="2" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none resize-none focus:ring-2 focus:ring-gold/30"><?= sanitize($editPost['excerpt']??'') ?></textarea></div>
            <div><label class="block text-sm font-medium mb-1">Content *</label>
                <textarea name="content" rows="8" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none resize-none focus:ring-2 focus:ring-gold/30"><?= sanitize($editPost['content']??'') ?></textarea></div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="published" value="1" class="accent-gold" <?= ($editPost['published']??0)?'checked':'' ?>>
                <span class="text-sm text-gray-600">Publish immediately</span>
            </label>
            <div class="flex gap-3">
                <button type="submit" class="btn-gold flex-1 justify-center text-sm">Save Post</button>
                <button type="button" onclick="document.getElementById('blogModal').classList.add('hidden')" class="flex-1 border border-gray-200 rounded-xl text-sm text-gray-600 py-2">Cancel</button>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/views/layout_end.php'; ?>
