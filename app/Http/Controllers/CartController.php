<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use App\Services\CartService;
use App\Interfaces\CartInterface;

class CartController extends Controller
{
    public function __construct(public CartInterface $service){}
    public function store(User $user)
    {
        return $this->service->getOrCreateCart(user:$user);
    }

    public function addToCart(Cart $cart, string $productCode)
    {
        $this->service->setCart($cart);

        return $this->service->add($productCode);
    }

    public function getTotal(Cart $cart)
    {
        $this->service->setCart($cart);

        return $this->service->total();
    }
}
