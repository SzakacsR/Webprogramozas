<?php
$pageTitle = 'Tanárok – TutorBooking';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Teacher.php';
$model = new Teacher();

$filters = [];
if (!empty($_GET['subject_filter']) && is_array($_GET['subject_filter'])) {
    $filters['subjects'] = $_GET['subject_filter'];
} elseif (!empty($_GET['subject'])) {
    $filters['subjects'] = [$_GET['subject']];
}

$teachers = $model->getAll($filters);
?>
<div class="row g-4">
  <!-- Left Filter Sidebar -->
  <div class="col-lg-3">
    <div class="card p-3 mb-3">
      <form method="GET" action="<?= url('/teachers.php') ?>">
        <h5 class="fw-bold mb-3">Időpont</h5>
        <div class="mb-2">
          <label class="form-label text-muted small">Ettől</label>
          <input type="date" name="from_date" class="form-control form-control-sm" value="<?= e($_GET['from_date'] ?? date('Y-m-d')) ?>">
        </div>
        <div class="mb-2">
          <label class="form-label text-muted small">Eddig</label>
          <input type="date" name="to_date" class="form-control form-control-sm" value="<?= e($_GET['to_date'] ?? date('Y-m-d', strtotime('+7 days'))) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label text-muted small">Időpont</label>
          <input type="time" name="time" class="form-control form-control-sm" value="<?= e($_GET['time'] ?? '14:00') ?>">
        </div>
        <button type="submit" class="btn btn-primary btn-sm w-100 mb-4">Mutasd</button>

        <h5 class="fw-bold mb-3 border-top pt-3">Tantárgy</h5>
        <div class="d-flex flex-column gap-2 small">
          <?php
          $subjects = $model->getActiveSubjects();
          foreach ($subjects as $sub):
            $checked = '';
            if (isset($_GET['subject_filter']) && in_array($sub, $_GET['subject_filter'])) {
                $checked = 'checked';
            } elseif (isset($_GET['subject']) && $_GET['subject'] === $sub) {
                $checked = 'checked';
            }
          ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="subject_filter[]" value="<?= e($sub) ?>" id="sub_<?= md5($sub) ?>" <?= $checked ?> onchange="this.form.submit()">
              <label class="form-check-label" for="sub_<?= md5($sub) ?>">
                <?= e($sub) ?>
              </label>
            </div>
          <?php endforeach; ?>
        </div>
      </form>
    </div>
  </div>

  <!-- Right Teachers List -->
  <div class="col-lg-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h3 class="fw-bold mb-0">Tanárok</h3>
        <span class="text-muted small"><?= count($teachers) ?> Találat</span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="text-muted small text-nowrap">Rendezés:</span>
        <select class="form-select form-select-sm bg-white" style="width: auto;">
          <option>Népszerűség</option>
          <option>Ár (alacsonytól)</option>
          <option>Ár (magastól)</option>
        </select>
      </div>
    </div>

    <?php foreach($teachers as $t): 
      // Select avatar image based on name
      $avatar = 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&h=150&fit=crop'; // default
      if (stripos($t['name'], 'Anna') !== false) {
        $avatar = 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&h=150&fit=crop';
      } elseif (stripos($t['name'], 'Béla') !== false) {
        $avatar = 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop';
      } elseif (stripos($t['name'], 'Tamás') !== false) {
        $avatar = 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&h=150&fit=crop';
      }
    ?>
      <div class="teacher-row-card">
        <a href="<?= url('/teacher.php') ?>?id=<?= $t['id'] ?>">
          <img src="<?= $avatar ?>" class="teacher-avatar-square" alt="<?= e($t['name']) ?>">
        </a>
        <div class="teacher-details">
          <div class="teacher-name">
            <a href="<?= url('/teacher.php') ?>?id=<?= $t['id'] ?>" class="text-decoration-none text-dark">
              <?= e($t['name']) ?>
            </a>
          </div>
          <div class="teacher-rating">
            <?php $avg = round($t['rating_avg'], 1); ?>
            <i class="bi bi-star-fill text-warning"></i>
            <strong><?= $avg ?></strong> 
            <span class="text-muted">(<?= $t['rating_count'] ?> értékelés)</span>
          </div>
          <div class="teacher-tags">
            <span class="teacher-tag"><?= e($t['subject'] ?? 'Általános') ?></span>
            <span class="teacher-tag"><?= (int)$t['years_experience'] ?> év tapasztalat</span>
          </div>
          <div class="teacher-meta-info">
            <i class="bi bi-clock"></i> 30 - 60 perc
          </div>
        </div>
        <div class="teacher-price-section">
          <div class="teacher-price"><?= $t['hourly_rate'] ? e($t['hourly_rate']).' RSD' : 'Egyedi ár' ?></div>
          <a class="btn btn-primary btn-sm w-100" href="<?= url('/teacher.php') ?>?id=<?= $t['id'] ?>">Megtekintés</a>
        </div>
      </div>
    <?php endforeach; ?>

    <?php if(empty($teachers)): ?>
      <div class="alert alert-warning">Jelenleg nincs megjeleníthető tanár.</div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
