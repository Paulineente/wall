<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Scout\Searchable;

class Distributeur extends Model
{
    use Searchable;

    protected $primaryKey = 'id_distributeur';

    public function films(): HasMany
    {
        return $this->hasMany(Film::class, 'id_distributeur', 'id_distributeur');
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id_distributeur,
            'type' => 'distributeur',
            'nom' => $this->nom,
        ];
    }
}
