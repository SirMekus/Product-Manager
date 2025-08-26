<?php

namespace App\Interfaces;

use App\Models\Cart;
use App\Models\User;

interface CartInterface
{
    public function getOrCreateCart(?string $cartId = null, ?User $user=null): Cart;
    public function setSpecialOffer(PromoInterface $specialOffer): void;
    public function setCatalogue(CatalogueInterface $catalogue): void;
    public function setCourier(DeliveryFeeCalculatorInterface $courier): void;
    public function setCart(Cart $cart):void;
    public function add(string $productCode):Cart;
    public function total(): string;
}