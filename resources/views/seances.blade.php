<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Les séances du cinéma
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-white">

                @if (session('status'))
                    <p class="mb-4 text-green-600">
                        {{ session('status') }}
                    </p>
                @endif

                <a href="{{ route('seances.create') }}"
                    class="inline-block mb-6 text-sky-400 hover:underline">
                    + Ajouter une séance
                </a>

                <a href="{{ route('reservations.index') }}"
                    class="inline-block mb-6 ml-4 text-sky-400 hover:underline">
                    Mes réservations
                </a>

                @forelse ($seances as $seance)
                    <div class="border-b border-gray-300 py-4">
                        <h2 class="text-lg font-semibold">
                            {{ $seance->film?->titre ?? 'Film inconnu' }}
                        </h2>

                        <p>
                            Salle :
                            {{ $seance->salle?->nom_salle ?? 'Non renseignée' }}
                        </p>

                        <p>
                            Début :
                            {{ \Carbon\Carbon::parse($seance->debut_seance)->format('d/m/Y H:i') }}
                        </p>

                        <p>
                            Fin :
                            {{ \Carbon\Carbon::parse($seance->fin_seance)->format('d/m/Y H:i') }}
                        </p>

                        <p>
                            Ouvreur :
                            {{ $seance->ouvreur?->personne?->prenom }}
                            {{ $seance->ouvreur?->personne?->nom }}
                        </p>

                        <p>
                            Technicien :
                            {{ $seance->technicien?->personne?->prenom }}
                            {{ $seance->technicien?->personne?->nom }}
                        </p>

                        <p>
                            Agent de ménage :
                            {{ $seance->agentMenage?->personne?->prenom }}
                            {{ $seance->agentMenage?->personne?->nom }}
                        </p>
                        <a href="{{ route('reservations.create', $seance) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Réserver
                        </a>
                        <div class="flex gap-4 mt-4">
                            <a href="{{ route('seances.edit', $seance) }}"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Modifier
                            </a>

                            <form method="POST" action="{{ route('seances.destroy', $seance) }}"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer cette séance ?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p>Aucune séance n'est actuellement enregistrée.</p>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>