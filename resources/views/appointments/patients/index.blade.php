<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mes patients') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres et recherche -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form action="{{ route('praticien.patients.index') }}" method="GET" class="space-y-4">
                        <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">
                            <!-- Recherche -->
                            <div class="flex-1">
                                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher un patient</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       placeholder="Nom ou email du patient..." 
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                            </div>

                            <!-- Bouton de recherche -->
                            <div class="w-full md:w-1/6 flex items-end">
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                    Rechercher
                                </button>
                            </div>
                        </div>
                    </form>

                    @if(request()->has('search'))
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('praticien.patients.index') }}" class="text-sm text-emerald-600 hover:text-emerald-800 font-medium">
                            Réinitialiser la recherche
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Liste des patients -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Liste des patients</h3>

                    @if(session('success'))
                    <div class="mb-4 bg-green-50 border-l-4 border-green-400 p-4 text-green-700">
                        <p>{{ session('success') }}</p>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="mb-4 bg-red-50 border-l-4 border-red-400 p-4 text-red-700">
                        <p>{{ session('error') }}</p>
                    </div>
                    @endif

                    @if($patients->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($patients as $patient)
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-800 font-bold text-xl">
                                        {{ substr($patient->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-lg font-semibold text-gray-900">{{ $patient->name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $patient->email }}</p>
                                    </div>
                                </div>
                                
                                <div class="mt-4 border-t border-gray-100 pt-4">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Consultations</span>
                                        <span class="font-medium text-emerald-600">{{ $patient->appointments_count }}</span>
                                    </div>
                                    @if($patient->last_appointment)
                                    <div class="flex justify-between text-sm mt-2">
                                        <span class="text-gray-600">Dernière consultation</span>
                                        <span class="font-medium">{{ \Carbon\Carbon::parse($patient->last_appointment->date)->format('d/m/Y') }}</span>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="mt-4 flex space-x-2 justify-end">
                                    <a href="{{ route('praticien.patients.show', $patient) }}" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                        Voir la fiche
                                    </a>
                                    <a href="{{ route('praticien.patients.notes', $patient) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                        Ajouter une note
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-6">
                        {{ $patients->links() }}
                    </div>
                    @else
                    <div class="text-center py-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun patient</h3>
                        <p class="mt-1 text-sm text-gray-500">Vous n'avez pas encore de patients ou aucun patient ne correspond à votre recherche.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>