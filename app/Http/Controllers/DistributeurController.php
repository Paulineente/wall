<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distributeur;

class DistributeurController extends Controller
{
    function distributeurs() {
        $distributeurs = Distributeur::all();
        return view('distributeur', ['distributeurs' => $distributeurs]);
    }

    public function show(Distributeur $distributeur)
    {
        $films = $distributeur->films;

        return view('distributeur-detail', [
            'distributeur' => $distributeur,
            'films' => $films,
        ]);
    }
}