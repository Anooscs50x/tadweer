<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = [
        'name',
    ];

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function wantedItems(): HasMany
    {
        return $this->hasMany(WantedItem::class);
    }
}
