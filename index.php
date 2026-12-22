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

$courts = require __DIR__ . '/data/courts.php';
$user = current_user();
$cartCount = is_array($_SESSION['cart'] ?? null) ? count($_SESSION['cart']) : 0;

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">CourtBook — Available Courts</h1>
        <p class="text-muted mb-0">
            <?php if ($user !== null): ?>
                Signed in as <strong><?= e($user['name']) ?></strong> (<?= e($user['email']) ?>)
            <?php else: ?>
                Please <a href="login.php">log in</a> to book courts and manage your cart.
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex gap-2 mt-2 mt-md-0">
        <a href="booking_form.php" class="btn btn-primary">Book a Court</a>
        <a href="cart.php" class="btn btn-outline-secondary">Cart (<?= $cartCount ?>)</a>
        <?php if ($user !== null): ?>
            <a href="logout.php" class="btn btn-outline-danger">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline-primary">Login</a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <?php foreach ($courts as $court): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h2 class="h5 card-title mb-0"><?= e((string)$court['name']) ?></h2>
                        <span class="badge bg-secondary"><?= e((string)$court['type']) ?></span>
                    </div>
                    <p class="text-muted small mb-2">Court ID: <?= e((string)$court['id']) ?></p>
                    <ul class="list-unstyled small mb-4">
                        <li>Normal Rate: <strong>RM <?= number_format((float)$court['normalRate'], 2) ?></strong> / hr</li>
                        <li>Peak Rate (17:00–22:00): <strong>RM <?= number_format((float)$court['peakRate'], 2) ?></strong> / hr</li>
                        <li>Discount: <strong>10% off</strong> for 3+ hours</li>
                    </ul>
                    <div class="mt-auto">
                        <a href="booking_form.php" class="btn btn-sm btn-outline-primary w-100">Select & Book</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>