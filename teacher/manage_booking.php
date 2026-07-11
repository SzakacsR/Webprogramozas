<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['teacher']);
require_once __DIR__ . '/../includes/Booking.php';
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../includes/Database.php';

$id = (int)($_GET['id'] ?? 0);
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT b.*, u.name AS student_name, u.email AS student_email, u.id AS student_id FROM bookings b JOIN users u ON u.id=b.student_id WHERE b.id=? AND b.teacher_id=?");
$stmt->execute([$id, $_SESSION['user_id']]);
$b = $stmt->fetch();
if (!$b) { die('Nem található / nincs jogosultság'); }

$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $status = $_POST['status'] ?? '';
    $notes = trim($_POST['notes'] ?? '');
    $bookingModel = new Booking();
    if($bookingModel->updateStatus($id, $_SESSION['user_id'], $status, $notes)){
        // if no_show, add negative point
        if($status==='no_show'){
            $u = new User();
            $points = $u->addNegativePoint($b['student_id']);
            $msg = "No-show rögzítve. Diák pontjai: $points";
        } else {
            $msg = 'Mentve.';
        }
        // reload
        $stmt->execute([$id, $_SESSION['user_id']]);
        $b = $stmt->fetch();
    }
}
$pageTitle='Foglalás kezelése';
require __DIR__ . '/../includes/header.php';
?>
<h3>Foglalás kezelése – <?= e($b['booking_code']) ?></h3>
<?php if($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>
<div class="card shadow-sm"><div class="card-body">
<p><strong>Diák:</strong> <?= e($b['student_name']) ?> (<?= e($b['student_email']) ?>)</p>
<p><strong>Időpont:</strong> <?= e($b['start_datetime']) ?> – <?= e($b['end_datetime']) ?></p>
<p><strong>Meeting:</strong> <a href="<?= e($b['meeting_link']) ?>" target="_blank"><?= e($b['meeting_link']) ?></a></p>
<form method="post">
  <div class="mb-2">
    <label>Státusz</label>
    <select name="status" class="form-select">
      <?php foreach(['pending'=>'Függőben (Jóváhagyásra vár)','confirmed'=>'Elfogadva','completed'=>'Teljesítve','cancelled'=>'Visszautasítva','no_show'=>'No-show'] as $k=>$v): ?>
        <option value="<?= $k ?>" <?= $b['status']===$k?'selected':'' ?>><?= $v ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-2">
    <label>Jegyzet az órához</label>
    <textarea name="notes" class="form-control"><?= e($b['notes'] ?? '') ?></textarea>
  </div>
  <button class="btn btn-primary">Mentés</button>
  <a href="<?= url('/teacher/dashboard.php') ?>" class="btn btn-link">Vissza</a>
</form>
<p class="small text-muted mt-3">No-show esetén a diák automatikusan 1 negatív pontot kap. 3 pontnál blokkolás.</p>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
