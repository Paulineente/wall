<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;

class FilmController extends Controller
{
    public function show(Film $film)
    {
        $filmsDuMemeGenre = $film->genre?->films()
            ->where('id_film', '!=', $film->id_film)
            ->get() ?? collect();

        return view('film', [
            'film' => $film,
            'filmsDuMemeGenre' => $filmsDuMemeGenre,
        ]);
    }
}
