<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin']);
$pageTitle='Összes foglalás';
require_once __DIR__ . '/../includes/Database.php';
$db=Database::getInstance()->getConnection();
$rows=$db->query("SELECT b.*, s.name AS student_name, t.name AS teacher_name FROM bookings b JOIN users s ON s.id=b.student_id JOIN users t ON t.id=b.teacher_id ORDER BY b.start_datetime DESC")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h3>Összes foglalási adat</h3>
<div class="card shadow-sm"><div class="card-body table-responsive">
<table class="table table-sm">
<tr><th>Kód</th><th>Diák</th><th>Tanár</th><th>Időpont</th><th>Státusz</th><th>Meeting</th></tr>
<?php foreach($rows as $r): ?>
<tr>
<td><code><?= e($r['booking_code']) ?></code></td>
<td><?= e($r['student_name']) ?></td>
<td><?= e($r['teacher_name']) ?></td>
<td><?= e($r['start_datetime']) ?></td>
<td>
  <?php
  $statusMap = ['pending'=>'Függőben','confirmed'=>'Elfogadva','cancelled'=>'Visszautasítva','completed'=>'Teljesítve','no_show'=>'No-show'];
  echo e($statusMap[$r['status']] ?? $r['status']);
  ?>
</td>
<td><a href="<?= e($r['meeting_link']) ?>" target="_blank">link</a></td>
</tr>
<?php endforeach; ?>
</table>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
