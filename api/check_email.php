<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/User.php';
header('Content-Type: application/json; charset=utf-8');
$input = json_decode(file_get_contents('php://input'), true);
$email = strtolower(trim($input['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['exists'=>false, 'valid'=>false]);
}
$u = new User();
$exists = $u->findByEmail($email) !== null;
jsonResponse(['exists'=>$exists, 'valid'=>true]);
