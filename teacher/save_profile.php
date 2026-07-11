<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['teacher','admin']);
require_once __DIR__ . '/../includes/Teacher.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $subject = trim($_POST['subject'] ?? '');
  $years = (int)($_POST['years_experience'] ?? 0);
  $bio = trim($_POST['bio'] ?? '');
  $hourly = (float)($_POST['hourly_rate'] ?? 0);
  $t = new Teacher();
  $t->upsertProfile($_SESSION['user_id'], $subject, $years, $bio, $hourly);
}
header('Location: ' . url('/profile.php'));
exit;
