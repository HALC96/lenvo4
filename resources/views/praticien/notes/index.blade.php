<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mes Notes de Consultation') }}
            </h2>
            <a href="{{ route('praticien.notes.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Nouvelle Note
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres et recherche -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('praticien.notes.index') }}" method="GET" class="space-y-4">
                    <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">
                        <!-- Recherche dans les notes -->
                        <div class="flex-1">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher dans les notes</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Rechercher dans le contenu des notes..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>

                        <!-- Filtre par patient -->
                        <div class="w-full md:w-1/4">
                            <label for="patient" class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                            <select name="patient" id="patient" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">Tous les patients</option>
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}" {{ request('patient') == $patient->id ? 'selected' : '' }}>
                                        {{ $patient->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">
                        <!-- Période - De -->
                        <div class="w-full md:w-1/4">
                            <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                            <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>

                        <!-- Période - À -->
                        <div class="w-full md:w-1/4">
                            <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                            <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>

                        <!-- Boutons -->
                        <div class="w-full md:w-1/2 flex items-end space-x-4">
                            <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-md transition duration-150 ease-in-out">
                                Filtrer
                            </button>
                            <a href="{{ route('praticien.notes.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white text-center py-2 px-4 rounded-md transition duration-150 ease-in-out">
                                Réinitialiser
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Alertes -->
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Liste des notes -->
                    <div class="space-y-6">
                        @forelse ($notes as $note)
                            <div class="bg-white border rounded-lg shadow overflow-hidden">
                                <div class="border-b px-4 py-3 flex justify-between items-center bg-gray-50">
                                    <div>
                                        <div class="text-sm text-gray-600">Patient</div>
                                        <a href="{{ route('praticien.patients.show', $note->user_id) }}" class="text-lg font-semibold text-indigo-600 hover:text-indigo-900">{{ $note->user->name }}</a>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-600">Date</div>
                                        <div class="text-lg font-semibold">{{ \Carbon\Carbon::parse($note->date)->format('d/m/Y') }}</div>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="prose prose-sm max-w-none mb-4">
                                        <p>{{ Str::limit($note->notes, 300) }}</p>
                                    </div>
                                    <div class="flex justify-end space-x-2">
                                        <a href="{{ route('praticien.notes.show', $note) }}" class="text-indigo-600 hover:text-indigo-900">
                                            Voir plus
                                        </a>
                                        <span class="text-gray-300">|</span>
                                        <a href="{{ route('praticien.notes.edit', $note) }}" class="text-blue-600 hover:text-blue-900">
                                            Modifier
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-gray-50 p-4 rounded-lg text-center">
                                <p class="text-gray-500">Aucune note trouvée</p>
                                <a href="{{ route('praticien.notes.create') }}" class="mt-2 inline-flex items-center text-indigo-600 hover:text-indigo-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                    </svg>
                                    Créer une nouvelle note
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $notes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>