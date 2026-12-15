<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Personne extends Model
{
    protected $primaryKey = 'id_personne';

    public $timestamps = false;

    public function employe(): HasOne
    {
        return $this->hasOne(Employe::class, 'id_personne', 'id_personne');
    }
}