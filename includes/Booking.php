<?php
require_once __DIR__ . '/Database.php';

class Booking {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // check overlapping
    public function isSlotAvailable(int $teacherId, string $start, string $end): bool {
        $sql = "SELECT COUNT(*) FROM bookings 
                WHERE teacher_id = ? 
                AND status IN ('pending','confirmed')
                AND NOT (end_datetime <= ? OR start_datetime >= ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$teacherId, $start, $end]);
        return $stmt->fetchColumn() == 0;
    }

    public function create(int $studentId, int $teacherId, string $startDatetime, int $duration): array {
        $start = new DateTime($startDatetime);
        $end = clone $start;
        $end->modify("+{$duration} minutes");
        $startStr = $start->format('Y-m-d H:i:s');
        $endStr = $end->format('Y-m-d H:i:s');

        if ($start < new DateTime()) {
            return ['success'=>false, 'message'=>'Múltbeli időpont nem foglalható.'];
        }

        if (!$this->isSlotAvailable($teacherId, $startStr, $endStr)) {
            return ['success'=>false, 'message'=>'Ez az időpont már foglalt vagy átfedésben van.'];
        }

        // check teacher availability slot exists (optional)
        $code = strtoupper(substr(bin2hex(random_bytes(5)),0,10));
        $meeting = 'https://meet.jit.si/TutorBooking-' . $code;

        $stmt = $this->db->prepare("INSERT INTO bookings (student_id, teacher_id, start_datetime, end_datetime, duration, status, booking_code, meeting_link) VALUES (?,?,?,?,?, 'pending', ?, ?)");
        $stmt->execute([$studentId, $teacherId, $startStr, $endStr, $duration, $code, $meeting]);
        $bookingId = $this->db->lastInsertId();

        // Generate notifications
        require_once __DIR__ . '/Notification.php';
        $notif = new Notification();
        $notif->add($studentId, "Foglalás elküldve", "Sikeresen kezdeményezted az órafoglalást. Kód: $code. Várakozás a tanár jóváhagyására.");
        $notif->add($teacherId, "Új foglalási kérelem", "Egy új diák órát foglalt nálad ($startStr). Kód: $code.");

        return ['success'=>true, 'booking_id'=>$bookingId, 'code'=>$code, 'meeting_link'=>$meeting];
    }

    public function getUserBookings(int $userId, string $role): array {
        if ($role === 'teacher') {
            $sql = "SELECT b.*, u.name AS student_name, u.email AS student_email 
                    FROM bookings b JOIN users u ON u.id = b.student_id 
                    WHERE b.teacher_id = ? ORDER BY b.start_datetime DESC";
        } else {
            $sql = "SELECT b.*, u.name AS teacher_name, u.email AS teacher_email, tp.subject
                    FROM bookings b JOIN users u ON u.id = b.teacher_id 
                    LEFT JOIN teachers_profile tp ON tp.user_id = b.teacher_id
                    WHERE b.student_id = ? ORDER BY b.start_datetime DESC";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function cancel(int $bookingId, int $userId, string $role): array {
        $stmt = $this->db->prepare("SELECT * FROM bookings WHERE id = ?");
        $stmt->execute([$bookingId]);
        $b = $stmt->fetch();
        if (!$b) return ['success'=>false,'message'=>'Foglalás nem található'];
        if ($role === 'student' && $b['student_id'] != $userId) {
            return ['success'=>false,'message'=>'Nincs jogosultság'];
        }
        if ($role === 'teacher' && $b['teacher_id'] != $userId) {
            return ['success'=>false,'message'=>'Nincs jogosultság'];
        }
        $start = new DateTime($b['start_datetime']);
        $now = new DateTime();
        $diffHours = ($start->getTimestamp() - $now->getTimestamp()) / 3600;
        if ($diffHours < 6) {
            return ['success'=>false,'message'=>'Lemondás csak legalább 6 órával előtte lehetséges.'];
        }
        $stmt = $this->db->prepare("UPDATE bookings SET status='cancelled' WHERE id=?");
        $stmt->execute([$bookingId]);

        // Notify other party
        require_once __DIR__ . '/Notification.php';
        $notif = new Notification();
        $otherPartyId = ($role === 'student') ? $b['teacher_id'] : $b['student_id'];
        $cancellerRole = ($role === 'student') ? "A diák" : "A tanár";
        $notif->add($otherPartyId, "Óra lemondva", "$cancellerRole lemondta a(z) {$b['start_datetime']} időpontra tervezett órát.");

        return ['success'=>true];
    }

    public function updateStatus(int $bookingId, int $teacherId, string $status, string $notes = null): bool {
        $allowed = ['pending','confirmed','cancelled','completed','no_show'];
        if (!in_array($status, $allowed)) return false;

        $stmtB = $this->db->prepare("SELECT student_id, start_datetime FROM bookings WHERE id=? AND teacher_id=?");
        $stmtB->execute([$bookingId, $teacherId]);
        $b = $stmtB->fetch();
        if (!$b) return false;

        if ($notes !== null) {
            $stmt = $this->db->prepare("UPDATE bookings SET status=?, notes=? WHERE id=? AND teacher_id=?");
            $res = $stmt->execute([$status, $notes, $bookingId, $teacherId]);
        } else {
            $stmt = $this->db->prepare("UPDATE bookings SET status=? WHERE id=? AND teacher_id=?");
            $res = $stmt->execute([$status, $bookingId, $teacherId]);
        }

        if ($res) {
            require_once __DIR__ . '/Notification.php';
            $notif = new Notification();
            
            $statusNames = [
                'pending' => 'Függőben',
                'confirmed' => 'Elfogadva',
                'cancelled' => 'Visszautasítva',
                'completed' => 'Teljesítve',
                'no_show' => 'Távol maradt'
            ];
            $statusName = $statusNames[$status] ?? $status;
            $msg = "A(z) {$b['start_datetime']} időpontra szóló órád állapota frissült: **$statusName**.";
            if ($notes) {
                $msg .= " Tanári megjegyzés: " . $notes;
            }
            $notif->add($b['student_id'], "Foglalás állapota frissült", $msg);
        }

        return $res;
    }

    public function findByCode(string $code): ?array {
        $stmt = $this->db->prepare("SELECT b.*, s.name AS student_name, t.name AS teacher_name 
            FROM bookings b 
            JOIN users s ON s.id=b.student_id 
            JOIN users t ON t.id=b.teacher_id 
            WHERE booking_code=?");
        $stmt->execute([$code]);
        return $stmt->fetch() ?: null;
    }
}
