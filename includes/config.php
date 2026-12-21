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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const APP_NAME = 'CourtBook';
const STUDENT_ID = '18DIT25F1015';
const LOG_FILE = __DIR__ . '/../logs/app.log';
const COURTBOOK_LOG_FILE = LOG_FILE;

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
    file_put_contents(COURTBOOK_LOG_FILE, $line, FILE_APPEND | LOCK_EX);
}