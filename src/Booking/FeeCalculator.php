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

namespace CourtBook\Booking;

final class FeeCalculator
{
    public static function calculate(float $ratePerHour, int $hours, bool $isMember = false): array
    {
        $hours = max(1, $hours);
        $subtotal = round($ratePerHour * $hours, 2);
        $discount = $isMember ? round($subtotal * 0.10, 2) : 0.00;
        $total = round($subtotal - $discount, 2);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
        ];
    }
}