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

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

$users = require __DIR__ . '/data/users.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

const MAX_LOGIN_ATTEMPTS = 3;
const LOCKOUT_SECONDS = 300; // 5 minutes

$status = $_GET['status'] ?? '';
$emailInput = '';
$errors = [];

$lockoutKey = 'login_lockout';
if (!isset($_SESSION[$lockoutKey]) || !is_array($_SESSION[$lockoutKey])) {
    $_SESSION[$lockoutKey] = ['failures' => 0, 'locked_until' => 0];
}

$now = time();
$lockedUntil = (int)($_SESSION[$lockoutKey]['locked_until'] ?? 0);
$remainingSeconds = max(0, $lockedUntil - $now);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid request token. Please refresh and try again.';
    } else {
        $emailInput = trim((string)($_POST['email'] ?? ''));
        $emailNormalized = strtolower($emailInput);
        $passwordInput = (string)($_POST['password'] ?? '');

        if ($remainingSeconds > 0) {
            $minutes = intdiv($remainingSeconds, 60);
            $seconds = $remainingSeconds % 60;
            $errors[] = sprintf(
                'Too many failed login attempts. Please wait %d minute(s) and %d second(s).',
                $minutes,
                $seconds
            );
        } elseif ($emailNormalized === '' || $passwordInput === '') {
            $errors[] = 'Please enter both email and password.';
        } else {
            $user = $users[$emailNormalized] ?? null;
            $passwordOk = is_array($user) && password_verify($passwordInput, (string)$user['passwordHash']);

            if ($passwordOk) {
                $_SESSION[$lockoutKey] = ['failures' => 0, 'locked_until' => 0];
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                ];
                $_SESSION['last_activity'] = time();

                write_app_log("Login success for {$user['email']}");
                header('Location: index.php');
                exit;
            }

            $failures = (int)($_SESSION[$lockoutKey]['failures'] ?? 0) + 1;
            if ($failures >= MAX_LOGIN_ATTEMPTS) {
                $_SESSION[$lockoutKey] = [
                    'failures' => 0,
                    'locked_until' => time() + LOCKOUT_SECONDS,
                ];
                $remainingSeconds = LOCKOUT_SECONDS;
                write_app_log("Login locked for {$emailNormalized} (3 failed attempts)");
                $errors[] = 'Too many failed login attempts. Login is blocked for 5 minute(s) and 0 second(s).';
            } else {
                $_SESSION[$lockoutKey]['failures'] = $failures;
                write_app_log("Failed login attempt ({$failures}/3) for {$emailNormalized}");
                $errors[] = 'Invalid email or password.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3">Sign In to CourtBook</h1>

                <?php if ($status === 'timeout'): ?>
                    <div class="alert alert-warning">
                        Your session expired due to inactivity. Please log in again.
                    </div>
                <?php endif; ?>

                <?php if ($remainingSeconds > 0): ?>
                    <div class="alert alert-danger">
                        Login blocked. Remaining waiting time:
                        <strong><?= intdiv($remainingSeconds, 60) ?>m <?= $remainingSeconds % 60 ?>s</strong>.
                    </div>
                <?php endif; ?>

                <?php if ($errors !== []): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="login.php" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="<?= e($emailInput) ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <hr>
                <p class="small text-muted mb-0">
                    Test accounts are listed in <code>README.md</code>.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>