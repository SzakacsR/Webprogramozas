<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['teacher','admin']);
$pageTitle = 'Tanár panel';
require_once __DIR__ . '/../includes/Booking.php';
require_once __DIR__ . '/../includes/Teacher.php';
$bookingModel = new Booking();
$bookings = $bookingModel->getUserBookings($_SESSION['user_id'], 'teacher');
$teacherModel = new Teacher();
$slots = $teacherModel->getAvailability($_SESSION['user_id']);
require __DIR__ . '/../includes/header.php';
?>
<h2>Tanár irányítópult</h2>
<div class="row g-4">
<div class="col-lg-8">
  <div class="card shadow-sm mb-3"><div class="card-body">
    <h5>Lefoglalt órák</h5>
    <div class="table-responsive">
    <table class="table table-sm">
      <thead><tr><th>Diák</th><th>Időpont</th><th>Státusz</th><th>Művelet</th></tr></thead>
      <tbody>
      <?php foreach($bookings as $b): ?>
        <tr>
          <td><?= e($b['student_name']) ?><br><small><?= e($b['student_email']) ?></small></td>
          <td><?= e($b['start_datetime']) ?> (<?= (int)$b['duration'] ?>p)</td>
          <td>
            <?php
            $statusMap = ['pending'=>'Függőben','confirmed'=>'Elfogadva','cancelled'=>'Visszautasítva','completed'=>'Teljesítve','no_show'=>'No-show'];
            $statusColor = ['pending'=>'warning','confirmed'=>'success','cancelled'=>'secondary','completed'=>'info','no_show'=>'danger'];
            ?>
            <span class="badge bg-<?= $statusColor[$b['status']] ?? 'primary' ?>"><?= e($statusMap[$b['status']] ?? $b['status']) ?></span>
          </td>
          <td>
            <a href="<?= url('/teacher/manage_booking.php') ?>?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary">Kezelés</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div></div>
</div>
<div class="col-lg-4">
  <div class="card shadow-sm"><div class="card-body">
    <h5>Elérhető időpont hozzáadása</h5>
    <form method="post" action="<?= url('/teacher/save_slot.php') ?>">
      <label>Kezdés</label>
      <input type="datetime-local" name="start" class="form-control mb-2" required>
      <label>Vége</label>
      <input type="datetime-local" name="end" class="form-control mb-2" required>
      <button class="btn btn-sm btn-success w-100">Slot mentése</button>
    </form>
    <hr>
    <h6>Meghirdetett slotok</h6>
    <ul class="list-group small">
      <?php foreach($slots as $s): ?>
        <li class="list-group-item d-flex justify-content-between">
          <?= e($s['start_datetime']) ?> – <?= date('H:i', strtotime($s['end_datetime'])) ?>
          <a href="<?= url('/teacher/delete_slot.php') ?>?id=<?= $s['id'] ?>" class="text-danger" onclick="return confirm('Törlöm?')">x</a>
        </li>
      <?php endforeach; ?>
      <?php if(empty($slots)): ?><li class="list-group-item text-muted">Nincs slot.</li><?php endif; ?>
    </ul>
  </div></div>
</div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
