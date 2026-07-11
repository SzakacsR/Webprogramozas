<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/User.php';
$token = $_GET['token'] ?? '';
$ok = false;
if ($token) {
    $u = new User();
    $ok = $u->activate($token);
}
$pageTitle = 'Aktiválás';
require __DIR__ . '/includes/header.php';
?>
<div class="card shadow-sm mx-auto" style="max-width:520px">
  <div class="card-body text-center">
    <?php if($ok): ?>
      <h3 class="text-success">Fiók aktiválva!</h3>
      <p>Most már bejelentkezhetsz.</p>
      <a href="<?= url('/login.php') ?>" class="btn btn-primary">Belépés</a>
    <?php else: ?>
      <h3 class="text-danger">Érvénytelen vagy lejárt aktiváló link.</h3>
      <a href="<?= url('/register.php') ?>" class="btn btn-secondary">Újra regisztrálok</a>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
