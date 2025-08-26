<?php

declare(strict_types=1);

namespace App\Services;


use App\Models\Product;
use App\Interfaces\CatalogueInterface;
use Illuminate\Database\Eloquent\Collection;

final class ProductCatalogueService implements CatalogueInterface
{
    public ?Collection $products = null;

    public function __construct()
    {
        $this->products = Product::all();
    }

    public function get(string $identifier, string $by="code"): Product
    {
        return $this->products->firstWhere($by, $identifier) ?? throw new \InvalidArgumentException("Unknown Product: {$identifier}");
    }

    public function all(): Collection
    {
        return $this->products;
    }
}