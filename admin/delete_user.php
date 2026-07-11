<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin']);
require_once __DIR__ . '/../includes/Database.php';
$id=(int)($_GET['id']??0);
$db=Database::getInstance()->getConnection();
$db->prepare("DELETE FROM users WHERE id=? AND role != 'admin'")->execute([$id]);
flash('success','Törölve (ha nem admin volt).');
header('Location: ' . url('/admin/index.php'));
exit;
