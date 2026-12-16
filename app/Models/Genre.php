<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Scout\Searchable;

class Genre extends Model
{
    use Searchable;

    protected $primaryKey = 'id_genre';

    public function films(): HasMany
    {
        return $this->hasMany(Film::class, 'id_genre', 'id_genre');
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id_genre,
            'type' => 'genre',
            'nom' => $this->nom,
        ];
    }
}
