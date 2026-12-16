<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Mes réservations
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('status'))
                        <div class="mb-4 text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h2 class="text-lg font-semibold mb-6">
                        Historique de mes réservations
                    </h2>

                    @forelse ($reservations as $reservation)
                        <div class="border-b border-gray-300 dark:border-gray-600 py-6">

                            <h3 class="text-lg font-semibold mb-3">
                                {{ $reservation->seance?->film?->titre ?? 'Film indisponible' }}
                            </h3>

                            <p>
                                Salle :
                                {{ $reservation->seance?->salle?->nom_salle ?? 'Non renseignée' }}
                            </p>

                            <p>
                                Date de la séance :
                                @if ($reservation->seance?->debut_seance)
                                    {{ \Carbon\Carbon::parse($reservation->seance->debut_seance)->format('d/m/Y à H:i') }}
                                @else
                                    Non renseignée
                                @endif
                            </p>

                            <p>
                                Nombre de places :
                                {{ $reservation->nombre_places }}
                            </p>

                            <p>
                                Montant total :
                                {{ number_format($reservation->montant_total, 2, ',', ' ') }} €
                            </p>

                            <p class="mt-2">
                                Statut :
                                @if ($reservation->statut === 'payee')
                                    <span class="text-green-500 font-semibold">Payée</span>
                                @elseif ($reservation->statut === 'en_attente')
                                    <span class="text-yellow-500 font-semibold">En attente de paiement</span>
                                @else
                                    {{ $reservation->statut }}
                                @endif
                            </p>

                            @if ($reservation->statut === 'en_attente')
                                <a href="{{ route('reservations.checkout', $reservation->id) }}"
                                   class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Procéder au paiement
                                </a>
                            @elseif ($reservation->statut === 'payee' && $reservation->ticket_path)
                                <a href="{{ route('reservations.ticket', $reservation->id) }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="inline-block mt-4 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                    Voir mon billet
                                </a>
                            @elseif ($reservation->statut === 'payee')
                                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                                    Ton billet est en cours de préparation.
                                </p>
                            @endif

                        </div>
                    @empty
                        <p>Aucune réservation pour le moment.</p>
                    @endforelse

                    <div class="mt-6">
                        <a href="{{ route('seances') }}"
                           class="text-blue-600 hover:underline dark:text-blue-400">
                            Retour aux séances
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>