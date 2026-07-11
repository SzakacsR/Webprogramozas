<?php
$pageTitle = 'Foglalás részletek';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Booking.php';
$code = $_GET['code'] ?? '';
$model = new Booking();
$b = $code ? $model->findByCode($code) : null;
?>
<?php if(!$b): ?>
<div class="alert alert-danger">Foglalás nem található.</div>
<?php else: ?>
<div class="card shadow-sm mx-auto" style="max-width:700px"><div class="card-body">
<h3>Foglalás <?= e($b['booking_code']) ?></h3>
<ul class="list-group list-group-flush">
  <li class="list-group-item"><strong>Diák:</strong> <?= e($b['student_name']) ?></li>
  <li class="list-group-item"><strong>Tanár:</strong> <?= e($b['teacher_name']) ?></li>
  <li class="list-group-item"><strong>Kezdés:</strong> <?= e($b['start_datetime']) ?></li>
  <li class="list-group-item"><strong>Vége:</strong> <?= e($b['end_datetime']) ?></li>
  <li class="list-group-item"><strong>Státusz:</strong> 
    <?php
    $statusMap = ['pending'=>'Függőben','confirmed'=>'Elfogadva','cancelled'=>'Visszautasítva','completed'=>'Teljesítve','no_show'=>'Távol maradt'];
    echo e($statusMap[$b['status']] ?? $b['status']);
    ?>
  </li>
  <li class="list-group-item"><strong>Meeting:</strong> <a href="<?= e($b['meeting_link']) ?>" target="_blank"><?= e($b['meeting_link']) ?></a></li>
  <?php if($b['notes']): ?><li class="list-group-item"><strong>Tanári jegyzet:</strong> <?= nl2br(e($b['notes'])) ?></li><?php endif; ?>
</ul>
<p class="mt-3 text-muted small">Ez a kód linkként működik az időpont és a felhasználó között – projekt követelmény.</p>
</div></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
