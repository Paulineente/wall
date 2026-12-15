<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seance;
use App\Models\Film;
use App\Models\Salle;
use App\Models\Employe;

class SeanceController extends Controller
{
    // Afficher toutes les séances
    public function index()
    {
        $seances = Seance::with([
            'film',
            'salle',
            'ouvreur.personne',
            'technicien.personne',
            'agentMenage.personne'
        ])->orderBy('debut_seance')->get();

        return view('seances', ['seances' => $seances]);
    }

    // Afficher le formulaire de création
    public function create()
    {
        $films = Film::all();
        $salles = Salle::all();

        $employes = Employe::with(['personne', 'fonction'])->get();

        return view('seances-create', [
            'films' => $films,
            'salles' => $salles,
            'employes' => $employes
        ]);
    }

    // Enregistrer une nouvelle séance
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'id_film' => 'required|exists:films,id_film',
            'id_salle' => 'required|exists:salles,id_salle',
            'id_personne_ouvreur' => 'required|exists:employes,id_personne',
            'id_personne_technicien' => 'required|exists:employes,id_personne',
            'id_personne_menage' => 'required|exists:employes,id_personne',
            'debut_seance' => 'required|date',
            'fin_seance' => 'required|date|after:debut_seance',
        ]);

        Seance::create($donnees);

        return redirect()->route('seances')
            ->with('status', 'La séance a bien été créée !');
    }
}