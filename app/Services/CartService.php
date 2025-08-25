<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
use App\Interfaces\CartInterface;

final class CartService implements CartInterface
{
    public ?Cart $cart=null;
    public function setCart(Cart $cart): void
    {
        $this->cart = $cart;
    }

    /**
     * @param string $itemCode
     */
    public function add(string $itemCode): Cart
    {
        $cart = $this->cart;
        $item = Product::findByCode($itemCode);
        $this->updateCart($cart, $item);

        return $cart->fresh();
    }

    public function getOrCreateCart(?string $cartId = null, ?User $user=null): Cart
    {
        $cart = Cart::where('uuid', $cartId)->orWhere("user_id", $user->id)->first();

        if (null === $cart) {
            $cart = new Cart();
            $cart->save();
        }

        if ($user) {
           $cart->user_id = $user->id;
           $cart->save();
        }

        return $this->cart = $cart;
    }
    
    /**
     * @param Product $item
     * @param Cart $cart
     */
    protected function updateCart(
        Cart $cart,
        Product $item,
    ): void {
        $existingItem = $cart->items()->where('product_id', $item->id)->first();
        if ($existingItem) {
            $existingItem->quantity += 1;
            $existingItem->save();
        }
        else{
            $cart->items()->create(
                [
                    'product_id' => $item->id,
                    'product_name' => $item->name
                ],
            );
        }
    }

    public function total(): string
    {
        $cart = $this->cart->fresh();
        $total = 0;
        foreach($cart->items as $cartItem){
            if($cartItem->product->specialOffer) {
                // Apply special offer logic here
                $total += (new SpecialOfferService)->calculate($cartItem);
                continue;
            }
            $itemPrice = $cartItem->product->price;
            $total += $cartItem->quantity * $itemPrice;
        }
        // Calculate delivery fee
        $total += (new DeliveryCenter)->calculateFee($total);

        // Present it in 2 D.P without rounding up/down. For instance, in an instance, I got 54.37. Rounding it would have given me 54.38, which is not what we want based on the example given.
        return '$'. floor($total * 100) / 100;
    }
}
