<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seance extends Model
{
    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class, 'id_film', 'id_film');
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'id_salle', 'id_salle');
    }

    public function ouvreur(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'id_personne_ouvreur', 'id_personne');
    }

    public function technicien(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'id_personne_technicien', 'id_personne');
    }

    public function agentMenage(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'id_personne_menage', 'id_personne');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'seance_id', 'id');
    }
}