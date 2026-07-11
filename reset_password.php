<?php
$pageTitle = 'Új jelszó';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/User.php';
$token = $_GET['token'] ?? $_POST['token'] ?? '';
$done = false; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST' && $token) {
    $p1 = $_POST['password'] ?? '';
    $p2 = $_POST['password2'] ?? '';
    if (strlen($p1) < 6) $error='Min 6 karakter';
    elseif ($p1 !== $p2) $error='Nem egyezik';
    else {
        $u = new User();
        if ($u->resetPassword($token, $p1)) { $done=true; } else { $error='Érvénytelen / lejárt token'; }
    }
}
?>
<div class="col-md-5 mx-auto"><div class="card shadow-sm"><div class="card-body">
<h4>Új jelszó beállítása</h4>
<?php if($done): ?>
<div class="alert alert-success">Jelszó frissítve. <a href="<?= url('/login.php') ?>">Belépés</a></div>
<?php else: ?>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="token" value="<?= e($token) ?>">
<label>Új jelszó</label>
<input type="password" name="password" class="form-control mb-2" required minlength="6">
<label>Új jelszó újra</label>
<input type="password" name="password2" class="form-control mb-3" required>
<button class="btn btn-primary">Mentés</button>
</form>
<?php endif; ?>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
