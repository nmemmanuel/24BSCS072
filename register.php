<?php
// register.php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) redirect('/dashboard.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name     = sanitize($_POST['name']);
    $email    = sanitize($_POST['email']);
    $phone    = sanitize($_POST['phone']);
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (strlen($name) < 2) $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $db = getDB();
        $exists = $db->prepare("SELECT id FROM users WHERE email = ?");
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $errors[] = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $db->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)")
               ->execute([$name, $email, $hash, $phone]);

            $uid = $db->lastInsertId();
            $_SESSION['user_id']    = $uid;
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role']  = 'customer';

            // Merge cart
            $sid = getSessionId();
            $db->prepare("UPDATE carts SET user_id = ?, session_id = NULL WHERE session_id = ?")->execute([$uid, $sid]);

            setFlash('success', "Welcome to Kasozi Home, {$name}! 🎉");
            redirect('/dashboard.php');
        }
    }
}

$pageTitle = 'Register – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>

<div class="min-h-screen bg-stone-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="<?= SITE_URL ?>/" class="inline-flex items-center gap-2 mb-4">
                <span class="text-gold text-3xl">◆</span>
                <span class="font-display font-bold text-2xl text-dark">Kasozi <span class="text-gold">Home</span></span>
            </a>
            <h1 class="font-display text-3xl font-black text-dark">Create Account</h1>
            <p class="text-gray-500 mt-2">Join thousands of happy customers</p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <?php foreach ($errors as $e): ?>
            <div class="bg-red-50 text-red-600 rounded-xl p-3 mb-4 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> <?= $e ?>
            </div>
            <?php endforeach; ?>

            <form method="POST" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <div>
                    <label class="block text-sm font-medium text-dark mb-1">Full Name *</label>
                    <input type="text" name="name" required value="<?= sanitize($_POST['name'] ?? '') ?>"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark mb-1">Email Address *</label>
                    <input type="email" name="email" required value="<?= sanitize($_POST['email'] ?? '') ?>"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark mb-1">Phone Number</label>
                    <input type="tel" name="phone" value="<?= sanitize($_POST['phone'] ?? '') ?>"
                           placeholder="+256 700 000 000"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark mb-1">Password *</label>
                    <input type="password" name="password" required minlength="8"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none">
                    <p class="text-xs text-gray-400 mt-1">Minimum 8 characters</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark mb-1">Confirm Password *</label>
                    <input type="password" name="confirm" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none">
                </div>
                <button type="submit" class="btn-gold w-full justify-center text-base">
                    Create Account <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="text-center mt-6 pt-6 border-t border-gray-100">
                <p class="text-sm text-gray-500">Already have an account?
                    <a href="<?= SITE_URL ?>/login.php" class="text-gold font-semibold hover:underline">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/partials/footer.php'; ?>
