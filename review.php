<?php
require_once __DIR__ . '/includes/functions.php';
requireRole(['student']);
require_once __DIR__ . '/includes/Database.php';
$booking_id = (int)($_GET['booking'] ?? 0);
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT b.*, t.name AS teacher_name FROM bookings b JOIN users t ON t.id=b.teacher_id WHERE b.id=? AND b.student_id=? AND b.status='completed'");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$b = $stmt->fetch();
if(!$b){ die('Csak teljesített óra értékelhető.'); }
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $rating=(int)($_POST['rating']??5);
  $comment=trim($_POST['comment']??'');
  $rating=max(1,min(5,$rating));
  $db->prepare("INSERT INTO reviews (booking_id, student_id, teacher_id, rating, comment) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating), comment=VALUES(comment)")
    ->execute([$booking_id, $_SESSION['user_id'], $b['teacher_id'], $rating, $comment]);
  $msg='Köszönjük az értékelést!';
}
$pageTitle='Értékelés';
require __DIR__ . '/includes/header.php';
?>
<h3>Tanár értékelése – <?= e($b['teacher_name']) ?></h3>
<?php if($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<div class="card shadow-sm col-md-6"><div class="card-body">
<form method="post">
<label>Értékelés (1-5)</label>
<select name="rating" class="form-select mb-2">
  <option value="5">★★★★★ 5</option>
  <option value="4">★★★★ 4</option>
  <option value="3">★★★ 3</option>
  <option value="2">★★ 2</option>
  <option value="1">★ 1</option>
</select>
<label>Megjegyzés</label>
<textarea name="comment" class="form-control mb-3"></textarea>
<button class="btn btn-primary">Beküldés</button>
</form>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
