<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use UUID;
    protected $guarded = [];
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }  

    public function cart():BelongsTo
    {
        return $this->belongsTo(Cart::class);
    } 

    public function product():BelongsTo
    {
        return $this->belongsTo(Product::class);
    }  
}
