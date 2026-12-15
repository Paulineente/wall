 <x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $distributeur->nom }}
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="text-2xl font-semibold mb-6">
                        Distributeur : {{ $distributeur->nom }}
                    </h2>

                    <h3 class="text-xl font-semibold mb-4">
                        Films distribués :
                    </h3>

                    @if ($films->isNotEmpty())
                        <ul class="space-y-2">
                            @foreach ($films as $film)
                                <li>
                                    <a href="{{ route('film.show', ['film' => $film->id_film]) }}"
                                       class="text-blue-600 hover:underline dark:text-blue-400">
                                        {{ $film->titre }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        Aucun film associé à ce distributeur.
                    @endif

                    <a href="{{ route('distributeurs') }}"
                       class="inline-block mt-6 text-blue-600 hover:underline dark:text-blue-400">
                        ← Retour à la liste des distributeurs
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>