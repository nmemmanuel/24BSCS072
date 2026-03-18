<?php
// ============================================================
//  shop.php  –  Product listing with filters & pagination
// ============================================================
require_once __DIR__ . '/includes/functions.php';

$db = getDB();

// ---- Build Query with Filters ----
$where = ["p.status = 'active'"];
$params = [];

// Category filter
if (!empty($_GET['category'])) {
    $where[] = "c.slug = ?";
    $params[] = sanitize($_GET['category']);
}

// Search
if (!empty($_GET['search'])) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = '%' . $_GET['search'] . '%';
    $params[] = '%' . $_GET['search'] . '%';
}

// Price range
if (!empty($_GET['price_min']) && is_numeric($_GET['price_min'])) {
    $where[] = "p.price >= ?";
    $params[] = (float)$_GET['price_min'];
}
if (!empty($_GET['price_max']) && is_numeric($_GET['price_max'])) {
    $where[] = "p.price <= ?";
    $params[] = (float)$_GET['price_max'];
}

// Material filter
if (!empty($_GET['material'])) {
    $where[] = "p.material LIKE ?";
    $params[] = '%' . sanitize($_GET['material']) . '%';
}

// Featured / New / Sale flags
if (!empty($_GET['featured'])) { $where[] = "p.featured = 1"; }
if (!empty($_GET['new']))      { $where[] = "p.new_arrival = 1"; }
if (!empty($_GET['sale']))     { $where[] = "p.discount_price IS NOT NULL"; }

// Sorting
$sortOptions = [
    'newest'    => 'p.created_at DESC',
    'price_asc' => 'effective_price ASC',
    'price_desc'=> 'effective_price DESC',
    'popular'   => 'avg_rating DESC',
    'name'      => 'p.name ASC',
];
$sort = $_GET['sort'] ?? 'newest';
$orderBy = $sortOptions[$sort] ?? 'p.created_at DESC';

// Pagination
$perPage = 12;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$whereStr = implode(' AND ', $where);

// Count total
$countSql = "SELECT COUNT(*) FROM products p 
             JOIN categories c ON p.category_id = c.id 
             WHERE $whereStr";
$stmt = $db->prepare($countSql);
$stmt->execute($params);
$total = $stmt->fetchColumn();
$totalPages = ceil($total / $perPage);

// Fetch products
$sql = "SELECT p.*, c.name as cat_name, c.slug as cat_slug, pi.image_path,
               COALESCE(p.discount_price, p.price) as effective_price,
               (SELECT ROUND(AVG(rating),1) FROM reviews WHERE product_id = p.id AND approved=1) as avg_rating,
               (SELECT COUNT(*) FROM reviews WHERE product_id = p.id AND approved=1) as review_count
        FROM products p
        JOIN categories c ON p.category_id = c.id
        LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
        WHERE $whereStr
        ORDER BY $orderBy
        LIMIT $perPage OFFSET $offset";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Fetch categories for filter sidebar
$categories = $db->query("SELECT c.*, COUNT(p.id) as prod_count 
                          FROM categories c 
                          LEFT JOIN products p ON p.category_id = c.id AND p.status='active' 
                          GROUP BY c.id ORDER BY c.name")->fetchAll();

// Fetch materials for filter
$materials = $db->query("SELECT DISTINCT material FROM products WHERE material IS NOT NULL ORDER BY material")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Shop All Furniture – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>


<?php include __DIR__ . '/views/partials/footer.php'; ?>
