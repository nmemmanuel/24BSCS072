<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? SITE_NAME ?></title>
    <meta name="description" content="<?= $pageDesc ?? 'Premium modern home furniture in Uganda. Shop sofas, beds, dining sets and more.' ?>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: { DEFAULT:'#d4a853', dark:'#b8943f', light:'#e8c470' },
                        dark: { DEFAULT:'#1a1a2e', mid:'#16213e', light:'#0f3460' },
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        body: ['"DM Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">

    <!-- CSRF Meta Tag for AJAX -->
    <meta name="csrf-token" content="<?= csrf_token() ?>">
</head>
<body class="bg-stone-50 font-body text-gray-800">

<!-- ===== ANNOUNCEMENT BAR ===== -->
<div class="bg-dark text-gold text-center text-sm py-2 px-4">
    🚚 Free delivery on orders over USh 3,000,000 within Kampala &nbsp;|&nbsp;
    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello+Kasozi+Furniture" target="_blank" class="underline hover:text-gold-light">Chat on WhatsApp</a>
</div>

<!-- ===== MAIN NAV ===== -->
<nav id="mainNav" class="bg-white shadow-sm sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="<?= SITE_URL ?>/" class="flex items-center space-x-2">
                <span class="text-gold text-2xl">◆</span>
                <span class="font-display font-bold text-xl text-dark">Kasozi <span class="text-gold">Home</span></span>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="<?= SITE_URL ?>/" class="nav-link text-gray-700 hover:text-gold font-medium transition-colors">Home</a>
                <a href="<?= SITE_URL ?>/shop.php" class="nav-link text-gray-700 hover:text-gold font-medium transition-colors">Shop</a>

                <!-- Categories Dropdown -->
                <div class="relative group">
                    <button class="nav-link text-gray-700 hover:text-gold font-medium transition-colors flex items-center gap-1">
                        Categories <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div class="absolute top-full left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <?php
                        $db = getDB();
                        $cats = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
                        foreach ($cats as $cat): ?>
                            <a href="<?= SITE_URL ?>/shop.php?category=<?= $cat['slug'] ?>" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gold/10 hover:text-gold transition-colors first:rounded-t-xl last:rounded-b-xl">
                                <?= sanitize($cat['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <a href="<?= SITE_URL ?>/about.php" class="nav-link text-gray-700 hover:text-gold font-medium transition-colors">About</a>
                <a href="<?= SITE_URL ?>/contact.php" class="nav-link text-gray-700 hover:text-gold font-medium transition-colors">Contact</a>
                <a href="<?= SITE_URL ?>/blog.php" class="nav-link text-gray-700 hover:text-gold font-medium transition-colors">Blog</a>
            </div>

            <!-- Right Icons -->
            <div class="flex items-center space-x-4">
                <!-- Search -->
                <button id="searchToggle" class="text-gray-600 hover:text-gold transition-colors">
                    <i class="fas fa-search text-lg"></i>
                </button>

                <!-- Wishlist (logged in) -->
                <?php if (isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/wishlist.php" class="text-gray-600 hover:text-gold transition-colors relative">
                    <i class="fas fa-heart text-lg"></i>
                </a>
                <?php endif; ?>

                <!-- Cart -->
                <a href="<?= SITE_URL ?>/cart.php" class="text-gray-600 hover:text-gold transition-colors relative">
                    <i class="fas fa-shopping-bag text-xl"></i>
                    <span id="cartCount" class="absolute -top-2 -right-2 bg-gold text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                        <?= getCartCount() ?>
                    </span>
                </a>

                <!-- User -->
                <?php if (isLoggedIn()): ?>
                <div class="relative group">
                    <button class="flex items-center space-x-1 text-gray-700 hover:text-gold transition-colors">
                        <i class="fas fa-user-circle text-xl"></i>
                    </button>
                    <div class="absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <a href="<?= SITE_URL ?>/dashboard.php" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gold/10 hover:text-gold rounded-t-xl">My Orders</a>
                        <a href="<?= SITE_URL ?>/wishlist.php" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gold/10 hover:text-gold">Wishlist</a>
                        <?php if (isAdmin()): ?>
                        <a href="<?= SITE_URL ?>/admin/" class="block px-4 py-3 text-sm text-gold font-semibold hover:bg-gold/10">Admin Panel</a>
                        <?php endif; ?>
                        <a href="<?= SITE_URL ?>/logout.php" class="block px-4 py-3 text-sm text-red-500 hover:bg-red-50 rounded-b-xl">Logout</a>
                    </div>
                </div>
                <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php" class="hidden md:inline-flex items-center gap-2 bg-dark text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-dark-mid transition-colors">
                    <i class="fas fa-user"></i> Login
                </a>
                <?php endif; ?>

                <!-- Mobile menu toggle -->
                <button id="mobileMenuBtn" class="md:hidden text-gray-600 hover:text-gold">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div id="searchBar" class="hidden border-t border-gray-100 px-4 py-3 bg-gray-50">
        <form action="<?= SITE_URL ?>/shop.php" method="GET" class="max-w-2xl mx-auto flex gap-2">
            <input type="text" name="search" placeholder="Search furniture..." value="<?= sanitize($_GET['search'] ?? '') ?>"
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gold/50 focus:border-gold outline-none text-sm">
            <button type="submit" class="bg-dark text-white px-6 py-2 rounded-lg hover:bg-dark-mid transition-colors text-sm">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-3">
        <a href="<?= SITE_URL ?>/" class="block text-gray-700 hover:text-gold py-2">Home</a>
        <a href="<?= SITE_URL ?>/shop.php" class="block text-gray-700 hover:text-gold py-2">Shop</a>
        <a href="<?= SITE_URL ?>/about.php" class="block text-gray-700 hover:text-gold py-2">About</a>
        <a href="<?= SITE_URL ?>/contact.php" class="block text-gray-700 hover:text-gold py-2">Contact</a>
        <a href="<?= SITE_URL ?>/cart.php" class="block text-gray-700 hover:text-gold py-2">Cart (<?= getCartCount() ?>)</a>
        <?php if (!isLoggedIn()): ?>
        <a href="<?= SITE_URL ?>/login.php" class="block bg-dark text-white text-center py-2 rounded-lg">Login / Register</a>
        <?php else: ?>
        <a href="<?= SITE_URL ?>/dashboard.php" class="block text-gray-700 hover:text-gold py-2">My Orders</a>
        <a href="<?= SITE_URL ?>/logout.php" class="block text-red-500 py-2">Logout</a>
        <?php endif; ?>
    </div>
</nav>

<!-- Flash Message -->
<?php $flash = getFlash(); if ($flash): ?>
<div class="fixed top-20 right-4 z-50 flash-popup max-w-sm bg-white rounded-xl shadow-xl border px-5 py-4 flex items-center gap-3">
    <i class="fas <?= $flash['type'] === 'success' ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500' ?> text-xl"></i>
    <p class="text-sm text-gray-700"><?= sanitize($flash['message']) ?></p>
    <button onclick="this.parentElement.remove()" class="ml-auto text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
</div>
<script>setTimeout(()=>{ const el=document.querySelector('.flash-popup'); if(el) el.remove(); }, 4000);</script>
<?php endif; ?>
