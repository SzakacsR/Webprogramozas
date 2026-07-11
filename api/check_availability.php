<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/Booking.php';
header('Content-Type: application/json; charset=utf-8');
$input = json_decode(file_get_contents('php://input'), true);
$teacher_id = (int)($input['teacher_id'] ?? 0);
$start = $input['start_datetime'] ?? '';
$duration = (int)($input['duration'] ?? 60);
if (!$teacher_id || !$start) { jsonResponse(['available'=>false,'error'=>'missing'],400); }
$startDt = new DateTime(str_replace('T',' ', $start));
$endDt = clone $startDt; $endDt->modify("+{$duration} minutes");
$booking = new Booking();
$available = $booking->isSlotAvailable($teacher_id, $startDt->format('Y-m-d H:i:s'), $endDt->format('Y-m-d H:i:s'));
jsonResponse(['available'=>$available, 'start'=>$startDt->format('c'), 'end'=>$endDt->format('c')]);
