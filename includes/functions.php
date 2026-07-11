<?php
/**
 * Helper functions
 * All code in English, comments required
 */
session_start();

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

function requireRole(array $allowedRoles): void {
    requireLogin();
    if (!in_array($_SESSION['role'] ?? '', $allowedRoles)) {
        http_response_code(403);
        die('Hozzáférés megtagadva.');
    }
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function generateToken(int $length = 32): string {
    return bin2hex(random_bytes($length));
}

function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function generateBookingCode(): string {
    return strtoupper(substr(bin2hex(random_bytes(5)), 0, 10));
}

function generateMeetingLink(string $code): string {
    // Simple Jitsi meeting room
    return 'https://meet.jit.si/TutorBooking-' . $code;
}

function flash(string $key, string $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return;
    }
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function url(string $path = ''): string {
    static $baseUrl = null;
    if ($baseUrl === null) {
        $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
        $publicHtml = str_replace('\\', '/', realpath(__DIR__ . '/..'));
        
        $docRoot = rtrim($docRoot, '/');
        $publicHtml = rtrim($publicHtml, '/');
        
        if (stripos($publicHtml, $docRoot) === 0) {
            $baseUrl = substr($publicHtml, strlen($docRoot));
        } else {
            $baseUrl = '';
        }
        $baseUrl = '/' . ltrim(str_replace('\\', '/', $baseUrl), '/');
        $baseUrl = rtrim($baseUrl, '/');
    }
    
    $cleanPath = ltrim($path, '/');
    if ($cleanPath === '') {
        return $baseUrl . '/';
    }
    return $baseUrl . '/' . $cleanPath;
}

