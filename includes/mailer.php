<?php
/**
 * Mail helper using PHPMailer
 */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

function send_email(string $to, string $subject, string $htmlBody, string $altBody = ''): bool {
    // If running on localhost, bypass actual sending to prevent connection timeouts and write to log file
    if (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'localhost') {
        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        $logFile = $logDir . '/emails.log';
        $logContent = "[" . date('Y-m-d H:i:s') . "] TO: $to\nSUBJECT: $subject\nBODY:\n$htmlBody\n------------------------------------------------------------\n\n";
        @file_put_contents($logFile, $logContent, FILE_APPEND);
        return true;
    }

    $mail = new PHPMailer(true);
    try {
        // For student server: use mail() transport
        $mail->isMail();
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags($htmlBody);
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mail error: {$mail->ErrorInfo}");
        return false;
    }
}

function send_activation_email(string $email, string $name, string $token): bool {
    $link = SITE_URL . '/activate.php?token=' . urlencode($token);
    $subject = 'Fiók aktiválás - TutorBooking';
    $body = "
    <h2>Kedves ".e($name)."!</h2>
    <p>Köszönjük a regisztrációt a TutorBooking rendszerbe.</p>
    <p>Kérjük aktiváld a fiókod az alábbi linkre kattintva:</p>
    <p><a href='{$link}'>{$link}</a></p>
    <p>Ha nem te regisztráltál, hagyd figyelmen kívül ezt az emailt.</p>
    ";
    return send_email($email, $subject, $body);
}

function send_booking_email(string $email, string $name, string $bookingCode, string $dateTime, string $teacherName, string $meetingLink): bool {
    $subject = 'Sikeres órafoglalás - ' . $bookingCode;
    $body = "
    <h2>Kedves ".e($name)."!</h2>
    <p>Sikeresen lefoglaltad az órát.</p>
    <ul>
      <li><strong>Foglalási kód:</strong> {$bookingCode}</li>
      <li><strong>Tanár:</strong> ".e($teacherName)."</li>
      <li><strong>Időpont:</strong> ".e($dateTime)."</li>
      <li><strong>Online terem:</strong> <a href='{$meetingLink}'>{$meetingLink}</a></li>
    </ul>
    <p>Lemondás legkésőbb 6 órával az óra előtt lehetséges.</p>
    <p><strong>A foglalási kód egyben belépési link:</strong> <br>
    <a href='".SITE_URL."/booking_view.php?code={$bookingCode}'>".SITE_URL."/booking_view.php?code={$bookingCode}</a></p>
    ";
    return send_email($email, $subject, $body);
}

function send_password_reset_email(string $email, string $token): bool {
    $link = SITE_URL . '/reset_password.php?token=' . urlencode($token);
    $subject = 'Jelszó visszaállítás - TutorBooking';
    $body = "<p>Jelszó visszaállítási kérés érkezett.</p><p><a href='{$link}'>Kattints ide az új jelszó beállításához</a></p><p>A link 1 óráig érvényes.</p>";
    return send_email($email, $subject, $body);
}
