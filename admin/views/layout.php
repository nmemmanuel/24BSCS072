<?php
// This file is included at the TOP of each admin page.
// Each admin page ends by including views/layout_end.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Panel' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: {
                gold: { DEFAULT:'#d4a853', dark:'#b8943f' },
                dark: { DEFAULT:'#1a1a2e', mid:'#16213e' },
            }, fontFamily: { display:['"Playfair Display"','serif'], body:['"DM Sans"','sans-serif'] } } }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
</head>
<body class="bg-gray-50 font-body">

<aside class="admin-sidebar" id="adminSidebar">
    <div class="p-5 border-b border-white/10">
        <div class="flex items-center gap-2">
            <span class="text-gold text-xl">◆</span>
            <span class="font-display font-bold text-white">Kasozi <span class="text-gold">Admin</span></span>
        </div>
        <p class="text-gray-500 text-xs mt-1">Management Panel</p>
    </div>
    <nav class="p-4 space-y-1 pb-24">
        <p class="text-gray-600 text-xs uppercase tracking-widest px-3 pt-4 pb-2 font-semibold">Main</p>
        <a href="<?= SITE_URL ?>/admin/" class="<?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>"><i class="fas fa-chart-line w-5"></i> Dashboard</a>
        <p class="text-gray-600 text-xs uppercase tracking-widest px-3 pt-4 pb-2 font-semibold">Catalogue</p>
        <a href="<?= SITE_URL ?>/admin/products.php" class="<?= basename($_SERVER['PHP_SELF'])==='products.php'?'active':'' ?>"><i class="fas fa-couch w-5"></i> Products</a>
        <a href="<?= SITE_URL ?>/admin/categories.php" class="<?= basename($_SERVER['PHP_SELF'])==='categories.php'?'active':'' ?>"><i class="fas fa-tags w-5"></i> Categories</a>
        <p class="text-gray-600 text-xs uppercase tracking-widest px-3 pt-4 pb-2 font-semibold">Sales</p>
        <a href="<?= SITE_URL ?>/admin/orders.php" class="<?= basename($_SERVER['PHP_SELF'])==='orders.php'?'active':'' ?>">
            <i class="fas fa-shopping-bag w-5"></i> Orders
            <?php $pending=getDB()->query("SELECT COUNT(*) FROM orders WHERE order_status='pending'")->fetchColumn(); if($pending>0): ?>
            <span class="ml-auto bg-gold text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?= $pending ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= SITE_URL ?>/admin/custom_orders.php" class="<?= basename($_SERVER['PHP_SELF'])==='custom_orders.php'?'active':'' ?>"><i class="fas fa-pencil-ruler w-5"></i> Custom Orders</a>
        <p class="text-gray-600 text-xs uppercase tracking-widest px-3 pt-4 pb-2 font-semibold">Settings</p>
        <a href="<?= SITE_URL ?>/admin/delivery_zones.php" class="<?= basename($_SERVER['PHP_SELF'])==='delivery_zones.php'?'active':'' ?>"><i class="fas fa-truck w-5"></i> Delivery Zones</a>
        <a href="<?= SITE_URL ?>/admin/users.php" class="<?= basename($_SERVER['PHP_SELF'])==='users.php'?'active':'' ?>"><i class="fas fa-users w-5"></i> Customers</a>
        <a href="<?= SITE_URL ?>/admin/reviews.php" class="<?= basename($_SERVER['PHP_SELF'])==='reviews.php'?'active':'' ?>"><i class="fas fa-star w-5"></i> Reviews</a>
        <a href="<?= SITE_URL ?>/admin/blog.php"><i class="fas fa-blog w-5"></i> Blog</a>
        <div class="border-t border-white/10 mt-6 pt-4">
            <a href="<?= SITE_URL ?>/" target="_blank" class="flex items-center gap-2 text-gray-400 hover:text-gold text-sm py-2 px-3 transition-colors"><i class="fas fa-external-link-alt w-5"></i> View Site</a>
            <a href="<?= SITE_URL ?>/logout.php" class="flex items-center gap-2 text-red-400 hover:text-red-300 text-sm py-2 px-3 transition-colors"><i class="fas fa-sign-out-alt w-5"></i> Logout</a>
        </div>
    </nav>
</aside>

<div class="admin-content">
    <div class="bg-white border-b border-gray-100 shadow-sm px-6 py-4 flex items-center gap-4">
        <button onclick="document.getElementById('adminSidebar').classList.toggle('open')" class="md:hidden text-gray-500"><i class="fas fa-bars text-xl"></i></button>
        <h1 class="font-semibold text-dark text-lg flex-1"><?= $pageTitle ?? '' ?></h1>
        <span class="text-sm text-gray-500 hidden md:block"><i class="fas fa-user-shield text-gold mr-1"></i><?= sanitize($_SESSION['user_name'] ?? 'Admin') ?></span>
    </div>
    <?php $flash = getFlash(); if ($flash): ?>
    <div class="mx-6 mt-4 px-5 py-4 rounded-xl flex items-center gap-3 <?= $flash['type']==='success'?'bg-green-50 text-green-700 border border-green-200':'bg-red-50 text-red-700 border border-red-200' ?>">
        <i class="fas <?= $flash['type']==='success'?'fa-check-circle':'fa-times-circle' ?>"></i>
        <span class="text-sm"><?= sanitize($flash['message']) ?></span>
    </div>
    <?php endif; ?>
    <div class="p-6">
