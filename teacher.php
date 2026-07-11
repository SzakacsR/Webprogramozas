<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/User.php';
require_once __DIR__ . '/includes/Teacher.php';
require_once __DIR__ . '/includes/Booking.php';
require_once __DIR__ . '/includes/Database.php';

$teacherId = (int)($_GET['id'] ?? 0);
$u = new User();
$t = $u->findById($teacherId);

if (!$t || $t['role'] !== 'teacher') {
    die("Tanár nem található.");
}

$db = Database::getInstance()->getConnection();
$error = '';
$success = '';

// Handle Booking Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_now'])) {
    if (!isLoggedIn()) {
        flash('error', 'Kérjük, jelentkezz be a foglaláshoz.');
        header('Location: ' . url('/login.php'));
        exit;
    }
    if (($_SESSION['role'] ?? '') !== 'student') {
        $error = 'Csak diák fiókkal lehet órát foglalni.';
    } else {
        $start_datetime = $_POST['start_datetime'] ?? '';
        $duration = (int)($_POST['duration'] ?? 60);
        if (!in_array($duration, [30, 45, 60])) $duration = 60;
        
        $booking = new Booking();
        $res = $booking->create($_SESSION['user_id'], $teacherId, str_replace('T', ' ', $start_datetime), $duration);
        if ($res['success']) {
            require_once __DIR__ . '/includes/mailer.php';
            send_booking_email($_SESSION['email'], $_SESSION['name'], $res['code'], $start_datetime, $t['name'], $res['meeting_link']);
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
}

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!isLoggedIn()) {
        flash('error', 'Kérjük, jelentkezz be az értékelés írásához.');
        header('Location: ' . url('/login.php'));
        exit;
    }
    if (($_SESSION['role'] ?? '') !== 'student') {
        $error = 'Csak diák fiókkal lehet értékelést írni.';
    } else {
        $rating = (int)($_POST['rating'] ?? 5);
        $comment = trim($_POST['comment'] ?? '');
        $rating = max(1, min(5, $rating));
        
        // Verify completed booking exists with this teacher
        $stmtCheck = $db->prepare("SELECT id FROM bookings WHERE student_id=? AND teacher_id=? AND status='completed' LIMIT 1");
        $stmtCheck->execute([$_SESSION['user_id'], $teacherId]);
        $hasBooking = $stmtCheck->fetch();
        
        if (!$hasBooking) {
            $error = "Csak olyan tanárhoz írhatsz értékelést, akinél már vettél részt teljesített órán.";
        } else {
            $bookingId = $hasBooking['id'];
            $stmtInsert = $db->prepare("INSERT INTO reviews (booking_id, student_id, teacher_id, rating, comment) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating), comment=VALUES(comment)");
            $stmtInsert->execute([$bookingId, $_SESSION['user_id'], $teacherId, $rating, $comment]);
            $success = "Köszönjük az értékelést!";
        }
    }
}

// Fetch Reviews
$stmt = $db->prepare("SELECT r.*, u.name AS student_name FROM reviews r JOIN users u ON u.id=r.student_id WHERE r.teacher_id=? ORDER BY r.created_at DESC");
$stmt->execute([$teacherId]);
$reviews = $stmt->fetchAll();

// Calculate current average rating
$stmtAvg = $db->prepare("SELECT COALESCE(AVG(rating),0) AS rating_avg, COUNT(id) AS rating_count FROM reviews WHERE teacher_id=?");
$stmtAvg->execute([$teacherId]);
$ratingStats = $stmtAvg->fetch();

$slots = (new Teacher())->getAvailability($teacherId);

$pageTitle = e($t['name']) . ' – Tanár profil';
require __DIR__ . '/includes/header.php';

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

<?php if($error): ?><div class="alert alert-danger mb-4"><?= e($error) ?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success mb-4"><?= e($success) ?></div><?php endif; ?>

<div class="row g-4">
  <!-- Left Side: Profile, Bio, Reviews -->
  <div class="col-lg-8">
    <div class="card p-4 shadow-sm mb-4">
      <div class="row align-items-center">
        <div class="col-md-3 text-center text-md-start mb-3 mb-md-0">
          <img src="<?= $avatar ?>" class="rounded shadow-sm" style="width:130px; height:130px; object-fit:cover;" alt="<?= e($t['name']) ?>">
        </div>
        <div class="col-md-9">
          <h2 class="fw-bold mb-1"><?= e($t['name']) ?></h2>
          <div class="mb-3">
            <span class="badge bg-light text-dark px-3 py-2 fs-6 border"><?= e($t['subject'] ?? 'Általános') ?></span>
            <span class="badge bg-light text-dark px-3 py-2 fs-6 border ms-2"><?= (int)$t['years_experience'] ?> év tapasztalat</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <?php $avg = round($ratingStats['rating_avg'], 1); ?>
            <i class="bi bi-star-fill text-warning fs-5"></i>
            <span class="fs-5 fw-bold"><?= $avg ?></span>
            <span class="text-muted">(<?= $ratingStats['rating_count'] ?> értékelés)</span>
          </div>
        </div>
      </div>
      <hr class="my-4">
      <h5 class="fw-bold mb-3">Bemutatkozás</h5>
      <p class="text-muted" style="line-height:1.6;"><?= nl2br(e($t['bio'] ?? 'Nincs megadva bemutatkozás.')) ?></p>

      <hr class="my-4">
      <h5 class="fw-bold mb-3">Szabad időpontjaim</h5>
      <div class="row g-2">
        <?php foreach ($slots as $slot): ?>
          <div class="col-sm-6">
            <div class="border rounded p-2 d-flex justify-content-between align-items-center bg-light">
              <span class="small"><i class="bi bi-calendar-event text-teal"></i> <?= e(date('Y-m-d H:i', strtotime($slot['start_datetime']))) ?> - <?= e(date('H:i', strtotime($slot['end_datetime']))) ?></span>
              <span class="badge bg-success-subtle text-success border border-success-subtle">Szabad</span>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (empty($slots)): ?>
          <div class="col-12 text-muted small">Nincsenek szabad időpontok rögzítve a közeljövőben.</div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Reviews Section -->
    <div class="card p-4 shadow-sm mb-4">
      <h4 class="fw-bold mb-4">Felhasználók Értékelései</h4>
      
      <div class="d-flex align-items-center gap-4 mb-4 pb-4 border-bottom">
        <div class="text-center">
          <h1 class="display-3 fw-bold mb-0 text-navy"><?= $avg ?></h1>
          <span class="text-muted small"><?= $ratingStats['rating_count'] ?> Értékelés</span>
        </div>
        <div>
          <div class="d-flex align-items-center gap-1 mb-1">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
          </div>
          <div class="text-muted small">Valódi és hiteles vélemények a diákoktól.</div>
        </div>
      </div>

      <!-- Add Review Form -->
      <?php if(isLoggedIn() && ($_SESSION['role'] ?? '')==='student'): ?>
        <div class="bg-light p-3 rounded mb-4">
          <h5 class="fw-bold mb-3">Értékelés írása</h5>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Osztályzat</label>
              <select name="rating" class="form-select bg-white">
                <option value="5">★★★★★ 5 - Kiváló</option>
                <option value="4">★★★★☆ 4 - Jó</option>
                <option value="3">★★★☆☆ 3 - Közepes</option>
                <option value="2">★★☆☆☆ 2 - Gyenge</option>
                <option value="1">★☆☆☆☆ 1 - Rossz</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Megjegyzés</label>
              <textarea name="comment" class="form-control bg-white" rows="3" required placeholder="Írd le a tapasztalataidat..."></textarea>
            </div>
            <button name="submit_review" class="btn btn-primary btn-sm">Beküldés</button>
          </form>
        </div>
      <?php endif; ?>

      <!-- Reviews list -->
      <div class="d-flex flex-column gap-3">
        <?php foreach ($reviews as $rev): ?>
          <div class="border-bottom pb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="fw-bold text-navy"><?= e($rev['student_name']) ?></span>
              <span class="text-muted small"><?= date('Y-m-d', strtotime($rev['created_at'])) ?></span>
            </div>
            <div class="text-warning mb-2">
              <?= str_repeat('★', $rev['rating']) ?><?= str_repeat('☆', 5 - $rev['rating']) ?>
            </div>
            <p class="small text-muted mb-0"><?= nl2br(e($rev['comment'])) ?></p>
          </div>
        <?php endforeach; ?>
        <?php if (empty($reviews)): ?>
          <div class="text-muted small">Még nincs értékelés ehhez a tanárhoz.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right Side: Booking Panel -->
  <div class="col-lg-4">
    <div class="card p-4 shadow-sm position-sticky" style="top: 2rem;">
      <h4 class="fw-bold mb-3">Foglalás</h4>
      <hr>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Kezdés</label>
          <input type="datetime-local" name="start_datetime" class="form-control" required>
          <div class="form-text small">Szerver idő: Europe/Belgrade</div>
        </div>
        <div class="mb-4">
          <label class="form-label">Hossz</label>
          <select name="duration" class="form-select bg-light">
            <option value="30">30 perc</option>
            <option value="45">45 perc</option>
            <option value="60" selected>60 perc</option>
          </select>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
          <span class="text-muted small">Végösszeg:</span>
          <span class="fs-4 fw-bold text-navy"><?= $t['hourly_rate'] ? e($t['hourly_rate']).' RSD' : 'Egyedi ár' ?></span>
        </div>

        <button name="book_now" class="btn btn-primary w-100 mb-3 py-2"><i class="bi bi-calendar-check"></i> Foglalás</button>
        <button type="button" class="btn btn-outline-secondary w-100 mb-2 btn-sm"><i class="bi bi-cart"></i> Gyűjtőkosárba</button>
        <button type="button" class="btn btn-outline-secondary w-100 btn-sm"><i class="bi bi-share"></i> Megosztás</button>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
