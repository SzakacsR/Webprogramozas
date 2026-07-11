<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/Booking.php';
if(!isLoggedIn()){ jsonResponse(['success'=>false,'message'=>'Login required'],401); }
$input = json_decode(file_get_contents('php://input'), true);
$booking_id = (int)($input['booking_id'] ?? 0);
$model = new Booking();
$res = $model->cancel($booking_id, $_SESSION['user_id'], $_SESSION['role']);
jsonResponse($res, $res['success']?200:400);
