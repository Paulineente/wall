<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Distributeurs
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    Liste des distributeurs :
                    <br><br>

                    <ul>
                        @foreach ($distributeurs as $distributeur)
                            <li>
                                - <a href="{{ route('distributeur.show', ['distributeur' => $distributeur->id_distributeur]) }}"
                                     class="text-blue-600 hover:underline dark:text-blue-400">
                                    {{ $distributeur->nom }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>