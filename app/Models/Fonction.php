<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fonction extends Model
{
    protected $primaryKey = 'id_fonction';

    public $timestamps = false;

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class, 'id_fonction', 'id_fonction');
    }
}