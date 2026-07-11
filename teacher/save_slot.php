<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['teacher']);
require_once __DIR__ . '/../includes/Teacher.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $start = str_replace('T',' ', $_POST['start'] ?? '');
  $end = str_replace('T',' ', $_POST['end'] ?? '');
  if ($start && $end) {
    $t = new Teacher();
    $t->addSlot($_SESSION['user_id'], $start, $end);
  }
}
header('Location: ' . url('/teacher/dashboard.php'));
exit;
