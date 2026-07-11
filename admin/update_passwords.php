<?php
// One-time helper to set correct test passwords
require_once __DIR__ . '/../includes/Database.php';
$db = Database::getInstance()->getConnection();
$map = [
  'admin@khl.local' => 'Admin123!',
  'teacher1@khl.local' => 'Teacher123!',
  'teacher2@khl.local' => 'Teacher123!',
  'student@khl.local' => 'Student123!'
];
foreach($map as $email=>$pwd){
  $hash = password_hash($pwd, PASSWORD_BCRYPT);
  $stmt=$db->prepare("UPDATE users SET password_hash=? WHERE email=?");
  $stmt->execute([$hash,$email]);
}
echo "Passwords updated.<br>admin@khl.local / Admin123!<br>teacher1@khl.local / Teacher123!<br>student@khl.local / Student123!";
