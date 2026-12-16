<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Réserver une séance
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                <h2 class="text-xl font-semibold mb-4">
                    {{ $seance->film?->titre }}
                </h2>

                <p class="mb-2">
                    Salle : {{ $seance->salle->nom_salle }}
                </p>

                <p class="mb-2">
                    Date :
                    {{ \Carbon\Carbon::parse($seance->debut_seance)->format('d/m/Y à H:i') }}
                </p>

                <p class="mb-6">
                    Places disponibles : {{ $placesDisponibles }}
                </p>

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if ($placesDisponibles > 0)
                    <form method="POST" action="{{ route('reservations.store', $seance) }}">
                        @csrf

                        <div class="mb-4">
                            <label for="nombre_places" class="block mb-2">
                                Nombre de places
                            </label>

                            <input
                                type="number"
                                name="nombre_places"
                                id="nombre_places"
                                min="1"
                                max="{{ $placesDisponibles }}"
                                value="{{ old('nombre_places', 1) }}"
                                class="block w-full bg-white text-gray-900 border-gray-300 rounded-md"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                        >
                            Enregistrer ma réservation
                        </button>
                    </form>
                @else
                    <p class="text-red-500">
                        Il n'y a malheureusement plus de places disponibles.
                    </p>
                @endif

                <a href="{{ route('seances') }}"
                    class="inline-block mt-6 text-sky-400 hover:underline">
                    ← Retour aux séances
                </a>

            </div>
        </div>
    </div>
</x-app-layout>