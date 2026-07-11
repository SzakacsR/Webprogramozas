<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['teacher']);
require_once __DIR__ . '/../includes/Teacher.php';
$id=(int)($_GET['id']??0);
$t=new Teacher();
$t->deleteSlot($id, $_SESSION['user_id']);
header('Location: ' . url('/teacher/dashboard.php'));
exit;
