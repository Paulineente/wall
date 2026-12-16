<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Modifier une séance
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('seances.update', $seance) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="id_film" class="text-white">Film</label>
                        <select name="id_film" id="id_film"
                            class="block w-full mt-1 bg-white text-gray-900 border-gray-300 rounded-md"
                            required>
                            @foreach ($films as $film)
                                <option value="{{ $film->id_film }}"
                                    @selected(old('id_film', $seance->id_film) == $film->id_film)>
                                    {{ $film->titre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="id_salle" class="text-white">Salle</label>
                        <select name="id_salle" id="id_salle"
                            class="block w-full mt-1 bg-white text-gray-900 border-gray-300 rounded-md"
                            required>
                            @foreach ($salles as $salle)
                                <option value="{{ $salle->id_salle }}"
                                    @selected(old('id_salle', $seance->id_salle) == $salle->id_salle)>
                                    {{ $salle->nom_salle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="id_personne_ouvreur" class="text-white">Ouvreur</label>
                        <select name="id_personne_ouvreur" id="id_personne_ouvreur"
                            class="block w-full mt-1 bg-white text-gray-900 border-gray-300 rounded-md"
                            required>
                            @foreach ($ouvreurs as $employe)
                                <option value="{{ $employe->id_personne }}"
                                    @selected(old('id_personne_ouvreur', $seance->id_personne_ouvreur) == $employe->id_personne)>
                                    {{ $employe->personne?->prenom }}
                                    {{ $employe->personne?->nom }}
                                    - {{ $employe->fonction?->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="id_personne_technicien" class="text-white">Technicien</label>
                        <select name="id_personne_technicien" id="id_personne_technicien"
                            class="block w-full mt-1 bg-white text-gray-900 border-gray-300 rounded-md"
                            required>
                            @foreach ($techniciens as $employe)
                                <option value="{{ $employe->id_personne }}"
                                    @selected(old('id_personne_technicien', $seance->id_personne_technicien) == $employe->id_personne)>
                                    {{ $employe->personne?->prenom }}
                                    {{ $employe->personne?->nom }}
                                    - {{ $employe->fonction?->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="id_personne_menage" class="text-white">Agent de ménage</label>
                        <select name="id_personne_menage" id="id_personne_menage"
                            class="block w-full mt-1 bg-white text-gray-900 border-gray-300 rounded-md"
                            required>
                            @foreach ($agentsMenage as $employe)
                                <option value="{{ $employe->id_personne }}"
                                    @selected(old('id_personne_menage', $seance->id_personne_menage) == $employe->id_personne)>
                                    {{ $employe->personne?->prenom }}
                                    {{ $employe->personne?->nom }}
                                    - {{ $employe->fonction?->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="debut_seance" class="text-white">
                            Début de la séance
                        </label>

                        <input type="datetime-local"
                            name="debut_seance"
                            id="debut_seance"
                            value="{{ old('debut_seance', \Carbon\Carbon::parse($seance->debut_seance)->format('Y-m-d\TH:i')) }}"
                            class="block w-full mt-1 bg-white text-gray-900 border-gray-300 rounded-md"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="fin_seance" class="text-white">
                            Fin de la séance
                        </label>

                        <input type="datetime-local"
                            name="fin_seance"
                            id="fin_seance"
                            value="{{ old('fin_seance', \Carbon\Carbon::parse($seance->fin_seance)->format('Y-m-d\TH:i')) }}"
                            class="block w-full mt-1 bg-white text-gray-900 border-gray-300 rounded-md"
                            required>
                    </div>

                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Enregistrer les modifications
                    </button>
                </form>

                <a href="{{ route('seances') }}"
                    class="inline-block mt-6 text-sky-400 hover:underline">
                    ← Retour aux séances
                </a>

            </div>
        </div>
    </div>
</x-app-layout>