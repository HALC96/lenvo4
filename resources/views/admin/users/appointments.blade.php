@extends('layouts.admin')

@section('title', 'Rendez-vous de ' . $user->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- En-tête -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Rendez-vous de {{ $user->name }}</h1>
                <p class="text-gray-600 mt-1">
                    <i class="fas fa-user-md mr-1"></i>Praticien • 
                    <i class="fas fa-envelope mr-1"></i>{{ $user->email }}
                    @if($user->telephone)
                        • <i class="fas fa-phone mr-1"></i>{{ $user->telephone }}
                    @endif
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.users.show', $user) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-user mr-2"></i>Profil
                </a>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation des onglets praticien -->
    <div class="bg-white rounded-lg shadow-md mb-6">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8 px-6">
                <a href="{{ route('admin.users.appointments', $user) }}" 
                   class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-calendar-alt mr-2"></i>Rendez-vous
                </a>
                <a href="{{ route('admin.users.patients', $user) }}" 
                   class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-users mr-2"></i>Patients
                </a>
                <a href="{{ route('admin.users.notes', $user) }}" 
                   class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-sticky-note mr-2"></i>Notes
                </a>
                <a href="{{ route('admin.users.planning', $user) }}" 
                   class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-calendar mr-2"></i>Planning
                </a>
            </nav>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('admin.users.appointments', $user) }}" class="flex flex-wrap gap-4 items-end">
            <!-- Recherche patient -->
            <div class="flex-1 min-w-64">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Rechercher un patient</label>
                <input type="text" 
                       name="search" 
                       id="search"
                       value="{{ request('search') }}"
                       placeholder="Nom ou email du patient..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Filtre par statut -->
            <div class="min-w-48">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les statuts</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminé</option>
                    <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Annulé</option>
                </select>
            </div>

            <!-- Filtre par date -->
            <div class="min-w-48">
                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                <input type="date" 
                       name="date" 
                       id="date"
                       value="{{ request('date') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Boutons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-search mr-2"></i>Filtrer
                </button>
                <a href="{{ route('admin.users.appointments', $user) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-times mr-2"></i>Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-blue-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-blue-600">{{ $appointments->total() }}</div>
            <div class="text-sm text-blue-600">Total rendez-vous</div>
        </div>
        <div class="bg-yellow-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-yellow-600">
                {{ $appointments->where('status', 'pending')->count() }}
            </div>
            <div class="text-sm text-yellow-600">En attente</div>
        </div>
        <div class="bg-green-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-green-600">
                {{ $appointments->where('status', 'completed')->count() }}
            </div>
            <div class="text-sm text-green-600">Terminés</div>
        </div>
        <div class="bg-red-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-red-600">
                {{ $appointments->where('status', 'canceled')->count() }}
            </div>
            <div class="text-sm text-red-600">Annulés</div>
        </div>
    </div>

    <!-- Tableau des rendez-vous -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Patient
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date & Heure
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Statut
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Notes
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($appointment->user->profile_photo_path)
                                    <img class="h-10 w-10 rounded-full object-cover mr-3" 
                                         src="{{ $appointment->user->profile_photo_url }}" 
                                         alt="Photo de {{ $appointment->user->name }}">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                        <span class="text-gray-600 font-medium">
                                            {{ strtoupper(substr($appointment->user->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $appointment->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $appointment->user->email }}</div>
                                    @if($appointment->user->telephone)
                                        <div class="text-sm text-gray-500">
                                            <i class="fas fa-phone text-xs mr-1"></i>{{ $appointment->user->telephone }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <i class="fas fa-calendar mr-1 text-blue-500"></i>
                                {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                            </div>
                            <div class="text-sm text-gray-500">
                                <i class="fas fa-clock mr-1 text-gray-400"></i>
                                {{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($appointment->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($appointment->status === 'confirmed') bg-blue-100 text-blue-800
                                @elseif($appointment->status === 'completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                @if($appointment->status === 'pending') 
                                    <i class="fas fa-clock mr-1"></i>En attente
                                @elseif($appointment->status === 'confirmed') 
                                    <i class="fas fa-check mr-1"></i>Confirmé
                                @elseif($appointment->status === 'completed') 
                                    <i class="fas fa-check-circle mr-1"></i>Terminé
                                @else 
                                    <i class="fas fa-times mr-1"></i>Annulé
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($appointment->notes)
                                <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $appointment->notes }}">
                                    <i class="fas fa-sticky-note mr-1 text-yellow-500"></i>
                                    {{ Str::limit($appointment->notes, 50) }}
                                </div>
                            @else
                                <span class="text-sm text-gray-400">Aucune note</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <!-- Voir les détails -->
                                <button onclick="showAppointmentModal({{ $appointment->id }})" 
                                        class="text-blue-600 hover:text-blue-900" title="Voir les détails">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <!-- Voir le patient -->
                                <a href="{{ route('admin.users.show', $appointment->user) }}" 
                                   class="text-green-600 hover:text-green-900" title="Voir le patient">
                                    <i class="fas fa-user"></i>
                                </a>

                                @if($appointment->notes)
                                    <!-- Voir les notes -->
                                    <button onclick="showNotesModal('{{ addslashes($appointment->notes) }}')" 
                                            class="text-yellow-600 hover:text-yellow-900" title="Voir les notes">
                                        <i class="fas fa-sticky-note"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            <div class="flex flex-col items-center py-8">
                                <i class="fas fa-calendar-alt text-gray-300 text-4xl mb-4"></i>
                                <p class="text-lg font-medium text-gray-900 mb-2">Aucun rendez-vous trouvé</p>
                                <p class="text-gray-500">
                                    @if(request()->hasAny(['search', 'status', 'date']))
                                        Essayez de modifier vos critères de recherche.
                                    @else
                                        Ce praticien n'a pas encore de rendez-vous.
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($appointments->hasPages())
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                <div class="flex items-center justify-between">
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700 leading-5">
                                Affichage de 
                                <span class="font-medium">{{ $appointments->firstItem() }}</span>
                                à 
                                <span class="font-medium">{{ $appointments->lastItem() }}</span>
                                sur 
                                <span class="font-medium">{{ $appointments->total() }}</span>
                                résultats
                            </p>
                        </div>

                        <div>
                            {{ $appointments->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal pour les détails du rendez-vous -->
<div id="appointmentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Détails du rendez-vous</h3>
                <button onclick="closeAppointmentModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="appointmentContent">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

<!-- Modal pour les notes -->
<div id="notesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Notes de consultation</h3>
                <button onclick="closeNotesModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="notesContent" class="text-sm text-gray-700 max-h-64 overflow-y-auto">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showAppointmentModal(appointmentId) {
    // Ici vous pourriez charger les détails via AJAX
    document.getElementById('appointmentModal').classList.remove('hidden');
    document.getElementById('appointmentContent').innerHTML = '<p class="text-gray-500">Chargement des détails...</p>';
}

function closeAppointmentModal() {
    document.getElementById('appointmentModal').classList.add('hidden');
}

function showNotesModal(notes) {
    document.getElementById('notesModal').classList.remove('hidden');
    document.getElementById('notesContent').innerHTML = notes.replace(/\n/g, '<br>');
}

function closeNotesModal() {
    document.getElementById('notesModal').classList.add('hidden');
}

// Fermer les modals en cliquant à l'extérieur
window.onclick = function(event) {
    const appointmentModal = document.getElementById('appointmentModal');
    const notesModal = document.getElementById('notesModal');
    
    if (event.target === appointmentModal) {
        closeAppointmentModal();
    }
    if (event.target === notesModal) {
        closeNotesModal();
    }
}
</script>
@endpush
@endsection