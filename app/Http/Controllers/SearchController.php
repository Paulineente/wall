<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use App\Models\Distributeur;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));

        $films = collect();
        $genres = collect();
        $distributeurs = collect();

        if ($query !== '') {
            $films = Film::search($query)->take(10)->get();
            $genres = Genre::search($query)->take(10)->get();
            $distributeurs = Distributeur::search($query)->take(10)->get();
        }

        return view('search', compact(
            'query',
            'films',
            'genres',
            'distributeurs'
        ));
    }
}
