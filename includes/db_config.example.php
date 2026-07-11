<?php
/**
 * Database configuration template
 * Copy this file to db_config.php and fill in your local connection parameters.
 * Uses PDO extension
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
define('DB_CHARSET', 'utf8mb4');

// Site config
define('SITE_URL', 'http://localhost/khl_tutoring');
define('SITE_NAME', 'TutorBooking - Online Órafoglaló');

// Email config (PHPMailer)
define('MAIL_FROM', 'noreply@yourdomain.com');
define('MAIL_FROM_NAME', 'TutorBooking');
