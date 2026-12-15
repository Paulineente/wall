<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distributeur extends Model
{
    protected $primaryKey = 'id_distributeur';

    public function films(): HasMany
    {
        return $this->hasMany(Film::class, 'id_distributeur', 'id_distributeur');
    }
}