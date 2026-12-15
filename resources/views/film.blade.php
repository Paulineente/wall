<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $film->titre }}
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="text-2xl font-semibold mb-6"> Titre : {{ $film->titre }}</h2>

                    <dl class="space-y-4">
                        <div>
                            <h4 class="font-semibold">Résumé</h4>
                            <div class="p-6 text-gray-900 dark:text-gray-100">
                                {{ $film->resum ?? 'Non renseigné' }}
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold">Genre</h4>
                            <div class="p-6 text-gray-900 dark:text-gray-100">
                                @if ($film->genre)
                                    <a href="{{ route('genre.show', ['genre' => $film->genre->id_genre]) }}"
                                    class="text-blue-600 hover:underline dark:text-blue-400">
                                        {{ $film->genre->nom }}
                                    </a>
                                @else
                                    Non renseigné
                                @endif
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold">Distributeur</h4>
                            <div class="p-6 text-gray-900 dark:text-gray-100">
                                @if ($film->distributeur)
                                    <a href="{{ route('distributeur.show', ['distributeur' => $film->distributeur->id_distributeur]) }}"
                                    class="text-blue-600 hover:underline dark:text-blue-400">
                                        {{ $film->distributeur->nom }}
                                    </a>
                                @else
                                    Non renseigné
                                @endif
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold">Durée</h4>
                            <div class="p-6 text-gray-900 dark:text-gray-100">
                                {{ $film->duree_minutes ?? 'Non renseigné' }} min
                            </div>
                        </div>
                    </dl>

                    @if ($filmsDuMemeGenre->isNotEmpty())
                        <div class="mt-8">
                            <h3 class="text-xl font-semibold mb-4">
                                Films du même genre :
                            </h3>
                            <ul class="space-y-2">
                                @foreach ($filmsDuMemeGenre as $filmDuMemeGenre)
                                    <li>
                                        <a href="{{ route('film.show', ['film' => $filmDuMemeGenre->id_film]) }}"
                                            class="text-blue-600 hover:underline dark:text-blue-400">
                                            {{ $filmDuMemeGenre->titre }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <a href="{{ route('films') }}" class="inline-block mt-6 text-blue-600 hover:underline dark:text-blue-400">
                        <- Retour à la liste des films
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>