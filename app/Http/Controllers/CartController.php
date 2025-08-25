<?php

namespace App\Http\Controllers;

use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\User;
use App\Interfaces\CartInterface;

class CartController extends Controller
{
    public function __construct(public CartInterface $service){}
    public function store(User $user)
    {
        return new CartResource($this->service->getOrCreateCart(user:$user));
    }

    public function addToCart(Cart $cart, string $productCode)
    {
        $this->service->setCart($cart);
        $cart = $this->service->add($productCode);

        return new CartResource($cart->load('items'));
    }

    public function getTotal(Cart $cart)
    {
        $this->service->setCart($cart);
        $total = $this->service->total();

         return new CartResource($cart->setAttribute('total', $total)->load('items'));
    }
}
