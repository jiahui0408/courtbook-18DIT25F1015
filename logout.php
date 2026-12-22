<?php
declare(strict_types=1);

/*
- Full Name: NG JIA HUI
- Student Reg. Number: 18DIT25F1015
- Class: SW4_G2
- Track & Group: G2
- Course: DFP40443 - Full Stack Web Development
- Assessment: Practical Work 1
- Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    $email = $_SESSION['user']['email'] ?? 'unknown';
    write_app_log("Logout for {$email}");
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'] ?: '/',
            'domain' => $params['domain'] ?: '',
            'secure' => (bool)$params['secure'],
            'httponly' => true,
            'samesite' => $params['samesite'] ?: 'Lax',
        ]
    );
}

session_destroy();

header('Location: login.php');
exit;