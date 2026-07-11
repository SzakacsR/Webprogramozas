<?php
$pageTitle = 'Regisztráció';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/User.php';
require_once __DIR__ . '/includes/mailer.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim(strtolower($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // Server side validation (kötelező)
    if (strlen($name) < 2) $errors[] = 'Név legalább 2 karakter.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Érvénytelen e-mail.';
    if (strlen($password) < 6) $errors[] = 'Jelszó min. 6 karakter.';
    if ($password !== $password2) $errors[] = 'A jelszavak nem egyeznek.';

    if (!$errors) {
        $role = $_POST['role'] ?? 'student';
        if (!in_array($role, ['student', 'teacher'])) $role = 'student';
        
        $userModel = new User();
        $res = $userModel->register($name, $email, $password, $phone, $role);
        if ($res['success']) {
            // send activation email
            send_activation_email($email, $name, $res['token']);
            flash('success', 'Sikeres regisztráció! Aktiváló linket küldtünk emailben. (Fejlesztői módban: ' . url('/activate.php') . '?token='.$res['token'].')');
            header('Location: ' . url('/login.php'));
            exit;
        } else {
            $errors[] = $res['message'];
        }
    }
}
?>
<div class="card form-card-centered shadow-sm">
  <h3 class="text-center fw-bold mb-4">Regisztráció</h3>
  <?php if($errors): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e1) echo "<li>".e($e1)."</li>"; ?></ul></div>
  <?php endif; ?>
  <form method="post" id="registerForm" novalidate>
    <div class="mb-3">
      <label class="form-label">Felhasználó Név</label>
      <input type="text" name="name" class="form-control" required placeholder="pl. Kiss Tamás" value="<?= e($_POST['name'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required placeholder="name@example.com" value="<?= e($_POST['email'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Telefonszám (opcionális)</label>
      <input type="text" name="phone" class="form-control" placeholder="+381..." value="<?= e($_POST['phone'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Jelszó</label>
      <input type="password" name="password" class="form-control" required minlength="6" placeholder="••••••••">
    </div>
    <div class="mb-3">
      <label class="form-label">Jelszó újra</label>
      <input type="password" name="password2" class="form-control" required placeholder="••••••••">
    </div>
    <div class="mb-4">
      <label class="form-label">Szerep</label>
      <select name="role" class="form-select">
        <option value="student">Diák (student)</option>
        <option value="teacher">Tanár (teacher)</option>
      </select>
    </div>
    <button class="btn btn-primary w-100 mb-3">Regisztráció</button>
  </form>
  <div class="text-center">
    <a href="<?= url('/login.php') ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2">Bejelentkezés</a>
  </div>
</div>
<p class="text-center mt-3 small text-muted">Regisztráció után aktiváló e-mailt kapsz. Kötelező aktiválás.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
