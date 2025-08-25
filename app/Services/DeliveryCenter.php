<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DeliveryRule;
use App\Interfaces\DeliveryFeeCalculatorInterface;

final class DeliveryCenter implements DeliveryFeeCalculatorInterface
{
    public function calculate(float|int $amount): int|float
    {
       $delivery = DeliveryRule::where('min_amount', '<=', $amount)
                ->where(function ($q) use ($amount) {
                    $q->where('max_amount', '>=', $amount)
                        ->orWhereNull('max_amount');
                })
                ->first();

        if (!$delivery) {
            return 0;
        }

        return (float)$delivery->value;
    }
}
