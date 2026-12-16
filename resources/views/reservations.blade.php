<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Mes réservations
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                @if (session('status'))
                    <p class="mb-4 text-green-500">
                        {{ session('status') }}
                    </p>
                @endif

                @forelse ($reservations as $reservation)
                    <div class="border-b border-gray-300 py-4">
                        <h2 class="text-lg font-semibold">
                            {{ $reservation->seance?->film?->titre ?? 'Film indisponible' }}
                        </h2>

                        <p>
                            Salle :
                            {{ $reservation->seance?->salle?->nom_salle ?? 'Non renseignée' }}
                        </p>

                        @if ($reservation->seance)
                            <p>
                                Date :
                                {{ \Carbon\Carbon::parse($reservation->seance->debut_seance)->format('d/m/Y à H:i') }}
                            </p>
                        @endif

                        <p>
                            Nombre de places : {{ $reservation->nombre_places }}
                        </p>

                        <p>
                            Statut :
                            {{ $reservation->statut === 'en_attente' ? 'En attente de paiement' : $reservation->statut }}
                        </p>
                    </div>
                @empty
                    <p>Tu n'as pas encore effectué de réservation.</p>
                @endforelse

                <a href="{{ route('seances') }}"
                    class="inline-block mt-6 text-sky-400 hover:underline">
                    ← Voir les séances
                </a>

            </div>
        </div>
    </div>
</x-app-layout>