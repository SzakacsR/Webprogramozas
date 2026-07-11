<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin']);
require_once __DIR__ . '/../includes/Database.php';

$db = Database::getInstance()->getConnection();

// Get all teachers
$stmt = $db->query("SELECT id, name FROM users WHERE role = 'teacher'");
$teachers = $stmt->fetchAll();

if (empty($teachers)) {
    flash('error', 'Nincsenek tanárok az adatbázisban a generáláshoz.');
    header('Location: ' . url('/admin/index.php'));
    exit;
}

$count = 0;
$today = new DateTime();

foreach ($teachers as $t) {
    $teacherId = $t['id'];
    
    // Generate slots for the next 7 days
    for ($i = 1; $i <= 7; $i++) {
        $date = clone $today;
        $date->modify("+{$i} days");
        
        // Skip Sundays
        if ($date->format('N') == 7) {
            continue;
        }
        
        // Standard hours: 10:00, 14:00, 16:00
        $times = ['10:00:00', '14:00:00', '16:00:00'];
        foreach ($times as $time) {
            $startStr = $date->format('Y-m-d') . ' ' . $time;
            $start = new DateTime($startStr);
            $end = clone $start;
            $end->modify("+60 minutes");
            $endStr = $end->format('Y-m-d H:i:s');
            
            // Check if slot already exists for this teacher
            $check = $db->prepare("SELECT COUNT(*) FROM teacher_slots WHERE teacher_id = ? AND start_datetime = ?");
            $check->execute([$teacherId, $startStr]);
            if ($check->fetchColumn() == 0) {
                $stmtInsert = $db->prepare("INSERT INTO teacher_slots (teacher_id, start_datetime, end_datetime) VALUES (?, ?, ?)");
                $stmtInsert->execute([$teacherId, $startStr, $endStr]);
                $count++;
            }
        }
    }
}

flash('success', "Sikeresen generáltunk {$count} új szabad időpontot a tanárokhoz!");
header('Location: ' . url('/admin/index.php'));
exit;
