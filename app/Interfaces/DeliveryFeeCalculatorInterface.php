<?php

namespace App\Interfaces;

interface DeliveryFeeCalculatorInterface
{
    public function calculate(int|float $amount): int|float;
}