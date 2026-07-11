<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin']);
require_once __DIR__ . '/../includes/Database.php';
$id = (int)($_GET['id'] ?? 0);
$db = Database::getInstance()->getConnection();
$db->prepare("UPDATE users SET is_blocked=0, negative_points=0 WHERE id=?")->execute([$id]);
flash('success','Fiók feloldva.');
header('Location: ' . url('/admin/index.php'));
exit;
