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
                    Edit Message #{{ $message->id }}
                    Edit Message #<?php echo htmlspecialchars($message->id); ?><br>
                    <br>
                    <form method="post" action="{{ url('updateMessage') }}">
                        <input type="hidden" name="id" value="{{ $message->id }}">
                        <input type="text" name="message" value="{{ $message->message }}">
                        <button type="submit">Update Message</button>
                    </form>
                    <br>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
