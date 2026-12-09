<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('kursi', timestamps: false)]
class Kursi extends Model
{
    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }
}
