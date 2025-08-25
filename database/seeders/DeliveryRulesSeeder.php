<?php

namespace Database\Seeders;

use App\Models\DeliveryRule;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DeliveryRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deliveryFees =  [
            [
                'min_amount'=>1,
                'max_amount'=>50,
                'value'=>4.95,
            ],
            [
                'min_amount'=>51,
                'max_amount'=>90,
                'value'=>2.95,
            ],
            [
                'min_amount'=>90,
                'max_amount'=>null,
                'value'=>0, // Free delivery for orders over 90
            ],
        ];

        foreach($deliveryFees as $fee){
            DeliveryRule::create($fee);
        }
    }
}
