<?php
$pageTitle = 'Belépés';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/User.php';

if (isLoggedIn()) { header('Location: ' . url('/index.php')); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $model = new User();
    $res = $model->login($email, $pass);
    if ($res['success']) {
        $u = $res['user'];
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['role'] = $u['role'];
        $_SESSION['name'] = $u['name'];
        $_SESSION['email'] = $u['email'];
        // redirect by role
        if ($u['role'] === 'admin') header('Location: ' . url('/admin/index.php'));
        elseif ($u['role'] === 'teacher') header('Location: ' . url('/teacher/dashboard.php'));
        else header('Location: ' . url('/bookings.php'));
        exit;
    } else {
        $error = $res['message'];
    }
}
?>
<div class="card form-card-centered shadow-sm">
  <h3 class="text-center fw-bold mb-4">Bejelentkezés</h3>
  <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">E-mail</label>
      <input type="email" name="email" class="form-control" required placeholder="name@example.com">
    </div>
    <div class="mb-4">
      <label class="form-label">Jelszó</label>
      <input type="password" name="password" class="form-control" required placeholder="••••••••">
    </div>
    <button class="btn btn-primary w-100 mb-3">Bejelentkezés</button>
  </form>
  <div class="text-center mb-2">
    <a href="<?= url('/forgot_password.php') ?>" class="small text-muted text-decoration-none">Elfelejtettem a jelszavam</a>
  </div>
  <div class="text-center">
    <a href="<?= url('/register.php') ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2">Regisztráció</a>
  </div>
</div>

<div class="text-center text-muted small mt-4">
  Teszt fiókok:<br>
  admin@khl.local / Admin123!<br>
  teacher1@khl.local / Teacher123!<br>
  student@khl.local / Student123!
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
