<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table('pengguna', timestamps: false)]
class Pengguna extends Model
{
    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }
}
