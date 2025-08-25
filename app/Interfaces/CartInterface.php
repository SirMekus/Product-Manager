<?php

namespace App\Interfaces;

use App\Models\Cart;
use App\Models\User;

interface CartInterface
{
    public function getOrCreateCart(?string $cartId = null, ?User $user=null): Cart;
    public function setCart(Cart $cart):void;
    public function add(string $productCode):Cart;
    public function total(): string;
}