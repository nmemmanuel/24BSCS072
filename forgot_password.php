<?php
require_once __DIR__ . '/includes/functions.php';
if (isLoggedIn()) redirect('/dashboard.php');
$message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $email=sanitize($_POST['email']); $db=getDB();
    $user=$db->prepare("SELECT id,name FROM users WHERE email=?"); $user->execute([$email]); $user=$user->fetch();
    if ($user) {
        $token=bin2hex(random_bytes(32)); $expires=date('Y-m-d H:i:s',strtotime('+1 hour'));
        $db->prepare("UPDATE users SET reset_token=?,reset_expires=? WHERE id=?")->execute([$token,$expires,$user['id']]);
        $resetLink=SITE_URL.'/reset_password.php?token='.$token;
        sendEmail($email,'Password Reset – '.SITE_NAME,"<p>Hi {$user['name']}, <a href='{$resetLink}'>click here to reset your password</a>. Link expires in 1 hour.</p>");
    }
    $message="If that email is registered, a reset link has been sent.";
}
$pageTitle='Forgot Password – '.SITE_NAME;
include __DIR__.'/views/partials/header.php';
?>
<div class="min-h-screen bg-stone-50 flex items-center justify-center py-12 px-4">
<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <a href="<?= SITE_URL ?>/" class="inline-flex items-center gap-2 mb-4"><span class="text-gold text-3xl">◆</span><span class="font-display font-bold text-2xl text-dark">Kasozi <span class="text-gold">Home</span></span></a>
        <h1 class="font-display text-3xl font-black text-dark">Forgot Password</h1>
    </div>
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <?php if($message): ?><div class="bg-green-50 text-green-700 rounded-xl p-3 mb-5 text-sm"><i class="fas fa-check-circle mr-2"></i><?= $message ?></div><?php endif; ?>
        <form method="POST" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div><label class="block text-sm font-medium mb-1">Email Address</label>
            <input type="email" name="email" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none"></div>
            <button type="submit" class="btn-gold w-full justify-center"><i class="fas fa-paper-plane"></i> Send Reset Link</button>
        </form>
        <div class="text-center mt-6 pt-6 border-t border-gray-100">
            <a href="<?= SITE_URL ?>/login.php" class="text-sm text-gray-500 hover:text-gold">← Back to Login</a>
        </div>
    </div>
</div>
</div>
<?php include __DIR__.'/views/partials/footer.php'; ?>
