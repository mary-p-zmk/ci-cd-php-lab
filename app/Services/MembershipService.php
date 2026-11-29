<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

class MembershipService
{
    public static function calculateMembershipCost(
        float $price,
        int $months
    ): float {
        if ($price < 0 || $months <= 0) {
            throw new InvalidArgumentException(
                'Некоректна вартість або кількість місяців.'
            );
        }

        return $price * $months;
    }

    public static function applyDiscount(
        float $price,
        float $discount
    ): float {
        if ($price < 0 || $discount < 0 || $discount > 100) {
            throw new InvalidArgumentException(
                'Некоректна вартість або розмір знижки.'
            );
        }

        return $price * (1 - $discount / 100);
    }
}
