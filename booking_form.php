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
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use App\Booking\FeeCalculator;

require_login();

$courts = require __DIR__ . '/data/courts.php';
$calculator = new FeeCalculator($courts);

$today = date('Y-m-d');
$preferredCourt = filter_input(INPUT_COOKIE, 'preferred_court', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
if (!isset($courts[$preferredCourt])) {
    $preferredCourt = array_key_first($courts) ?? '';
}

$courtId = $preferredCourt;
$bookingDate = $today;
$startTime = '16:00';
$hours = '3';
$errors = [];
$successMessage = '';
$calculatedFee = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid request token. Please refresh and try again.';
    } else {
        $courtId = trim((string)(filter_input(INPUT_POST, 'court_id', FILTER_UNSAFE_RAW) ?? ''));
        $bookingDate = trim((string)(filter_input(INPUT_POST, 'booking_date', FILTER_UNSAFE_RAW) ?? ''));
        $startTime = trim((string)(filter_input(INPUT_POST, 'start_time', FILTER_UNSAFE_RAW) ?? ''));
        $hoursRaw = trim((string)(filter_input(INPUT_POST, 'hours', FILTER_UNSAFE_RAW) ?? ''));
        $hours = $hoursRaw;

        if (!isset($courts[$courtId])) {
            $errors[] = 'Please select a valid court.';
        }

        $dateObj = DateTime::createFromFormat('Y-m-d', $bookingDate);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $bookingDate) {
            $errors[] = 'Please enter a valid booking date.';
        } elseif ($bookingDate < $today) {
            $errors[] = 'Booking date cannot be in the past.';
        }

        if (!preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime)) {
            $errors[] = 'Start time must be on the hour between 08:00 and 21:00.';
        }

        $hoursValidated = filter_var($hoursRaw, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 4],
        ]);
        if ($hoursValidated === false) {
            $errors[] = 'Duration must be a whole number between 1 and 4 hours.';
        } else {
            $startHour = (int)substr($startTime, 0, 2);
            if ($startHour + $hoursValidated > 22) {
                $errors[] = 'Every booking must end by 22:00.';
            }
        }

        if ($errors === [] && $hoursValidated !== false) {
            try {
                $fee = $calculator->calculateBookingFee($courtId, $startTime, $hoursValidated);
                $calculatedFee = $fee;

                $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
                setcookie('preferred_court', $courtId, [
                    'expires' => time() + (30 * 24 * 60 * 60),
                    'path' => '/',
                    'domain' => '',
                    'secure' => $isHttps,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);

                if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }

                $endHour = (int)substr($startTime, 0, 2) + $hoursValidated;
                $endTime = sprintf('%02d:00', $endHour);

                $_SESSION['cart'][] = [
                    'id' => uniqid('bk_', true),
                    'courtId' => $courtId,
                    'courtName' => $courts[$courtId]['name'],
                    'date' => $bookingDate,
                    'startTime' => $startTime,
                    'endTime' => $endTime,
                    'hours' => $hoursValidated,
                    'fee' => $fee,
                ];

                $successMessage = sprintf(
                    'Booking added to cart! %s on %s (%s - %s, %d hour(s)) — Total Fee: RM %.2f',
                    $courts[$courtId]['name'],
                    $bookingDate,
                    $startTime,
                    $endTime,
                    $hoursValidated,
                    $fee
                );
            } catch (InvalidArgumentException $ex) {
                write_app_log('FeeCalculator error: ' . $ex->getMessage());
                $errors[] = 'Unable to calculate booking fee. Please check your selection and try again.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3">Book a Court</h1>
                <p class="text-muted small">
                    Operating hours: 08:00–22:00 (1–4 full hours). Peak rate applies from 17:00–22:00.
                    Bookings of 3 hours or more get a 10% discount.
                </p>

                <?php if ($successMessage !== ''): ?>
                    <div class="alert alert-success">
                        <?= e($successMessage) ?>
                        <div class="mt-2">
                            <a href="cart.php" class="btn btn-sm btn-success">View Cart</a>
                        </div>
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

                <form method="post" action="booking_form.php" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <div class="mb-3">
                        <label for="court_id" class="form-label">Court</label>
                        <select class="form-select" id="court_id" name="court_id" required>
                            <?php foreach ($courts as $id => $court): ?>
                                <option value="<?= e($id) ?>" <?= $courtId === $id ? 'selected' : '' ?>>
                                    <?= e($court['name']) ?> (<?= e($court['type']) ?>) —
                                    Normal: RM <?= number_format((float)$court['normalRate'], 2) ?>/hr,
                                    Peak: RM <?= number_format((float)$court['peakRate'], 2) ?>/hr
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="booking_date" class="form-label">Booking Date</label>
                        <input
                            type="date"
                            class="form-control"
                            id="booking_date"
                            name="booking_date"
                            value="<?= e($bookingDate) ?>"
                            required
                        >
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Start Time</label>
                            <select class="form-select" id="start_time" name="start_time" required>
                                <?php for ($h = 8; $h <= 21; $h++): ?>
                                    <?php $timeVal = sprintf('%02d:00', $h); ?>
                                    <option value="<?= e($timeVal) ?>" <?= $startTime === $timeVal ? 'selected' : '' ?>>
                                        <?= e($timeVal) ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="hours" class="form-label">Duration (hours)</label>
                            <input
                                type="number"
                                class="form-control"
                                id="hours"
                                name="hours"
                                min="1"
                                max="4"
                                value="<?= e($hours) ?>"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Calculate Fee & Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>