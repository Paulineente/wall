<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
	protected $primaryKey = 'id_film';

	public function genre(): BelongsTo
	{
		return $this->belongsTo(Genre::class, 'id_genre', 'id_genre');
	}

	public function distributeur(): BelongsTo
	{
		return $this->belongsTo(Distributeur::class, 'id_distributeur', 'id_distributeur');
	}
}
