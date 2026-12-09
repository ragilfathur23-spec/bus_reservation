<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('tipe', timestamps: false)]
class Tipe extends Model
{
    public function bus(): HasMany
    {
        return $this->hasMany(Bus::class);
    }
}
