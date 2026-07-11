<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();
requireRole(['student']);
require_once __DIR__ . '/includes/Booking.php';
require_once __DIR__ . '/includes/User.php';
require_once __DIR__ . '/includes/Teacher.php';

$bookingId = (int)($_GET['id'] ?? 0);
$bookingModel = new Booking();
$db = Database::getInstance()->getConnection();

// Fetch booking details
$stmt = $db->prepare("SELECT b.*, t.name AS teacher_name FROM bookings b JOIN users t ON t.id=b.teacher_id WHERE b.id = ? AND b.student_id = ?");
$stmt->execute([$bookingId, $_SESSION['user_id']]);
$b = $stmt->fetch();

if (!$b) {
    die("Foglalás nem található vagy nincs hozzá jogosultságod.");
}

if (!in_array($b['status'], ['pending', 'confirmed'])) {
    die("Csak függőben lévő vagy elfogadott foglalásokat módosíthatsz.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_booking'])) {
    $start_datetime = $_POST['start_datetime'] ?? '';
    $duration = (int)($_POST['duration'] ?? 60);
    if (!in_array($duration, [30, 45, 60])) $duration = 60;

    $start = new DateTime($start_datetime);
    $end = clone $start;
    $end->modify("+{$duration} minutes");
    $startStr = $start->format('Y-m-d H:i:s');
    $endStr = $end->format('Y-m-d H:i:s');

    if ($start < new DateTime()) {
        $error = 'Múltbeli időpont nem választható.';
    } else {
        // Check overlapping (excluding current booking)
        $sql = "SELECT COUNT(*) FROM bookings 
                WHERE teacher_id = ? 
                AND id != ?
                AND status IN ('pending','confirmed')
                AND NOT (end_datetime <= ? OR start_datetime >= ?)";
        $stmtCheck = $db->prepare($sql);
        $stmtCheck->execute([$b['teacher_id'], $bookingId, $startStr, $endStr]);
        $overlap = $stmtCheck->fetchColumn() > 0;

        if ($overlap) {
            $error = 'Ez az időpont már foglalt vagy átfedésben van egy másik órával.';
        } else {
            // Update booking details and reset status to pending
            $stmtUpdate = $db->prepare("UPDATE bookings SET start_datetime = ?, end_datetime = ?, duration = ?, status = 'pending' WHERE id = ?");
            if ($stmtUpdate->execute([$startStr, $endStr, $duration, $bookingId])) {
                // Add notification to student
                require_once __DIR__ . '/includes/Notification.php';
                $notif = new Notification();
                $notif->add($_SESSION['user_id'], "Foglalás módosítva", "Módosítottad a(z) {$b['booking_code']} kódú foglalásod időpontját erre: $startStr. Várakozás a tanár jóváhagyására.");
                
                // Add notification to teacher
                $notif->add($b['teacher_id'], "Foglalás módosítási kérelem", "A diák módosította a(z) {$b['booking_code']} kódú foglalás időpontját. Új időpont: $startStr.");
                
                flash('success', 'Foglalás sikeresen módosítva! Várakozás a tanár jóváhagyására.');
                header('Location: ' . url('/bookings.php'));
                exit;
            } else {
                $error = 'Hiba történt a módosítás során.';
            }
        }
    }
}

$pageTitle = 'Foglalás módosítása';
require __DIR__ . '/includes/header.php';
?>
<div class="card form-card-centered shadow-sm">
  <h3 class="text-center fw-bold mb-4">Foglalás módosítása</h3>
  <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  
  <p class="text-muted small">
    <strong>Tanár:</strong> <?= e($b['teacher_name']) ?><br>
    <strong>Jelenlegi időpont:</strong> <?= e($b['start_datetime']) ?> (<?= (int)$b['duration'] ?> perc)
  </p>
  
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Új Kezdési időpont</label>
      <input type="datetime-local" name="start_datetime" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($b['start_datetime'])) ?>" required>
    </div>
    <div class="mb-4">
      <label class="form-label">Hossz</label>
      <select name="duration" class="form-select bg-light">
        <option value="30" <?= $b['duration'] == 30 ? 'selected' : '' ?>>30 perc</option>
        <option value="45" <?= $b['duration'] == 45 ? 'selected' : '' ?>>45 perc</option>
        <option value="60" <?= $b['duration'] == 60 ? 'selected' : '' ?>>60 perc</option>
      </select>
    </div>
    <button name="update_booking" class="btn btn-primary w-100 mb-3">Módosítás mentése</button>
    <a href="<?= url('/bookings.php') ?>" class="btn btn-outline-secondary w-100">Vissza</a>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
