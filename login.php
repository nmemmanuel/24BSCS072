<?php
// login.php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) redirect('/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email    = sanitize($_POST['email']);
    $password = $_POST['password'] ?? '';

    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];

        // Merge session cart with user cart
        $sid = getSessionId();
        $db->prepare("UPDATE carts SET user_id = ?, session_id = NULL WHERE session_id = ?")->execute([$user['id'], $sid]);

        $redirect = sanitize($_GET['redirect'] ?? '');
        redirect($redirect ?: ($user['role'] === 'admin' ? '/admin/' : '/dashboard.php'));
    } else {
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
?>

<div class="min-h-screen bg-stone-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="<?= SITE_URL ?>/" class="inline-flex items-center gap-2 mb-4">
                <span class="text-gold text-3xl">◆</span>
                <span class="font-display font-bold text-2xl text-dark">Kasozi <span class="text-gold">Home</span></span>
            </a>
            <h1 class="font-display text-3xl font-black text-dark">Welcome Back</h1>
            <p class="text-gray-500 mt-2">Sign in to your account</p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <?php if ($error): ?>
            <div class="bg-red-50 text-red-600 rounded-xl p-4 mb-6 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <div>
                    <label class="block text-sm font-medium text-dark mb-1">Email Address</label>
                    <input type="email" name="email" required autocomplete="email"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark mb-1">Password</label>
                    <div class="relative">
                        <input type="password" id="pwdInput" name="password" required autocomplete="current-password"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition-all pr-12">
                        <button type="button" onclick="const i=document.getElementById('pwdInput'); i.type=i.type==='password'?'text':'password';"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gold">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="text-right mt-1">
                        <a href="<?= SITE_URL ?>/forgot_password.php" class="text-xs text-gold hover:underline">Forgot password?</a>
                    </div>
                </div>
                <button type="submit" class="btn-gold w-full justify-center text-base">
                    Sign In <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="text-center mt-6 pt-6 border-t border-gray-100">
                <p class="text-sm text-gray-500">Don't have an account?
                    <a href="<?= SITE_URL ?>/register.php" class="text-gold font-semibold hover:underline">Create one</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/partials/footer.php'; ?>
