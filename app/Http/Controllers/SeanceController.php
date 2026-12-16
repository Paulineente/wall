<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Seance;
use App\Models\Film;
use App\Models\Salle;
use App\Models\Employe;

class SeanceController extends Controller
{
    private const FONCTIONS = [
        'id_personne_ouvreur' => 4,    // Hôtesse
        'id_personne_technicien' => 3, // Projectionniste
        'id_personne_menage' => 6,     // Agent d'entretien
    ];

    public function index()
    {
        $seances = Seance::with([
            'film',
            'salle',
            'ouvreur.personne',
            'technicien.personne',
            'agentMenage.personne'
        ])->orderBy('debut_seance')->get();

        return view('seances', [
            'seances' => $seances
        ]);
    }

    public function create()
    {
        return view('seances-create', $this->donneesFormulaire());
    }

    public function store(Request $request)
    {
        $donnees = $this->validerSeance($request);

        Seance::create($donnees);

        return redirect()->route('seances')
            ->with('status', 'La séance a bien été créée !');
    }

    public function edit(Seance $seance)
    {
        return view('seances-edit', [
            'seance' => $seance
        ] + $this->donneesFormulaire());
    }

    public function update(Request $request, Seance $seance)
    {
        $donnees = $this->validerSeance($request);

        $seance->update($donnees);

        return redirect()->route('seances')
            ->with('status', 'La séance a bien été modifiée !');
    }

    public function destroy(Seance $seance)
    {
        $seance->delete();

        return redirect()->route('seances')
            ->with('status', 'La séance a bien été supprimée !');
    }

    private function donneesFormulaire()
    {
        return [
            'films' => Film::all(),
            'salles' => Salle::all(),

            'ouvreurs' => Employe::with(['personne', 'fonction'])
                ->where('id_fonction', self::FONCTIONS['id_personne_ouvreur'])
                ->get(),

            'techniciens' => Employe::with(['personne', 'fonction'])
                ->where('id_fonction', self::FONCTIONS['id_personne_technicien'])
                ->get(),

            'agentsMenage' => Employe::with(['personne', 'fonction'])
                ->where('id_fonction', self::FONCTIONS['id_personne_menage'])
                ->get(),
        ];
    }

    private function validerSeance(Request $request)
    {
        $regles = [
            'id_film' => 'required|exists:films,id_film',
            'id_salle' => 'required|exists:salles,id_salle',
            'debut_seance' => 'required|date',
            'fin_seance' => 'required|date|after:debut_seance',
        ];

        foreach (self::FONCTIONS as $champ => $idFonction) {
            $regles[$champ] = [
                'required',
                Rule::exists('employes', 'id_personne')
                    ->where('id_fonction', $idFonction),
            ];
        }

        return $request->validate($regles);
    }
}