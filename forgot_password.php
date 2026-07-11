<?php
$pageTitle = 'Jelszó visszaállítás';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/User.php';
require_once __DIR__ . '/includes/mailer.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $u = new User();
    $token = $u->createPasswordReset($email);
    if ($token) {
        send_password_reset_email($email, $token);
    }
    // always show success to prevent enumeration
    $sent = true;
}
?>
<div class="col-md-5 mx-auto">
  <div class="card shadow-sm"><div class="card-body">
    <h4>Jelszó visszaállítás</h4>
    <?php if($sent): ?>
      <div class="alert alert-success">Ha az email létezik, küldtünk egy visszaállító linket.</div>
    <?php else: ?>
      <form method="post">
        <label>E-mail</label>
        <input type="email" name="email" class="form-control mb-3" required>
        <button class="btn btn-primary">Link kérése</button>
      </form>
    <?php endif; ?>
  </div></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
