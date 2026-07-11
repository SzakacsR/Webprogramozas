<?php
$pageTitle = 'TutorBooking – Online magánóra foglalás';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Teacher.php';
$teacherModel = new Teacher();
$teachers = array_slice($teacherModel->getAll(), 0, 3);
?>
<div class="hero-custom">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Online Magánóra Foglaló Rendszer</h1>
    <p class="lead mt-3 opacity-90 text-white-50">Találd meg a számodra megfelelő tanárt és foglalj időpontot pár kattintással.</p>
    
    <form action="<?= url('/teachers.php') ?>" method="GET" class="hero-search-card" style="max-width: 500px; margin-left: auto; margin-right: auto;">
      <div class="hero-search-field d-flex flex-column">
        <label class="small text-muted mb-0 fw-bold">Tantárgy</label>
        <select name="subject" class="form-select border-0 text-navy fw-bold py-1 px-2" style="background-color: transparent; outline: none; box-shadow: none; padding-right: 2.5rem;">
          <option value="">Összes tantárgy</option>
          <?php foreach ($teacherModel->getActiveSubjects() as $sub): ?>
            <option value="<?= e($sub) ?>"><?= e($sub) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-yellow px-4">Keresés</button>
    </form>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5><i class="bi bi-search text-primary"></i> 1. Válassz tanárt</h5>
        <p class="text-muted mb-0">Szakterület, értékelés, tapasztalat alapján.</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5><i class="bi bi-calendar-check text-primary"></i> 2. Foglalj időpontot</h5>
        <p class="text-muted mb-0">Élő átfedés-ellenőrzés AJAX segítségével.</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5><i class="bi bi-envelope-check text-primary"></i> 3. Kapd meg a linket</h5>
        <p class="text-muted mb-0">Booking kód + meeting szoba emailben.</p>
      </div>
    </div>
  </div>
</div>

<h3 class="mb-3">Kiemelt tanárok</h3>
<div class="row g-3">
<?php foreach($teachers as $t): ?>
  <div class="col-md-4">
    <div class="card card-teacher h-100">
      <div class="card-body">
        <h5 class="card-title mb-1"><?= e($t['name']) ?></h5>
        <div class="text-primary small mb-2"><?= e($t['subject'] ?? 'Általános') ?> • <?= (int)$t['years_experience'] ?> év</div>
        <div class="rating-stars mb-2">
          <?php $r = round($t['rating_avg'],1); echo str_repeat('★', (int)round($r)) . str_repeat('☆', 5-(int)round($r)); ?>
          <small class="text-muted"><?= $r ?>/5 (<?= $t['rating_count'] ?>)</small>
        </div>
        <p class="small text-muted"><?= e(mb_strimwidth($t['bio'] ?? 'Tapasztalt magántanár.',0,100,'...')) ?></p>
        <a href="<?= url('/teachers.php') ?>" class="btn btn-sm btn-primary">Megtekintés</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?php if(empty($teachers)): ?>
  <div class="col-12"><div class="alert alert-info">Még nincs aktív tanár a rendszerben. Admin felületen adj hozzá tanárokat.</div></div>
<?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
