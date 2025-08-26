<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TestCartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::findOrFailUuid('user-1234-5678-9012');
        $cart = (new CartService())->getOrCreateCart(user:$user);

        $cart->uuid = 'cart-1234-5678-9012';
        $cart->save();
    }
}
