<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Interfaces\PromoInterface;

final class SpecialOfferService implements PromoInterface
{
    public function calculate(Product $product, int $quantity=1): int|float
    {
        $price = $product->price;
        
        // $qty = (int)$cart->quantity;
        
        $eligibleForDiscount = intdiv($quantity, 2);
        $notEligibleForDiscount = $quantity - $eligibleForDiscount;

        // For the ones available for discount, we half the original price and multiply them
        $discountPrice = ($price/2) * $eligibleForDiscount;

        // For the ones not available for discount, we use the normal price
        $nonDiscountPrice = $price * $notEligibleForDiscount;

        $total = $discountPrice + $nonDiscountPrice;
        return $total;
    }
}
