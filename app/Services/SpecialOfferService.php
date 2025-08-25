<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CartItem;

final class SpecialOfferService
{
    public function calculate(CartItem $cart): int|float
    {
        $price = $cart->product->price;
        
        $qty = (int)$cart->quantity;
        
        $eligibleForDiscount = intdiv($qty, 2); // number of discounted pairs
        $notEligibleForDiscount = $qty - $eligibleForDiscount;

        // The ones available for discount, we half the original price and multiply them
        $discountPrice = ($price/2) * $eligibleForDiscount;
        $nonDiscountPrice = $price * $notEligibleForDiscount;

        $total = $discountPrice + $nonDiscountPrice;
        return $total;
    }
}
