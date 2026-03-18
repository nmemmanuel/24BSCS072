<?php
require_once __DIR__ . '/includes/functions.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name    = sanitize($_POST['name']);
    $email   = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    $body = "<h2>New Contact from Website</h2><p><b>Name:</b> $name<br><b>Email:</b> $email<br><b>Subject:</b> $subject</p><p>$message</p>";
    sendEmail(SITE_EMAIL, "Contact: $subject", $body);
    $sent = true;
}
$pageTitle = 'Contact Us – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h1 class="section-title mb-3">Get in <span>Touch</span></h1>
        <p class="section-subtitle mx-auto">We'd love to hear from you. Chat, call, or fill in the form.</p>
    </div>
    <div class="grid md:grid-cols-2 gap-12">
        <!-- Form -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <?php if($sent): ?>
            <div class="text-center py-8">
                <i class="fas fa-check-circle text-5xl text-green-500 mb-4 block"></i>
                <h3 class="font-display text-2xl font-bold text-dark mb-2">Message Sent!</h3>
                <p class="text-gray-500">We'll get back to you within 24 hours.</p>
            </div>
            <?php else: ?>
            <form method="POST" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-dark mb-1">Name *</label><input type="text" name="name" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none"></div>
                    <div><label class="block text-sm font-medium text-dark mb-1">Email *</label><input type="email" name="email" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none"></div>
                </div>
                <div><label class="block text-sm font-medium text-dark mb-1">Subject</label><input type="text" name="subject" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none"></div>
                <div><label class="block text-sm font-medium text-dark mb-1">Message *</label><textarea name="message" rows="5" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none resize-none"></textarea></div>
                <button type="submit" class="btn-gold w-full justify-center"><i class="fas fa-paper-plane"></i> Send Message</button>
            </form>
            <?php endif; ?>
        </div>
        <!-- Info -->
        <div class="space-y-6">
            <?php foreach([['fas fa-map-marker-alt','Visit Showroom','Plot 45, Entebbe Road, Kampala, Uganda<br>Mon–Sat: 8am–7pm, Sun: 10am–4pm'],['fas fa-phone','Call Us','+256 705411911<br>+256 782515921'],['fas fa-envelope','Email',SITE_EMAIL],['fab fa-whatsapp','WhatsApp','Chat instantly for quotes and orders']] as [$icon,$title,$desc]): ?>
            <div class="flex items-start gap-5">
                <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <i class="<?= $icon ?> text-gold text-lg"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-dark mb-1"><?= $title ?></h3>
                    <p class="text-gray-500 text-sm"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello+Kasozi+Furniture!" target="_blank"
               class="flex items-center gap-3 bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded-2xl transition-colors font-medium">
                <i class="fab fa-whatsapp text-2xl"></i>
                <div><div class="font-semibold">Chat on WhatsApp</div><div class="text-xs text-green-100">Usually replies within minutes</div></div>
            </a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
