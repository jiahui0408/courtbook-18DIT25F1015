<?php
declare(strict_types=1);

/*
 * Full Name: NG JIA HUI
 * Student Reg. Number: 18DIT25F1015
 * Class: SW4_G2
 * Track & Group: G2
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/config.php';

function is_logged_in(): bool
{
    return !empty($_SESSION['user']) && is_array($_SESSION['user']);
}

function current_user(): ?array
{
    return is_logged_in() ? $_SESSION['user'] : null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }

    $now = time();
    $lastActivity = (int)($_SESSION['last_activity'] ?? 0);

    if ($lastActivity > 0 && ($now - $lastActivity) > SESSION_TIMEOUT_SECONDS) {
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

        header('Location: login.php?status=timeout');
        exit;
    }

    $_SESSION['last_activity'] = $now;
}