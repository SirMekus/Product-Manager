<?php

namespace App\Interfaces;

use App\Models\Product;

interface PromoInterface
{
    public function calculate(Product $product, int $quantity): int|float;
}