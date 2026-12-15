<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Genres
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    Liste des genres :
                    <br><br>

                    <ul>
                        @foreach ($genres as $genre)
                            <li>
                                - <a href="{{ route('genre.show', ['genre' => $genre->id_genre]) }}"
                                     class="text-blue-600 hover:underline dark:text-blue-400">
                                    {{ $genre->nom }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>