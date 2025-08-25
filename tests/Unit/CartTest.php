<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use App\Services\CartService;
use PHPUnit\Framework\Attributes\Test;

class CartTest extends TestCase
{
    #[Test]
    public function can_calculate_delivery_fee_for_orders_less_than_50_usd(): void
    {
        $user = $this->user();

        $cartService = (new CartService);
        $cart = $cartService->getOrCreateCart(user:$user);
        $cartService->setCart($cart);

        $product = Product::where('code', "BO1")->first();
        $cartService->add($product->code);

        $product = Product::where('code', "GO1")->first();
        $cartService->add($product->code);

        $total = $cartService->total();

        $this->assertEquals('$37.85', $total);

    }

    #[Test]
    public function can_calculate_delivery_fee_for_orders_less_than_90_usd(): void
    {
        $user = $this->user();

        $cartService = (new CartService);
        $cart = $cartService->getOrCreateCart(user:$user);
        $cartService->setCart($cart);

        $product = Product::where('code', "RO1")->first();
        $cartService->add($product->code);

        $product = Product::where('code', "GO1")->first();
        $cartService->add($product->code);

        $total = $cartService->total();

        $this->assertEquals('$60.85', $total);
    }

    #[Test]
    public function can_apply_special_offer_rule(): void
    {
        $user = $this->user();

        $cartService = (new CartService);
        $cart = $cartService->getOrCreateCart(user:$user);
        $cartService->setCart($cart);

        // Special offer has already been created for this particular product in one of the seeders
        $product = Product::where('code', "RO1")->first();
        $cartService->add($product->code);
        $cartService->add($product->code);

        $total = $cartService->total();

        $this->assertEquals('$54.37', $total);
    }

    #[Test]
    public function can_waive_delivery_fee_for_orders_over_90_usd(): void
    {
        $user = $this->user();

        $cartService = (new CartService);
        $cart = $cartService->getOrCreateCart(user:$user);
        $cartService->setCart($cart);

        $product = Product::where('code', "BO1")->first();
        $cartService->add($product->code);
        $cartService->add($product->code);

        $product = Product::where('code', "RO1")->first();
        $cartService->add($product->code);
        $cartService->add($product->code);
        $cartService->add($product->code);

        $total = $cartService->total();

        $this->assertEquals('$98.27', $total);

    }
}
