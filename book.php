<?php
require_once __DIR__ . '/includes/functions.php';
requireRole(['student']);
$pageTitle = 'Óra foglalás';
require_once __DIR__ . '/includes/Teacher.php';
require_once __DIR__ . '/includes/Booking.php';
require_once __DIR__ . '/includes/mailer.php';

$teacherModel = new Teacher();
$teachers = $teacherModel->getAll();
$preselect = (int)($_GET['teacher'] ?? 0);

$error=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $teacher_id = (int)($_POST['teacher_id'] ?? 0);
    $start_datetime = $_POST['start_datetime'] ?? '';
    $duration = (int)($_POST['duration'] ?? 60);
    if (!in_array($duration, [30,45,60])) $duration=60;
    $booking = new Booking();
    $res = $booking->create($_SESSION['user_id'], $teacher_id, str_replace('T',' ', $start_datetime), $duration);
    if ($res['success']) {
        // get teacher name
        require_once __DIR__ . '/includes/User.php';
        $u = new User();
        $t = $u->findById($teacher_id);
        send_booking_email($_SESSION['email'], $_SESSION['name'], $res['code'], $start_datetime, $t['name'] ?? 'Tanár', $res['meeting_link']);
        // also notify teacher
        if (!empty($t['email'])) {
            send_booking_email($t['email'], $t['name'], $res['code'], $start_datetime, $_SESSION['name'].' (diák)', $res['meeting_link']);
        }
        flash('success', 'Foglalás sikeres! Kód: '.$res['code'].' – Emailben elküldtük a meeting linket.');
        header('Location: ' . url('/bookings.php'));
        exit;
    } else {
        $error = $res['message'];
    }
}

require __DIR__ . '/includes/header.php';
?>
<h2>Óra foglalása</h2>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row">
  <div class="col-lg-7">
    <div class="card shadow-sm"><div class="card-body">
      <form method="post" id="bookingForm">
        <div class="mb-3">
          <label class="form-label">Tanár</label>
          <select name="teacher_id" class="form-select" required>
            <option value="">-- válassz --</option>
            <?php foreach($teachers as $t): ?>
              <option value="<?= $t['id'] ?>" <?= $preselect==$t['id']?'selected':'' ?>>
                <?= e($t['name']) ?> – <?= e($t['subject'] ?? '') ?> (<?= (int)$t['years_experience'] ?> év)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row">
          <div class="col-md-7 mb-3">
            <label class="form-label">Időpont</label>
            <input type="datetime-local" name="start_datetime" class="form-control" required>
            <div class="form-text">Szerver idő: Europe/Belgrade</div>
          </div>
          <div class="col-md-5 mb-3">
            <label class="form-label">Hossz</label>
            <select name="duration" class="form-select">
              <option value="30">30 perc</option>
              <option value="45">45 perc</option>
              <option value="60" selected>60 perc</option>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <button type="button" id="checkAvailabilityBtn" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i> Szabad-e? (AJAX)</button>
          <span id="availabilityResult" class="ms-2"></span>
        </div>
        <button class="btn btn-success">Foglalás megerősítése</button>
        <a href="<?= url('/bookings.php') ?>" class="btn btn-link">Foglalásaim</a>
      </form>
    </div></div>
  </div>
  <div class="col-lg-5">
    <div class="alert alert-info">
      <strong>Fontos szabályok:</strong>
      <ul class="mb-0">
        <li>Átfedés ellenőrzés automatikus – szerver és kliens oldalon is.</li>
        <li>Lemondás min. 6 órával előtte.</li>
        <li>No-show = 1 negatív pont. 3 pont = blokk.</li>
        <li>Emailben kapsz foglalási kódot + meeting linket.</li>
      </ul>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
