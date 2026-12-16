<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Scout\Searchable;

class Film extends Model
{
    use Searchable;

    protected $primaryKey = 'id_film';

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class, 'id_genre', 'id_genre');
    }

    public function distributeur(): BelongsTo
    {
        return $this->belongsTo(Distributeur::class, 'id_distributeur', 'id_distributeur');
    }

    public function toSearchableArray(): array
    {
        $this->loadMissing(['genre', 'distributeur']);

        return [
            'id' => $this->id_film,
            'type' => 'film',
            'titre' => $this->titre,
            'resum' => $this->resum,
            'annee_production' => $this->annee_production,
            'duree_minutes' => $this->duree_minutes,
            'genre' => $this->genre?->nom,
            'distributeur' => $this->distributeur?->nom,
        ];
    }
}
