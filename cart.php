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
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/includes/auth.php';

require_login();

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$errors = [];
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid request token. Please refresh and try again.';
    } else {
        $action = (string)($_POST['action'] ?? '');
        if ($action === 'remove') {
            $removeId = (string)($_POST['booking_id'] ?? '');
            $beforeCount = count($_SESSION['cart']);
            $_SESSION['cart'] = array_values(array_filter(
                $_SESSION['cart'],
                static fn(array $item): bool => ($item['id'] ?? '') !== $removeId
            ));
            if (count($_SESSION['cart']) < $beforeCount) {
                $notice = 'Booking removed from cart.';
            }
        } elseif ($action === 'clear') {
            $_SESSION['cart'] = [];
            $notice = 'Cart cleared.';
        }
    }
}

$cart = $_SESSION['cart'];
$totalFee = 0.0;
foreach ($cart as $item) {
    $totalFee += (float)($item['fee'] ?? 0.0);
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Booking Cart</h1>
    <a href="booking_form.php" class="btn btn-primary btn-sm">+ Add Booking</a>
</div>

<?php if ($notice !== ''): ?>
    <div class="alert alert-info"><?= e($notice) ?></div>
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

<?php if ($cart === []): ?>
    <div class="alert alert-secondary">
        Your booking cart is currently empty. <a href="booking_form.php">Book a court now</a>.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Hours</th>
                    <th class="text-end">Fee (RM)</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $idx => $item): ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><?= e((string)($item['courtName'] ?? '')) ?></td>
                        <td><?= e((string)($item['date'] ?? '')) ?></td>
                        <td><?= e((string)($item['startTime'] ?? '')) ?> - <?= e((string)($item['endTime'] ?? '')) ?></td>
                        <td><?= (int)($item['hours'] ?? 0) ?></td>
                        <td class="text-end"><?= number_format((float)($item['fee'] ?? 0.0), 2) ?></td>
                        <td class="text-center">
                            <form method="post" action="cart.php" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="booking_id" value="<?= e((string)($item['id'] ?? '')) ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Total Fee</th>
                    <th class="text-end">RM <?= number_format($totalFee, 2) ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <form method="post" action="cart.php" class="mt-2">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="clear">
        <button type="submit" class="btn btn-outline-secondary btn-sm">Clear Cart</button>
    </form>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
