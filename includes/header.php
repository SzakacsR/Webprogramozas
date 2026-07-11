<?php
require_once __DIR__ . '/functions.php';
?>
<!doctype html>
<html lang="hu">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $pageTitle ?? 'TutorBooking' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>?v=<?= time() ?>">
  <script>
    window.BASE_URL = '<?= url() ?>';
  </script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white">
  <div class="container">
    <a class="navbar-brand-custom" href="<?= url('/') ?>">study online</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= url('/') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('/') ?>">Rólunk</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('/teachers.php') ?>">Tanárok</a></li>
        <?php if(isLoggedIn()): ?>
          <?php if(($_SESSION['role'] ?? '') === 'student'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= url('/bookings.php') ?>">Foglalásaim</a></li>
          <?php endif; ?>
          <?php if(($_SESSION['role'] ?? '') === 'teacher'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= url('/teacher/dashboard.php') ?>">Tanár panel</a></li>
          <?php endif; ?>
          <?php if(($_SESSION['role'] ?? '') === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= url('/admin/index.php') ?>">Admin</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav align-items-center">
        <?php if(isLoggedIn()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('/profile.php') ?>"><i class="bi bi-person"></i> <?= e($_SESSION['name'] ?? '') ?></a></li>
          <li class="nav-item"><a class="nav-link nav-link-login" href="<?= url('/logout.php') ?>">Kilépés</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('/register.php') ?>">Regisztráció</a></li>
          <li class="nav-item"><a class="nav-link nav-link-login" href="<?= url('/login.php') ?>">Bejelentkezés</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if($msg = flash('success')): ?>
  <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>
<?php if($msg = flash('error')): ?>
  <div class="alert alert-danger"><?= e($msg) ?></div>
<?php endif; ?>
