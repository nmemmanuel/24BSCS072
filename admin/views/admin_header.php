<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Admin' ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{gold:{DEFAULT:'#d4a853',dark:'#b8943f'},dark:{DEFAULT:'#1a1a2e',mid:'#16213e'}}}}}</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<meta name="csrf-token" content="<?= csrf_token() ?>">
</head>
<body class="bg-slate-50 font-body">
<div class="flex">
<!-- Sidebar -->
<aside class="admin-sidebar flex flex-col">
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center gap-2">
            <span class="text-gold text-2xl">◆</span>
            <span class="font-display font-bold text-white text-lg">Kasozi <span class="text-gold">Admin</span></span>
        </div>
    </div>
    <nav class="flex-1 py-4">
        <?php
        $links=[['fa-tachometer-alt','Dashboard','/admin/'],['fa-couch','Products','/admin/products.php'],['fa-shopping-cart','Orders','/admin/orders.php'],['fa-tags','Categories','/admin/categories.php'],['fa-truck','Delivery Zones','/admin/delivery.php'],['fa-users','Customers','/admin/customers.php'],['fa-comment-alt','Custom Orders','/admin/custom_orders.php'],['fa-newspaper','Blog','/admin/blog.php']];
        $cur = str_replace(SITE_URL,'',$_SERVER['REQUEST_URI']);
        foreach($links as [$icon,$label,$href]):
            $active = strpos($cur, basename($href))!==false || ($href==='/admin/' && basename($cur)==='');
        ?>
        <a href="<?= SITE_URL.$href ?>" class="<?= $active?'active':'' ?>">
            <i class="fas <?= $icon ?> w-5 text-center"></i> <?= $label ?>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="p-4 border-t border-white/10">
        <a href="<?= SITE_URL ?>/" target="_blank" class="block text-xs text-gray-500 hover:text-gold mb-2"><i class="fas fa-external-link-alt mr-1"></i> View Site</a>
        <a href="<?= SITE_URL ?>/logout.php" class="block text-xs text-red-400 hover:text-red-300"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
    </div>
</aside>
<!-- Main -->
<div class="admin-content flex-1">
<?php $flash = getFlash(); if($flash): ?>
<div class="m-4 flex items-center gap-3 px-5 py-3 rounded-xl <?= $flash['type']==='success'?'bg-green-50 text-green-700':'bg-red-50 text-red-700' ?>">
    <i class="fas <?= $flash['type']==='success'?'fa-check-circle':'fa-exclamation-circle' ?>"></i>
    <?= sanitize($flash['message']) ?>
</div>
<?php endif; ?>
