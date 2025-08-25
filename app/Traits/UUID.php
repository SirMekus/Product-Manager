<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait UUID
{
    public function getRouteKeyName()
    {
        return 'uuid';
    }
    protected static function boot()
    {
        // Boot other traits on the Model
        parent::boot();

        /**
         * Listen for the creating event on the user model.
         * Sets the 'id' to a UUID using Str::uuid() on the instance being created
         */
        static::creating(function ($model) {
            $model->setAttribute('uuid', Str::uuid()->toString());
        });
    }
    public static function findUuid(?string $uuid = null): ?self
    {
        return static::where('uuid', $uuid)->first();
    }
    public static function findOrFailUuid(?string $uuid = null): ?self
    {
        return static::where('uuid', $uuid)->firstOrFail();
    }
}
