<?php
/**
 * User model - Object Oriented
 */
require_once __DIR__ . '/Database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT u.*, tp.subject, tp.years_experience, tp.bio, tp.hourly_rate 
            FROM users u LEFT JOIN teachers_profile tp ON tp.user_id = u.id WHERE u.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function register(string $name, string $email, string $password, string $phone = '', string $role = 'student'): array {
        if ($this->findByEmail($email)) {
            return ['success' => false, 'message' => 'Ez az e-mail már regisztrálva van.'];
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password_hash, phone, role, activation_token, is_active) VALUES (?, ?, ?, ?, ?, ?, 0)");
        $stmt->execute([$name, $email, $hash, $phone, $role, $token]);
        return ['success' => true, 'user_id' => $this->db->lastInsertId(), 'token' => $token];
    }

    public function activate(string $token): bool {
        $stmt = $this->db->prepare("UPDATE users SET is_active = 1, activation_token = NULL WHERE activation_token = ? AND is_active = 0");
        $stmt->execute([$token]);
        return $stmt->rowCount() > 0;
    }

    public function login(string $email, string $password): array {
        $user = $this->findByEmail($email);
        if (!$user) return ['success' => false, 'message' => 'Hibás bejelentkezési adatok.'];
        if (!$user['is_active']) return ['success' => false, 'message' => 'Fiók nincs aktiválva. Ellenőrizd az email fiókod.'];
        if ($user['is_blocked']) return ['success' => false, 'message' => 'Fiókod blokkolva van (3 no-show). Lépj kapcsolatba az adminnal.'];
        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Hibás bejelentkezési adatok.'];
        }
        return ['success' => true, 'user' => $user];
    }

    public function updateProfile(int $id, string $name, string $phone): bool {
        $stmt = $this->db->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
        return $stmt->execute([$name, $phone, $id]);
    }

    public function changePassword(int $id, string $newPassword): bool {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }

    public function createPasswordReset(string $email): ?string {
        $user = $this->findByEmail($email);
        if (!$user) return null;
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time()+3600);
        $stmt = $this->db->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
        $stmt->execute([$token, $expires, $user['id']]);
        return $token;
    }

    public function resetPassword(string $token, string $newPassword): bool {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        if (!$user) return false;
        $this->changePassword($user['id'], $newPassword);
        $stmt = $this->db->prepare("UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = ?");
        $stmt->execute([$user['id']]);
        return true;
    }

    public function addNegativePoint(int $userId): int {
        $stmt = $this->db->prepare("UPDATE users SET negative_points = negative_points + 1 WHERE id = ?");
        $stmt->execute([$userId]);
        $stmt = $this->db->prepare("SELECT negative_points FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $points = (int)$stmt->fetchColumn();
        if ($points >= 3) {
            $stmt = $this->db->prepare("UPDATE users SET is_blocked = 1 WHERE id = ?");
            $stmt->execute([$userId]);
        }
        return $points;
    }
}
