<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mes rendez-vous') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres et recherche -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form action="{{ route('praticien.appointments.index') }}" method="GET" class="space-y-4">
                        <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">
                            <!-- Recherche -->
                            <div class="flex-1">
                                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher un patient</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       placeholder="Nom ou email du patient..." 
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                            </div>

                            <!-- Filtre par statut -->
                            <div class="w-full md:w-1/4">
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                                <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                                    <option value="">Tous les statuts</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminé</option>
                                    <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Annulé</option>
                                </select>
                            </div>

                            <!-- Filtre par date -->
                            <div class="w-full md:w-1/4">
                                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                                <input type="date" name="date" id="date" value="{{ request('date') }}" 
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                            </div>

                            <!-- Bouton de recherche -->
                            <div class="w-full md:w-1/6 flex items-end">
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                    Filtrer
                                </button>
                            </div>
                        </div>
                    </form>

                    @if(request()->hasAny(['search', 'status', 'date']))
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('praticien.appointments.index') }}" class="text-sm text-emerald-600 hover:text-emerald-800 font-medium">
                            Réinitialiser les filtres
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Navigation rapide -->
            <div class="flex space-x-4 mb-6">
                <a href="{{ route('praticien.planning.day') }}" class="inline-flex items-center px-4 py-2 bg-white border border-emerald-300 rounded-md font-semibold text-xs text-emerald-700 uppercase tracking-widest shadow-sm hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition">
                    Vue journée
                </a>
                <a href="{{ route('praticien.planning.week') }}" class="inline-flex items-center px-4 py-2 bg-white border border-emerald-300 rounded-md font-semibold text-xs text-emerald-700 uppercase tracking-widest shadow-sm hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition">
                    Vue semaine
                </a>
                <a href="{{ route('praticien.planning') }}" class="inline-flex items-center px-4 py-2 bg-white border border-emerald-300 rounded-md font-semibold text-xs text-emerald-700 uppercase tracking-widest shadow-sm hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition">
                    Vue mois
                </a>
            </div>

            <!-- Liste des rendez-vous -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Liste des rendez-vous</h3>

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

                    @if($appointments->count() > 0)
                    <div class="overflow-x-auto mt-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Patient
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date & Heure
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Statut
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($appointments as $appointment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $appointment->user->name }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $appointment->user->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $appointment->time }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($appointment->status === 'pending')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                En attente
                                            </span>
                                        @elseif($appointment->status === 'confirmed')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Confirmé
                                            </span>
                                        @elseif($appointment->status === 'completed')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                Terminé
                                            </span>
                                        @elseif($appointment->status === 'canceled')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Annulé
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="{{ route('praticien.appointments.show', $appointment) }}" class="text-blue-600 hover:text-blue-900">
                                                Voir
                                            </a>
                                            <a href="{{ route('praticien.appointments.edit', $appointment) }}" class="text-emerald-600 hover:text-emerald-900">
                                                Modifier
                                            </a>
                                            
                                            @if($appointment->status === 'pending')
                                            <form action="{{ route('praticien.appointments.confirm', $appointment) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-green-600 hover:text-green-900">
                                                    Confirmer
                                                </button>
                                            </form>
                                            @endif
                                            
                                            @if($appointment->status === 'confirmed')
                                            <form action="{{ route('praticien.appointments.complete', $appointment) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-blue-600 hover:text-blue-900">
                                                    Terminer
                                                </button>
                                            </form>
                                            @endif
                                            
                                            @if($appointment->status !== 'canceled' && $appointment->status !== 'completed')
                                            <form action="{{ route('praticien.appointments.cancel', $appointment) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous?')">
                                                    Annuler
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $appointments->links() }}
                    </div>
                    @else
                    <div class="text-center py-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun rendez-vous</h3>
                        <p class="mt-1 text-sm text-gray-500">Aucun rendez-vous ne correspond à vos critères de recherche.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>