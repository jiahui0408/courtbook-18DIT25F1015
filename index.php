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
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use CourtBook\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';
$errors = [];
$bookingResult = null;

$sampleCourt = $courts['C01'] ?? reset($courts);
$sampleCalc = $sampleCourt
    ? FeeCalculator::calculate((float)$sampleCourt['peakRate'], 3, true)
    : null;

$input = [
    'customer_name' => '',
    'court_id' => array_key_first($courts),
    'booking_date' => date('Y-m-d'),
    'hours' => '1',
    'member' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid CSRF token. Please refresh and try again.';
    }

    $input['customer_name'] = trim((string)($_POST['customer_name'] ?? ''));
    $input['court_id'] = (string)($_POST['court_id'] ?? '');
    $input['booking_date'] = trim((string)($_POST['booking_date'] ?? ''));
    $input['hours'] = trim((string)($_POST['hours'] ?? '1'));
    $input['member'] = isset($_POST['member']);

    if ($input['customer_name'] === '' || mb_strlen($input['customer_name']) < 2) {
        $errors[] = 'Please enter a valid customer name (at least 2 characters).';
    }

    if (!isset($courts[$input['court_id']])) {
        $errors[] = 'Please select a valid court.';
    }

    $dateObj = DateTime::createFromFormat('Y-m-d', $input['booking_date']);
    if (!$dateObj || $dateObj->format('Y-m-d') !== $input['booking_date']) {
        $errors[] = 'Please enter a valid booking date.';
    }

    $hoursInt = filter_var($input['hours'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 8],
    ]);
    if ($hoursInt === false) {
        $errors[] = 'Duration must be an integer between 1 and 8 hours.';
    }

    if ($errors === []) {
        $court = $courts[$input['court_id']];
        $calc = FeeCalculator::calculate((float)$court['normalRate'], (int)$hoursInt, $input['member']);

        $bookingResult = [
            'customer_name' => $input['customer_name'],
            'court_name' => $court['name'],
            'booking_date' => $input['booking_date'],
            'hours' => (int)$hoursInt,
            'member' => $input['member'],
            'subtotal' => $calc['subtotal'],
            'discount' => $calc['discount'],
            'total' => $calc['total'],
        ];

        write_app_log(sprintf(
            'BOOKING | user=%s | court=%s | date=%s | hours=%d | total=%.2f',
            $input['customer_name'],
            $court['name'],
            $input['booking_date'],
            $hoursInt,
            $calc['total']
        ));
    }
}

$pageTitle = 'CourtBook - Courts';
require __DIR__ . '/includes/header.php';
?>

<h1>CourtBook - Courts</h1>

<div class="alert-info">
    <?php if ($sampleCourt && $sampleCalc): ?>
        Sample calculation (<?= e($sampleCourt['id']) ?> <?= e($sampleCourt['name']) ?>, 16:00, 3 hours with peak &amp; 10% discount):
        <strong>RM <?= e(number_format((float)$sampleCalc['total'], 2)) ?></strong>
    <?php else: ?>
        Sample calculation: Unable to calculate sample fee at this moment.
    <?php endif; ?>
</div>

<div class="grid">
    <?php foreach ($courts as $court): ?>
        <div class="card">
            <h2><?= e($court['name']) ?></h2>
            <div>ID: <?= e($court['id']) ?></div>
            <div>Type: <?= e($court['type']) ?></div>
            <div>Normal: RM <?= e(number_format((float)$court['normalRate'], 2)) ?>/hr</div>
            <div>Peak (17:00-22:00): RM <?= e(number_format((float)$court['peakRate'], 2)) ?>/hr</div>
        </div>
    <?php endforeach; ?>
</div>

<h2>Book a Court</h2>

<?php if ($errors !== []): ?>
    <div class="alert-error">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($bookingResult !== null): ?>
    <div class="alert-ok">
        <strong>Booking Confirmed</strong><br>
        Customer: <?= e($bookingResult['customer_name']) ?><br>
        Court: <?= e($bookingResult['court_name']) ?><br>
        Date: <?= e($bookingResult['booking_date']) ?><br>
        Duration: <?= e((string)$bookingResult['hours']) ?> hour(s)<br>
        Subtotal: RM <?= e(number_format($bookingResult['subtotal'], 2)) ?><br>
        Member Discount: -RM <?= e(number_format($bookingResult['discount'], 2)) ?><br>
        <strong>Total Payable: RM <?= e(number_format($bookingResult['total'], 2)) ?></strong>
    </div>
<?php endif; ?>

<form method="post" action="index.php" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="field">
        <label for="customer_name">Customer Name</label>
        <input id="customer_name" name="customer_name" type="text" value="<?= e($input['customer_name']) ?>" required>
    </div>

    <div class="field">
        <label for="court_id">Court</label>
        <select id="court_id" name="court_id">
            <?php foreach ($courts as $id => $court): ?>
                <option value="<?= e($id) ?>" <?= $input['court_id'] === $id ? 'selected' : '' ?>>
                    <?= e($court['name']) ?> (RM <?= e(number_format((float)$court['normalRate'], 2)) ?>/hr)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="field">
        <label for="booking_date">Booking Date</label>
        <input id="booking_date" name="booking_date" type="date" value="<?= e($input['booking_date']) ?>" required>
    </div>

    <div class="field">
        <label for="hours">Hours (1-8)</label>
        <input id="hours" name="hours" type="number" min="1" max="8" value="<?= e($input['hours']) ?>" required>
    </div>

    <div class="field">
        <label>
            <input type="checkbox" name="member" value="1" <?= $input['member'] ? 'checked' : '' ?>>
            Member (10% discount)
        </label>
    </div>

    <button type="submit">Submit Booking</button>
</form>

<?php
require __DIR__ . '/includes/footer.php';