<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Films
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif
                    Liste des films :
                    <br>
                    <br>
                    <ul>
                        @foreach ($films as $film)
                            <li>
                                - <a href="{{ route('film.show', ['film' => $film->id_film]) }}"
                                    class="text-blue-600 hover:underline dark:text-blue-400">
                                    {{ $film->titre }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    {{ $films->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
