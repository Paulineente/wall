<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'seance_id',
        'nombre_places',
        'statut',
        'montant_total',
        'stripe_checkout_session_id',
        'stripe_payment_intent_id',
        'paid_at',
        'ticket_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function seance(): BelongsTo
    {
        return $this->belongsTo(Seance::class, 'seance_id', 'id');
    }
}