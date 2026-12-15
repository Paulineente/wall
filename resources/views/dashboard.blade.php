
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            The Wall
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('status'))
                        <div class="mb-4 text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    Welcome on the wall !
                    <br><br>

                    <form method="post" action="{{ url('postMessage') }}">
                        @csrf
                        <input type="text" name="message">
                        <button type="submit">Post on the Wall !</button>
                    </form>

                    <br>

                    <ul>
                        @foreach ($messages as $message)
                            <li>
                                - {{ $message->message }}

                                @if ($message->author == Auth::id())
                                    [<a href="{{ route('formUpdateMessage', $message->id) }}">Update</a>]
                                    [<a href="{{ route('deleteMessage', $message->id) }}">Delete</a>]
                                @endif
                            </li>
                        @endforeach
                    </ul>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
