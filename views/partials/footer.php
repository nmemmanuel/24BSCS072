<!-- ===== FOOTER ===== -->
<footer class="bg-dark text-gray-300 mt-24">

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello%20Kasozi%20Furniture!%20I%20need%20help%20with%20furniture." 
       target="_blank" 
       class="fixed bottom-6 right-6 z-50 bg-green-500 hover:bg-green-600 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition-all hover:scale-110"
       title="Chat on WhatsApp">
        <i class="fab fa-whatsapp text-2xl"></i>
    </a>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            <!-- Brand -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <span class="text-gold text-2xl">◆</span>
                    <span class="font-display font-bold text-xl text-white">Kasozi <span class="text-gold">Home</span></span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed mb-6">
                    Uganda's premier destination for modern, handcrafted furniture. Elevating homes since 2018.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-gold transition-colors"><i class="fab fa-facebook text-lg"></i></a>
                    <a href="#" class="text-gray-400 hover:text-gold transition-colors"><i class="fab fa-instagram text-lg"></i></a>
                    <a href="#" class="text-gray-400 hover:text-gold transition-colors"><i class="fab fa-tiktok text-lg"></i></a>
                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" class="text-gray-400 hover:text-green-500 transition-colors"><i class="fab fa-whatsapp text-lg"></i></a>
                </div>
            </div>

            <!-- Shop -->
            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-widest">Shop</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?= SITE_URL ?>/shop.php" class="text-gray-400 hover:text-gold transition-colors">All Products</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?featured=1" class="text-gray-400 hover:text-gold transition-colors">Featured</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?new=1" class="text-gray-400 hover:text-gold transition-colors">New Arrivals</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?sale=1" class="text-gray-400 hover:text-gold transition-colors">On Sale</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?category=living-room" class="text-gray-400 hover:text-gold transition-colors">Living Room</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?category=bedroom" class="text-gray-400 hover:text-gold transition-colors">Bedroom</a></li>
                </ul>
            </div>

            <!-- Help -->
            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-widest">Help</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?= SITE_URL ?>/about.php" class="text-gray-400 hover:text-gold transition-colors">About Us</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php" class="text-gray-400 hover:text-gold transition-colors">Contact Us</a></li>
                    <li><a href="<?= SITE_URL ?>/faq.php" class="text-gray-400 hover:text-gold transition-colors">FAQ</a></li>
                    <li><a href="<?= SITE_URL ?>/shipping.php" class="text-gray-400 hover:text-gold transition-colors">Delivery Info</a></li>
                    <li><a href="<?= SITE_URL ?>/returns.php" class="text-gray-400 hover:text-gold transition-colors">Returns Policy</a></li>
                    <li><a href="<?= SITE_URL ?>/privacy.php" class="text-gray-400 hover:text-gold transition-colors">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-widest">Visit Us</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-gold mt-1"></i>
                        <span class="text-gray-400">Plot 45, Entebbe Rd, Kampala, Uganda</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-phone text-gold"></i>
                        <a href="tel:+256700000000" class="text-gray-400 hover:text-gold">+256 700 000 000</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-envelope text-gold"></i>
                        <a href="mailto:info@kasozifurniture.ug" class="text-gray-400 hover:text-gold">info@kasozifurniture.ug</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-clock text-gold"></i>
                        <span class="text-gray-400">Mon–Sat: 8am – 7pm</span>
                    </li>
                </ul>

                <!-- Payment Icons -->
                <div class="mt-6">
                    <p class="text-xs text-gray-500 mb-2">We accept:</p>
                    <div class="flex gap-2 flex-wrap">
                        <span class="bg-white/10 text-xs px-2 py-1 rounded text-gray-300">MTN MoMo</span>
                        <span class="bg-white/10 text-xs px-2 py-1 rounded text-gray-300">Airtel Money</span>
                        <span class="bg-white/10 text-xs px-2 py-1 rounded text-gray-300">Visa</span>
                        <span class="bg-white/10 text-xs px-2 py-1 rounded text-gray-300">Mastercard</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/10 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-500">© <?= date('Y') ?> Kasozi Home Furniture. All rights reserved.</p>
            <p class="text-sm text-gray-500">Built with ♥ in Uganda 🇺🇬</p>
        </div>
    </div>
</footer>

<!-- ===== GLOBAL SCRIPTS ===== -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
