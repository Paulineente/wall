<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $primaryKey = 'id_genre';

    public function films(): HasMany
    {
        return $this->hasMany(Film::class, 'id_genre', 'id_genre');
    }
}
