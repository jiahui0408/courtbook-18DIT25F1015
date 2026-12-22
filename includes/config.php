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

const APP_NAME = 'CourtBook';
const STUDENT_ID = '18DIT25F1015';
const LOG_FILE = __DIR__ . '/../logs/app.log';
const COURTBOOK_LOG_FILE = LOG_FILE;
const SESSION_TIMEOUT_SECONDS = 600; // 10 minutes; shorten temporarily while testing Q1(f)

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function write_app_log(string $message): void
{
    $dir = dirname(COURTBOOK_LOG_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $line = sprintf("[%s] %s%s", date('Y-m-d H:i:s'), $message, PHP_EOL);
    error_log($line, 3, COURTBOOK_LOG_FILE);
}