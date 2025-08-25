<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use UUID;
    protected $guarded = [];
    protected function price(): Attribute
    {
        return Attribute::make(
            set: fn($value) => (int) round($value * 100),
            get: fn($value) => $value / 100,
        );
    }

    public static function findByCode(string $code): ?Product
    {
        return static::where('code', $code)->first();
    }

    public function specialOffer(): HasOne
    {
        return $this->hasOne(SpecialOffer::class, 'product_id');
    }
}
