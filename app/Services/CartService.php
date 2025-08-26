<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
use App\Interfaces\CartInterface;
use App\Interfaces\PromoInterface;
use App\Interfaces\CatalogueInterface;
use App\Interfaces\DeliveryFeeCalculatorInterface;

final class CartService implements CartInterface
{
    public ?Cart $cart = null;
    public function __construct(
        protected ?CatalogueInterface $catalogue = null,
        protected ?DeliveryFeeCalculatorInterface $courier = null,
        protected ?PromoInterface $specialOffer = null,
    )
    {
        if(empty($this->catalogue)){
            $this->catalogue = new ProductCatalogueService();
        }

        if(empty($this->specialOffer)){
            $this->specialOffer = new SpecialOfferService();
        }

        if(empty($this->courier)){
            $this->courier = new DeliveryCenter();
        }
    }
    public function setCart(Cart $cart): void
    {
        $this->cart = $cart;
    }

    public function setCourier(DeliveryFeeCalculatorInterface $courier): void
    {
        $this->courier = $courier;
    }

    public function setCatalogue(CatalogueInterface $catalogue): void
    {
        $this->catalogue = $catalogue;
    }

    public function setSpecialOffer(PromoInterface $specialOffer): void
    {
        $this->specialOffer = $specialOffer;
    }

    /**
     * @param string $itemCode
     */
    public function add(string $itemCode): Cart
    {
        $cart = $this->cart;
        $item = $this->catalogue->get($itemCode);
        $this->updateCart($cart, $item);

        return $cart->fresh();
    }

    public function getOrCreateCart(?string $cartId = null, ?User $user=null): Cart
    {
        if($this->cart){
            return $this->cart;
        }
        $cart = Cart::where('uuid', $cartId)->orWhere("user_id", $user->id)->first();

        if (null === $cart) {
            $cart = new Cart();
            $cart->save();
        }

        if ($user and !$cart->user_id) {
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
                $total += $this->specialOffer->calculate($cartItem->product, (int)$cartItem->quantity);
                continue;
            }
            $itemPrice = $cartItem->product->price;
            $total += $cartItem->quantity * $itemPrice;
        }
        // Calculate delivery fee
        $total += $this->courier->calculate($total);

        // Present it in 2 D.P without rounding up/down. For instance, in an instance, I got 54.37. Rounding it would have given me 54.38, which is not what we want based on the example given.
        return '$'. floor($total * 100) / 100;
    }
}
