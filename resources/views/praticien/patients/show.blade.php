<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Profil Patient') }}
            </h2>
            <a href="{{ route('praticien.patients.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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

            <!-- Informations du patient -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex flex-col md:flex-row">
                        <div class="md:w-1/3 flex flex-col items-center mb-6 md:mb-0">
                            @if($patient->profile_photo_url)
                                <img class="h-32 w-32 rounded-full object-cover" src="{{ $patient->profile_photo_url }}" alt="{{ $patient->name }}">
                            @else
                                <div class="h-32 w-32 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <span class="text-indigo-800 text-4xl font-semibold">{{ substr($patient->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <h3 class="mt-4 text-xl font-semibold text-gray-900">{{ $patient->name }}</h3>
                            <p class="text-gray-600">{{ $patient->email }}</p>
                        </div>
                        <div class="md:w-2/3 md:pl-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informations</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Nombre de rendez-vous</p>
                                    <p class="mt-1 text-lg">{{ count($appointments) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Date d'inscription</p>
                                    <p class="mt-1 text-lg">{{ $patient->created_at->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Dernier rendez-vous</p>
                                    <p class="mt-1 text-lg">
                                        @if(count($appointments) > 0)
                                            {{ \Carbon\Carbon::parse($appointments[0]->date)->format('d/m/Y') }}
                                        @else
                                            Aucun rendez-vous
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Prochain rendez-vous</p>
                                    <p class="mt-1 text-lg">
                                        @php
                                            $nextAppointment = $appointments->where('date', '>=', now()->format('Y-m-d'))
                                                ->where('status', '!=', 'canceled')
                                                ->sortBy('date')
                                                ->first();
                                        @endphp
                                        @if($nextAppointment)
                                            {{ \Carbon\Carbon::parse($nextAppointment->date)->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($nextAppointment->time)->format('H:i') }}
                                        @else
                                            Aucun rendez-vous prévu
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="mt-6 flex space-x-3">
                                <a href="{{ route('praticien.patients.notes', $patient) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Ajouter une note
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Historique des rendez-vous -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Historique des rendez-vous</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Heure</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($appointments as $appointment)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($appointment->status == 'pending')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    En attente
                                                </span>
                                            @elseif ($appointment->status == 'confirmed')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Confirmé
                                                </span>
                                            @elseif ($appointment->status == 'completed')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    Terminé
                                                </span>
                                            @elseif ($appointment->status == 'canceled')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Annulé
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900">
                                                @if ($appointment->notes)
                                                    {{ Str::limit($appointment->notes, 50) }}
                                                @else
                                                    <span class="text-gray-500 italic">Aucune note</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex items-center justify-end space-x-2">
                                                <a href="{{ route('praticien.appointments.show', $appointment) }}" class="text-indigo-600 hover:text-indigo-900">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                                    </svg>
                                                </a>
                                                <a href="{{ route('praticien.appointments.edit', $appointment) }}" class="text-blue-600 hover:text-blue-900">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center">
                                            <div class="text-gray-500">Aucun rendez-vous trouvé</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Dernières notes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Dernières notes</h3>
                        <a href="{{ route('praticien.notes.create') }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-5 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-500 focus:outline-none focus:border-indigo-700 focus:shadow-outline-indigo active:bg-indigo-700 transition ease-in-out duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Nouvelle note
                        </a>
                    </div>

                    @php
                        $notesAppointments = $appointments
                            ->whereNotNull('notes')
                            ->where('notes', '!=', '')
                            ->sortByDesc('date')
                            ->take(3);
                    @endphp

                    @if(count($notesAppointments) > 0)
                        <div class="space-y-4">
                            @foreach($notesAppointments as $noteAppointment)
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">{{ \Carbon\Carbon::parse($noteAppointment->date)->format('d/m/Y') }}</p>
                                            <h4 class="text-md font-semibold text-gray-900">Consultation</h4>
                                        </div>
                                        <a href="{{ route('praticien.appointments.show', $noteAppointment) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">
                                            Voir détails
                                        </a>
                                    </div>
                                    <div class="prose prose-sm max-w-none">
                                        <p>{{ Str::limit($noteAppointment->notes, 200) }}</p>
                                    </div>
                                </div>
                            @endforeach
                            
                            @if(count($notesAppointments) < count($appointments->whereNotNull('notes')->where('notes', '!=', '')))
                                <div class="text-center mt-4">
                                    <a href="{{ route('praticien.notes.index') }}?patient={{ $patient->id }}" class="text-indigo-600 hover:text-indigo-900">
                                        Voir toutes les notes →
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-500 italic">Aucune note enregistrée pour ce patient.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>