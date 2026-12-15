<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    public function genres()
    {
        $genres = Genre::all();

        return view('genre', ['genres' => $genres]);
    }

    public function show(Genre $genre)
    {
        $films = $genre->films;

        return view('genre-detail', [
            'genre' => $genre,
            'films' => $films,
        ]);
    }
}