<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Recherche globale
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                <form method="GET" action="{{ route('search') }}" class="flex gap-3 mb-8">
                    <input
                        type="text"
                        name="q"
                        value="{{ $query }}"
                        placeholder="Rechercher un film, un genre, un distributeur..."
                        class="flex-1 rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    >

                    <button
                        type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                    >
                        Rechercher
                    </button>
                </form>

                @if ($query === '')
                    <p class="text-gray-500 dark:text-gray-400">
                        Saisissez un terme pour lancer une recherche globale.
                    </p>
                @else
                    <h3 class="text-lg font-semibold mb-4">
                        Résultats pour : « {{ $query }} »
                    </h3>

                    <section class="mb-8">
                        <h4 class="text-lg font-semibold mb-3">Films ({{ $films->count() }})</h4>

                        @forelse ($films as $film)
                            <div class="border-b border-gray-200 dark:border-gray-700 py-3">
                                <a
                                    href="{{ route('film.show', ['film' => $film->id_film]) }}"
                                    class="text-blue-600 hover:underline dark:text-blue-400 font-medium"
                                >
                                    {{ $film->titre }}
                                </a>

                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $film->genre?->nom ?? 'Genre non renseigné' }}
                                    —
                                    {{ $film->distributeur?->nom ?? 'Distributeur non renseigné' }}
                                </p>

                            </div>
                        @empty
                            <p class="text-gray-500">Aucun film trouvé.</p>
                        @endforelse
                    </section>

                    <section class="mb-8">
                        <h4 class="text-lg font-semibold mb-3">Genres ({{ $genres->count() }})</h4>

                        @forelse ($genres as $genre)
                            <div class="border-b border-gray-200 dark:border-gray-700 py-3">
                                <a
                                    href="{{ route('genre.show', ['genre' => $genre->id_genre]) }}"
                                    class="text-blue-600 hover:underline dark:text-blue-400"
                                >
                                    {{ $genre->nom }}
                                </a>
                            </div>
                        @empty
                            <p class="text-gray-500">Aucun genre trouvé.</p>
                        @endforelse
                    </section>

                    <section>
                        <h4 class="text-lg font-semibold mb-3">Distributeurs ({{ $distributeurs->count() }})</h4>

                        @forelse ($distributeurs as $distributeur)
                            <div class="border-b border-gray-200 dark:border-gray-700 py-3">
                                <a
                                    href="{{ route('distributeur.show', ['distributeur' => $distributeur->id_distributeur]) }}"
                                    class="text-blue-600 hover:underline dark:text-blue-400"
                                >
                                    {{ $distributeur->nom }}
                                </a>
                            </div>
                        @empty
                            <p class="text-gray-500">Aucun distributeur trouvé.</p>
                        @endforelse
                    </section>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
