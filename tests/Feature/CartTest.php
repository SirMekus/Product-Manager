<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Services\CartService;
use PHPUnit\Framework\Attributes\Test;

class CartTest extends TestCase
{
    #[Test]
    public function can_create_to_cart(): void
    {
        $user = $this->user();

        $response = $this->get(route('cart.create', ['user' => $user->uuid]));

        $response->assertSuccessful()->assertJsonStructure([
            'data'=>[
                'id',
            ],
        ]);
    }

    #[Test]
    public function can_add_to_cart(): void
    {
        $user = $this->user();
        $cart = (new CartService)->getOrCreateCart(user:$user);

        $product = Product::first();

        $response = $this->get(route('cart.add', ['cart' => $cart->uuid, 'productCode' => $product->code]));

        $response->assertSuccessful()->assertJsonStructure([
            'data'=>[
                'id',
                'items'=>[
                    0=>[
                        'id',
                        "name",
                        "quantity",
                        "price"
                    ]
                ]
            ],
        ]);
    }

    #[Test]
    public function can_fetch_total(): void
    {
        $user = $this->user();
        $service = new CartService;
        $cart = $service->getOrCreateCart(user:$user);

        $product = Product::first();
        $service->add($product->code);

        $response = $this->get(route('cart.total', ['cart' => $cart->uuid]));

        $response->assertSuccessful()->assertJsonStructure([
            'data'=>[
                'id',
                'items'=>[
                    0=>[
                        'id',
                        "name",
                        "quantity",
                        "price"
                    ]
                ],
                'total'
            ],
        ]);
    }
}
