<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Profil';
require_once __DIR__ . '/includes/User.php';
require_once __DIR__ . '/includes/Notification.php';

$uModel = new User();
$notifModel = new Notification();
$user = $uModel->findById($_SESSION['user_id']);
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['save_profile'])) {
    $name = trim($_POST['name']??'');
    $phone = trim($_POST['phone']??'');
    if (strlen($name)>=2) {
      $uModel->updateProfile($_SESSION['user_id'],$name,$phone);
      $_SESSION['name']=$name;
      $msg='Profil mentve.';
      $user = $uModel->findById($_SESSION['user_id']);
    }
  }
  if (isset($_POST['change_pass'])) {
    $np = $_POST['new_password'] ?? '';
    if (strlen($np)>=6) {
      $uModel->changePassword($_SESSION['user_id'],$np);
      $msg='Jelszó frissítve.';
    }
  }
  if (isset($_POST['mark_read'])) {
    $notifId = (int)$_POST['notif_id'];
    $notifModel->markAsRead($notifId, $user['id']);
    $msg = 'Értesítés olvasottnak jelölve.';
  }
}

$notifications = $notifModel->getForUser($user['id']);
$activeTab = $_GET['tab'] ?? 'info';
if (!in_array($activeTab, ['info', 'notifications'])) {
    $activeTab = 'info';
}

require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
  <!-- Left Profile Sidebar -->
  <div class="col-lg-4 col-xl-3">
    <div class="card profile-sidebar-card shadow-sm">
      <?php
      // Select avatar image based on name/role
      $avatar = 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&h=150&fit=crop'; // default male
      if (stripos($user['name'], 'Anna') !== false) {
        $avatar = 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&h=150&fit=crop'; // female
      } elseif (stripos($user['name'], 'Béla') !== false) {
        $avatar = 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop';
      } elseif (stripos($user['name'], 'Tamás') !== false || stripos($user['name'], 'Teszt') !== false || stripos($user['name'], 'Roland') !== false) {
        $avatar = 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&h=150&fit=crop';
      }
      ?>
      <img src="<?= $avatar ?>" class="profile-avatar-circle" alt="<?= e($user['name']) ?>">
      <h4 class="fw-bold mb-1"><?= e($user['name']) ?></h4>
      <div class="text-primary small mb-3"><?= e($user['role'] === 'teacher' ? ($user['subject'] ?? 'Tanár') : ($user['role'] === 'admin' ? 'Adminisztrátor' : 'Diák')) ?></div>

      <div class="list-group profile-sidebar-tabs">
        <a href="<?= url('/profile.php') ?>?tab=info" class="list-group-item <?= $activeTab === 'info' ? 'active' : '' ?>">Profil Információk</a>
        <a href="<?= url('/bookings.php') ?>" class="list-group-item">Foglalási Előzmények</a>
        <a href="<?= url('/profile.php') ?>?tab=notifications" class="list-group-item <?= $activeTab === 'notifications' ? 'active' : '' ?>">
          Értesítések 
          <?php 
          $unreadCount = count(array_filter($notifications, function($n) { return !$n['is_read']; }));
          if ($unreadCount > 0): 
          ?>
            <span class="badge bg-danger rounded-pill float-end"><?= $unreadCount ?></span>
          <?php endif; ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Right Profile Content Panels -->
  <div class="col-lg-8 col-xl-9">
    <?php if($msg): ?><div class="alert alert-success mb-4"><?= e($msg) ?></div><?php endif; ?>

    <?php if ($activeTab === 'info'): ?>
      <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-4">Személyes információk</h5>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Név</label>
              <input name="name" class="form-control" value="<?= e($user['name']) ?>">
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Szerep</label>
                <input class="form-control" value="<?= e($user['role'] === 'teacher' ? 'Tanár' : ($user['role'] === 'admin' ? 'Admin' : 'Diák')) ?>" disabled>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Telefonszám</label>
                <input name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>">
              </div>
            </div>
            <button name="save_profile" class="btn btn-primary px-4">Mentés</button>
          </form>
        </div>
      </div>

      <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-4">Biztonság</h5>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Email Cím</label>
              <input class="form-control" value="<?= e($user['email']) ?>" disabled>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Új jelszó</label>
                <input type="password" name="new_password" class="form-control" minlength="6" placeholder="Beírás a módosításhoz...">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Jelszó megerősítése</label>
                <input type="password" class="form-control" minlength="6" placeholder="Írd be újra...">
              </div>
            </div>
            <button name="change_pass" class="btn btn-primary px-4">Mentés</button>
          </form>
        </div>
      </div>

      <?php if($user['role']==='teacher'): ?>
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-4">Tanár Profil Részletei</h5>
          <form method="post" action="<?= url('/teacher/save_profile.php') ?>">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Szakterület</label>
                <input name="subject" class="form-control" value="<?= e($user['subject'] ?? '') ?>">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Tapasztalat (évek)</label>
                <input type="number" name="years_experience" class="form-control" value="<?= e($user['years_experience'] ?? 0) ?>">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Óradíj (RSD)</label>
                <input type="number" step="0.01" name="hourly_rate" class="form-control" value="<?= e($user['hourly_rate'] ?? '') ?>">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Bemutatkozás</label>
              <textarea name="bio" class="form-control" rows="4"><?= e($user['bio'] ?? '') ?></textarea>
            </div>
            <button class="btn btn-primary px-4">Tanári adatok mentése</button>
          </form>
        </div>
      </div>
      <?php endif; ?>

    <?php elseif ($activeTab === 'notifications'): ?>
      <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-4">Értesítések</h5>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($notifications as $n): ?>
              <div class="p-3 border rounded <?= $n['is_read'] ? 'bg-light text-muted' : 'bg-white border-primary-subtle' ?>">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <h6 class="fw-bold mb-0 <?= $n['is_read'] ? 'text-secondary' : 'text-navy' ?>">
                    <?= e($n['title']) ?> 
                    <?php if (!$n['is_read']): ?>
                      <span class="badge bg-primary ms-2 small" style="font-size:0.7rem;">Új</span>
                    <?php endif; ?>
                  </h6>
                  <small class="text-muted"><?= date('Y-m-d H:i', strtotime($n['created_at'])) ?></small>
                </div>
                <p class="small mb-2" style="line-height:1.5;"><?= nl2br(e($n['message'])) ?></p>
                <?php if (!$n['is_read']): ?>
                  <form method="post" style="display:inline;">
                    <input type="hidden" name="notif_id" value="<?= $n['id'] ?>">
                    <button name="mark_read" class="btn btn-link btn-sm p-0 text-decoration-none text-teal font-weight-bold">Megjelölés olvasottként</button>
                  </form>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
            <?php if (empty($notifications)): ?>
              <div class="text-muted text-center py-5">
                <i class="bi bi-bell-slash fs-2 mb-2 d-block text-muted opacity-50"></i>
                Nincsenek értesítéseid.
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
