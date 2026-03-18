<?php
require_once __DIR__ . '/includes/functions.php';
if (isLoggedIn()) redirect('/dashboard.php');
$db = getDB(); $token = sanitize($_GET['token']??''); $error='';
if (!$token) redirect('/login.php');
$user=$db->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires > NOW()"); $user->execute([$token]); $user=$user->fetch();
if (!$user) { setFlash('error','This link is invalid or expired.'); redirect('/forgot_password.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $password=$_POST['password']??''; $confirm=$_POST['confirm']??'';
    if(strlen($password)<8) $error='Password must be at least 8 characters.';
    elseif($password!==$confirm) $error='Passwords do not match.';
    else {
        $db->prepare("UPDATE users SET password=?,reset_token=NULL,reset_expires=NULL WHERE id=?")->execute([password_hash($password,PASSWORD_BCRYPT),$user['id']]);
        setFlash('success','Password reset! You can now log in.'); redirect('/login.php');
    }
}
$pageTitle='Reset Password – '.SITE_NAME;
include __DIR__.'/views/partials/header.php';
?>
<div class="min-h-screen bg-stone-50 flex items-center justify-center py-12 px-4">
<div class="w-full max-w-md">
    <div class="text-center mb-8"><h1 class="font-display text-3xl font-black text-dark">Set New Password</h1></div>
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <?php if($error): ?><div class="bg-red-50 text-red-600 rounded-xl p-3 mb-5 text-sm"><?= $error ?></div><?php endif; ?>
        <form method="POST" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div><label class="block text-sm font-medium mb-1">New Password</label>
            <input type="password" name="password" required minlength="8" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none"></div>
            <div><label class="block text-sm font-medium mb-1">Confirm Password</label>
            <input type="password" name="confirm" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none"></div>
            <button type="submit" class="btn-gold w-full justify-center"><i class="fas fa-lock"></i> Reset Password</button>
        </form>
    </div>
</div>
</div>
<?php include __DIR__.'/views/partials/footer.php'; ?>
