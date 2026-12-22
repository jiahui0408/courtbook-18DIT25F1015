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

namespace App\Booking;

use InvalidArgumentException;

final class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        if (!isset($this->courts[$courtId])) {
            throw new InvalidArgumentException("Invalid court ID: {$courtId}");
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException('Booking duration must be between 1 and 4 hours.');
        }

        if (!preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime)) {
            throw new InvalidArgumentException('Start time must be a full hour between 08:00 and 21:00.');
        }

        $startHour = (int)substr($startTime, 0, 2);
        $endHour = $startHour + $hours;

        if ($startHour < 8 || $endHour > 22) {
            throw new InvalidArgumentException('Booking must start from 08:00 and end by 22:00.');
        }

        $court = $this->courts[$courtId];
        $normalRate = (float)$court['normalRate'];
        $peakRate = (float)$court['peakRate'];

        $subtotal = 0.0;
        for ($h = $startHour; $h < $endHour; $h++) {
            if ($h >= 17 && $h < 22) {
                $subtotal += $peakRate;
            } else {
                $subtotal += $normalRate;
            }
        }

        if ($hours >= 3) {
            $subtotal *= 0.90;
        }

        return round($subtotal, 2);
    }
}