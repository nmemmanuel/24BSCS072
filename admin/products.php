<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$db = getDB();

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    verify_csrf();
    $db->prepare("DELETE FROM products WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Product deleted.');
    redirect('/admin/products.php');
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $fields = ['category_id','name','short_description','description','price','discount_price','stock','material','dimensions','featured','new_arrival','status'];
    $data = [];
    foreach($fields as $f) $data[$f] = sanitize($_POST[$f] ?? '');
    $data['slug'] = generateSlug($data['name']);
    $data['featured'] = isset($_POST['featured']) ? 1 : 0;
    $data['new_arrival'] = isset($_POST['new_arrival']) ? 1 : 0;
    $data['discount_price'] = $data['discount_price'] ?: null;

    if (isset($_POST['product_id']) && is_numeric($_POST['product_id'])) {
        $pid = (int)$_POST['product_id'];
        $db->prepare("UPDATE products SET category_id=?,name=?,slug=?,short_description=?,description=?,price=?,discount_price=?,stock=?,material=?,dimensions=?,featured=?,new_arrival=?,status=? WHERE id=?")
           ->execute([...(array_values($data)), $pid]);
        setFlash('success','Product updated.');
    } else {
        $db->prepare("INSERT INTO products (category_id,name,slug,short_description,description,price,discount_price,stock,material,dimensions,featured,new_arrival,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")
           ->execute(array_values($data));
        $pid = $db->lastInsertId();
        setFlash('success','Product added.');
    }

    // Handle image upload
    if (!empty($_FILES['images']['name'][0])) {
        foreach($_FILES['images']['tmp_name'] as $i => $tmp) {
            if(!$tmp) continue;
            $ext = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
            $fname = 'product_'.$pid.'_'.time().'_'.$i.'.'.$ext;
            if(move_uploaded_file($tmp, __DIR__.'/../uploads/products/'.$fname)) {
                $isPrimary = ($i === 0 && !isset($_POST['product_id'])) ? 1 : 0;
                $db->prepare("INSERT INTO product_images (product_id,image_path,is_primary,sort_order) VALUES (?,?,?,?)")->execute([$pid,$fname,$isPrimary,$i]);
            }
        }
    }
    redirect('/admin/products.php');
}

$edit = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit = $db->prepare("SELECT * FROM products WHERE id=?");
    $edit->execute([(int)$_GET['edit']]);
    $edit = $edit->fetch();
}

$products = $db->query("SELECT p.*,c.name as cat_name, (SELECT image_path FROM product_images WHERE product_id=p.id AND is_primary=1 LIMIT 1) as img FROM products p JOIN categories c ON p.category_id=c.id ORDER BY p.created_at DESC")->fetchAll();
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$pageTitle = 'Manage Products – Admin';
include __DIR__ . '/views/admin_header.php';
?>
<div class="p-6 lg:p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="font-display text-2xl font-black text-dark"><?= $edit ? 'Edit Product' : 'Products' ?></h1>
        <?php if(!$edit): ?>
        <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="btn-gold text-sm"><i class="fas fa-plus"></i> Add Product</button>
        <?php endif; ?>
    </div>

    <!-- Add/Edit Form -->
    <div id="addForm" class="<?= $edit ? '' : 'hidden' ?> bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">
        <h2 class="font-semibold text-dark mb-5"><?= $edit ? 'Edit: '.sanitize($edit['name']) : 'New Product' ?></h2>
        <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <?php if($edit): ?><input type="hidden" name="product_id" value="<?= $edit['id'] ?>"><?php endif; ?>
            <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Category *</label>
                <select name="category_id" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30">
                    <?php foreach($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($edit['category_id']??'')==$c['id']?'selected':'' ?>><?= sanitize($c['name']) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Product Name *</label>
                <input type="text" name="name" value="<?= sanitize($edit['name']??'') ?>" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Price (UGX) *</label>
                <input type="number" name="price" value="<?= $edit['price']??'' ?>" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Discount Price</label>
                <input type="number" name="discount_price" value="<?= $edit['discount_price']??'' ?>" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Stock</label>
                <input type="number" name="stock" value="<?= $edit['stock']??0 ?>" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Material</label>
                <input type="text" name="material" value="<?= sanitize($edit['material']??'') ?>" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Dimensions</label>
                <input type="text" name="dimensions" value="<?= sanitize($edit['dimensions']??'') ?>" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Status</label>
                <select name="status" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30">
                    <option value="active" <?= ($edit['status']??'')==='active'?'selected':'' ?>>Active</option>
                    <option value="inactive" <?= ($edit['status']??'')==='inactive'?'selected':'' ?>>Inactive</option>
                </select></div>
            <div class="md:col-span-2"><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Short Description</label>
                <input type="text" name="short_description" value="<?= sanitize($edit['short_description']??'') ?>" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30"></div>
            <div class="md:col-span-2"><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Full Description</label>
                <textarea name="description" rows="4" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gold/30 resize-none"><?= sanitize($edit['description']??'') ?></textarea></div>
            <div class="md:col-span-2"><label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Product Images</label>
                <input type="file" name="images[]" multiple accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gold/10 file:text-gold hover:file:bg-gold/20"></div>
            <div class="flex items-center gap-6">
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="featured" value="1" <?= !empty($edit['featured'])?'checked':'' ?> class="accent-gold"> <span class="text-sm text-gray-600">Featured</span></label>
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="new_arrival" value="1" <?= !empty($edit['new_arrival'])?'checked':'' ?> class="accent-gold"> <span class="text-sm text-gray-600">New Arrival</span></label>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-gold text-sm"><i class="fas fa-save"></i> <?= $edit ? 'Update' : 'Add' ?> Product</button>
                <a href="<?= SITE_URL ?>/admin/products.php" class="btn-dark text-sm">Cancel</a>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full">
            <thead><tr class="text-xs text-gray-400 uppercase tracking-wide bg-stone-50 border-b border-gray-100">
                <th class="text-left px-5 py-3">Product</th>
                <th class="text-left px-5 py-3">Category</th>
                <th class="text-left px-5 py-3">Price</th>
                <th class="text-left px-5 py-3">Stock</th>
                <th class="text-left px-5 py-3">Status</th>
                <th class="px-5 py-3">Actions</th>
            </tr></thead>
            <tbody>
            <?php foreach($products as $p): ?>
            <tr class="border-b border-gray-50 hover:bg-stone-50 transition-colors">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <img src="<?= getProductImage($p) ?>" class="w-12 h-12 object-cover rounded-xl">
                        <div>
                            <p class="text-sm font-semibold text-dark"><?= sanitize($p['name']) ?></p>
                            <p class="text-xs text-gray-400"><?= $p['featured']?'⭐ Featured ':'' ?><?= $p['new_arrival']?'🆕 New':'' ?></p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3 text-sm text-gray-500"><?= sanitize($p['cat_name']) ?></td>
                <td class="px-5 py-3">
                    <span class="text-sm font-bold text-gold"><?= formatPrice($p['discount_price']?:$p['price']) ?></span>
                    <?php if($p['discount_price']): ?><br><span class="text-xs text-gray-400 line-through"><?= formatPrice($p['price']) ?></span><?php endif; ?>
                </td>
                <td class="px-5 py-3 text-sm <?= $p['stock']<=3?'text-red-500':'text-gray-600' ?>"><?= $p['stock'] ?></td>
                <td class="px-5 py-3"><span class="px-2 py-1 rounded-full text-xs font-semibold <?= $p['status']==='active'?'bg-green-100 text-green-700':'bg-gray-100 text-gray-500' ?>"><?= $p['status'] ?></span></td>
                <td class="px-5 py-3 text-center">
                    <div class="flex gap-2 justify-center">
                        <a href="<?= SITE_URL ?>/admin/products.php?edit=<?= $p['id'] ?>" class="text-blue-500 hover:text-blue-700 text-sm"><i class="fas fa-edit"></i></a>
                        <a href="<?= SITE_URL ?>/product.php?slug=<?= $p['slug'] ?>" target="_blank" class="text-gray-400 hover:text-gray-600 text-sm"><i class="fas fa-eye"></i></a>
                        <a href="<?= SITE_URL ?>/admin/products.php?delete=<?= $p['id'] ?>&csrf_token=<?= csrf_token() ?>"
                           onclick="return confirm('Delete this product?')" class="text-red-400 hover:text-red-600 text-sm"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/views/admin_footer.php'; ?>
