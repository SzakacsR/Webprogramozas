<?php
require_once __DIR__ . '/Database.php';

class Teacher {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(array $filters = []): array {
        $where = ["u.role='teacher'", "u.is_active=1", "u.is_blocked=0"];
        $params = [];
        
        if (!empty($filters['subjects'])) {
            $inQuery = implode(',', array_fill(0, count($filters['subjects']), '?'));
            $where[] = "tp.subject IN ($inQuery)";
            foreach ($filters['subjects'] as $sub) {
                $params[] = $sub;
            }
        }
        
        $whereSql = implode(" AND ", $where);
        
        $sql = "SELECT u.id, u.name, u.email, tp.subject, tp.years_experience, tp.bio, tp.hourly_rate,
                COALESCE(AVG(r.rating),0) AS rating_avg, COUNT(r.id) AS rating_count
                FROM users u
                LEFT JOIN teachers_profile tp ON tp.user_id = u.id
                LEFT JOIN reviews r ON r.teacher_id = u.id
                WHERE $whereSql
                GROUP BY u.id
                ORDER BY rating_avg DESC";
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAvailability(int $teacherId): array {
        $stmt = $this->db->prepare("SELECT * FROM teacher_slots WHERE teacher_id = ? AND start_datetime > NOW() ORDER BY start_datetime ASC");
        $stmt->execute([$teacherId]);
        return $stmt->fetchAll();
    }

    public function addSlot(int $teacherId, string $start, string $end): bool {
        $stmt = $this->db->prepare("INSERT INTO teacher_slots (teacher_id, start_datetime, end_datetime) VALUES (?,?,?)");
        return $stmt->execute([$teacherId, $start, $end]);
    }

    public function deleteSlot(int $slotId, int $teacherId): bool {
        $stmt = $this->db->prepare("DELETE FROM teacher_slots WHERE id = ? AND teacher_id = ?");
        return $stmt->execute([$slotId, $teacherId]);
    }

    public function upsertProfile(int $userId, string $subject, int $years, string $bio, float $hourly): bool {
        $stmt = $this->db->prepare("INSERT INTO teachers_profile (user_id, subject, years_experience, bio, hourly_rate)
            VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE subject=VALUES(subject), years_experience=VALUES(years_experience), bio=VALUES(bio), hourly_rate=VALUES(hourly_rate)");
        return $stmt->execute([$userId, $subject, $years, $bio, $hourly]);
    }

    public function getActiveSubjects(): array {
        $sql = "SELECT DISTINCT tp.subject 
                FROM teachers_profile tp
                JOIN users u ON u.id = tp.user_id
                WHERE u.role='teacher' AND u.is_active=1 AND u.is_blocked=0 AND tp.subject != '' AND tp.subject IS NOT NULL
                ORDER BY tp.subject ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }
}
