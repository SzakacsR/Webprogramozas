<?php
require_once __DIR__ . '/includes/functions.php';
requireRole(['student','admin','teacher']);
$pageTitle = 'Foglalásaim';
require_once __DIR__ . '/includes/Booking.php';
$model = new Booking();
$bookings = $model->getUserBookings($_SESSION['user_id'], $_SESSION['role']);
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Foglalásaim</h2>
  <?php if($_SESSION['role']==='student'): ?><a href="<?= url('/book.php') ?>" class="btn btn-primary">+ Új foglalás</a><?php endif; ?>
</div>
<div class="card shadow-sm"><div class="card-body table-responsive">
<table class="table table-hover align-middle">
  <thead><tr><th>Kód</th><th>Tanár / Diák</th><th>Időpont</th><th>Hossz</th><th>Státusz</th><th>Meeting</th><th></th></tr></thead>
  <tbody>
  <?php foreach($bookings as $b): ?>
    <tr>
      <td><code><?= e($b['booking_code']) ?></code></td>
      <td><?= e($b['teacher_name'] ?? $b['student_name'] ?? '') ?><br><small class="text-muted"><?= e($b['subject'] ?? '') ?></small></td>
      <td><?= e(date('Y-m-d H:i', strtotime($b['start_datetime']))) ?></td>
      <td><?= (int)$b['duration'] ?> p</td>
      <td>
        <?php
        $statusMap = ['pending'=>'Függőben','confirmed'=>'Elfogadva','cancelled'=>'Visszautasítva','completed'=>'Teljesítve','no_show'=>'Távol maradt'];
        $statusColor = ['pending'=>'warning','confirmed'=>'success','cancelled'=>'secondary','completed'=>'info','no_show'=>'danger'];
        ?>
        <span class="badge bg-<?= $statusColor[$b['status']] ?? 'primary' ?>"><?= e($statusMap[$b['status']] ?? $b['status']) ?></span>
      </td>
      <td><a href="<?= e($b['meeting_link']) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-camera-video"></i></a></td>
      <td>
        <?php if(in_array($b['status'],['pending','confirmed'])): ?>
          <?php if($_SESSION['role']==='student'): ?>
            <a href="<?= url('/booking_edit.php') ?>?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-secondary">Módosít</a>
          <?php endif; ?>
          <button class="btn btn-sm btn-outline-danger btn-cancel-booking" data-id="<?= $b['id'] ?>">Lemond</button>
        <?php endif; ?>
        <?php if($_SESSION['role']==='student' && $b['status']==='completed'): ?>
          <a href="<?= url('/review.php') ?>?booking=<?= $b['id'] ?>" class="btn btn-sm btn-warning">Értékel</a>
        <?php endif; ?>
        <a href="<?= url('/booking_view.php') ?>?code=<?= e($b['booking_code']) ?>" class="btn btn-sm btn-link">Részletek</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if(empty($bookings)): ?><tr><td colspan="7" class="text-muted">Nincs foglalás.</td></tr><?php endif; ?>
  </tbody>
</table>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
