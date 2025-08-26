<?php

namespace App\Interfaces;

use App\Models\Product;


interface CatalogueInterface
{
    public function get(string $sku, string $by="code"): Product;
}