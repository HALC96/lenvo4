<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détails de la note') }}
            </h2>
            <a href="{{ route('praticien.notes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- En-tête de la note -->
                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <div class="flex flex-col md:flex-row justify-between">
                            <div class="mb-4 md:mb-0">
                                <p class="text-sm font-medium text-gray-500">Patient</p>
                                <div class="flex items-center mt-1">
                                    <a href="{{ route('praticien.patients.show', $note->user_id) }}" class="text-lg font-semibold text-indigo-600 hover:text-indigo-900">{{ $note->user->name }}</a>
                                </div>
                                <p class="text-gray-600">{{ $note->user->email }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-500">Date de la note</p>
                                <p class="text-lg font-semibold">{{ \Carbon\Carbon::parse($note->date)->format('d/m/Y') }}</p>
                                <p class="text-gray-600">{{ \Carbon\Carbon::parse($note->time)->format('H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu de la note -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Contenu de la note</h3>
                        <div class="bg-white border p-4 rounded-lg min-h-[200px]">
                            <div class="prose max-w-none">
                                {!! nl2br(e($note->notes)) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-8 flex space-x-3">
                        <a href="{{ route('praticien.notes.edit', $note) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Modifier
                        </a>
                        <a href="{{ route('praticien.patients.show', $note->user_id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Voir le profil du patient
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>