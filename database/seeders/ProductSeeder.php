<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Red Widget', 'code' => 'RO1', 'price' => 32.95],
            ['name' => 'Green Widget', 'code' => 'GO1', 'price' => 24.95],
            ['name' => 'Blue WIdget', 'code' => 'BO1', 'price' => 7.95],
        ];

        foreach($products as $product){
            $productModel = Product::create($product);
            if($productModel->code === 'RO1') {
                $productModel->specialOffer()->create([]);
            }
        };
    }
}
