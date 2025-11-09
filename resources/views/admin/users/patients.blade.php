@extends('layouts.admin')

@section('title', 'Patients de ' . $user->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- En-tête -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Patients de {{ $user->name }}</h1>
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
                   class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-calendar-alt mr-2"></i>Rendez-vous
                </a>
                <a href="{{ route('admin.users.patients', $user) }}" 
                   class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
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
        <form method="GET" action="{{ route('admin.users.patients', $user) }}" class="flex flex-wrap gap-4 items-end">
            <!-- Recherche patient -->
            <div class="flex-1 min-w-64">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Rechercher un patient</label>
                <input type="text" 
                       name="search" 
                       id="search"
                       value="{{ request('search') }}"
                       placeholder="Nom, email ou téléphone..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Tri -->
            <div class="min-w-48">
                <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">Trier par</label>
                <select name="sort" id="sort" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Nom (A-Z)</option>
                    <option value="email" {{ request('sort') === 'email' ? 'selected' : '' }}>Email</option>
                    <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>Date d'inscription</option>
                </select>
            </div>

            <!-- Direction du tri -->
            <div class="min-w-32">
                <label for="direction" class="block text-sm font-medium text-gray-700 mb-2">Ordre</label>
                <select name="direction" id="direction" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="asc" {{ request('direction') === 'asc' ? 'selected' : '' }}>Croissant</option>
                    <option value="desc" {{ request('direction') === 'desc' ? 'selected' : '' }}>Décroissant</option>
                </select>
            </div>

            <!-- Boutons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-search mr-2"></i>Filtrer
                </button>
                <a href="{{ route('admin.users.patients', $user) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-times mr-2"></i>Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-blue-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-blue-600">{{ $patients->total() }}</div>
            <div class="text-sm text-blue-600">Total patients</div>
        </div>
        <div class="bg-green-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-green-600">
                {{ $patients->where('email_verified_at', '!=', null)->count() }}
            </div>
            <div class="text-sm text-green-600">Comptes vérifiés</div>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-purple-600">
                {{ $patients->sum('appointments_count') }}
            </div>
            <div class="text-sm text-purple-600">Total RDV</div>
        </div>
        <div class="bg-yellow-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-yellow-600">
                {{ $patients->where('last_appointment', '!=', null)->count() }}
            </div>
            <div class="text-sm text-yellow-600">Patients actifs</div>
        </div>
    </div>

    <!-- Tableau des patients -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Patient
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Contact
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Rendez-vous
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Dernier RDV
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Statut
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($patients as $patient)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($patient->profile_photo_path)
                                    <img class="h-12 w-12 rounded-full object-cover mr-4" 
                                         src="{{ $patient->profile_photo_url }}" 
                                         alt="Photo de {{ $patient->name }}">
                                @else
                                    <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center mr-4">
                                        <span class="text-gray-600 font-medium text-lg">
                                            {{ strtoupper(substr($patient->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $patient->name }}</div>
                                    <div class="text-sm text-gray-500">
                                        Patient depuis {{ $patient->created_at->format('M Y') }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <i class="fas fa-envelope mr-1 text-gray-400"></i>{{ $patient->email }}
                            </div>
                            @if($patient->telephone)
                                <div class="text-sm text-gray-500">
                                    <i class="fas fa-phone mr-1 text-green-500"></i>{{ $patient->telephone }}
                                </div>
                            @else
                                <div class="text-sm text-gray-400">
                                    <i class="fas fa-phone mr-1"></i>Non renseigné
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-calendar-alt mr-1"></i>{{ $patient->appointments_count }} RDV
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($patient->last_appointment)
                                <div class="text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($patient->last_appointment->date)->format('d/m/Y') }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        @if($patient->last_appointment->status === 'completed') bg-green-100 text-green-800
                                        @elseif($patient->last_appointment->status === 'confirmed') bg-blue-100 text-blue-800
                                        @elseif($patient->last_appointment->status === 'pending') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800 @endif">
                                        @if($patient->last_appointment->status === 'completed') Terminé
                                        @elseif($patient->last_appointment->status === 'confirmed') Confirmé
                                        @elseif($patient->last_appointment->status === 'pending') En attente
                                        @else Annulé @endif
                                    </span>
                                </div>
                            @else
                                <span class="text-sm text-gray-400">Aucun RDV</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($patient->email_verified_at)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Vérifié
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i>En attente
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <!-- Voir le profil du patient -->
                                <a href="{{ route('admin.users.show', $patient) }}" 
                                   class="text-blue-600 hover:text-blue-900" title="Voir le profil">
                                    <i class="fas fa-user"></i>
                                </a>

                                <!-- Voir l'historique des RDV -->
                                <button onclick="showPatientHistory({{ $patient->id }})" 
                                        class="text-green-600 hover:text-green-900" title="Historique des RDV">
                                    <i class="fas fa-history"></i>
                                </button>

                                <!-- Contact rapide -->
                                <div class="relative inline-block text-left" x-data="{ open: false }">
                                    <button @click="open = !open" 
                                            class="text-purple-600 hover:text-purple-900" title="Contact">
                                        <i class="fas fa-envelope"></i>
                                        <i class="fas fa-chevron-down ml-1 text-xs"></i>
                                    </button>
                                    
                                    <div x-show="open" 
                                         @click.away="open = false"
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="absolute right-0 z-10 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
                                        <div class="py-1">
                                            <a href="mailto:{{ $patient->email }}" 
                                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-envelope mr-2 text-blue-500"></i>Envoyer un email
                                            </a>
                                            @if($patient->telephone)
                                                <a href="tel:{{ $patient->telephone }}" 
                                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-phone mr-2 text-green-500"></i>Appeler
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Informations détaillées -->
                                <button onclick="showPatientDetails({{ json_encode($patient) }})" 
                                        class="text-gray-600 hover:text-gray-900" title="Plus d'infos">
                                    <i class="fas fa-info-circle"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            <div class="flex flex-col items-center py-8">
                                <i class="fas fa-users text-gray-300 text-4xl mb-4"></i>
                                <p class="text-lg font-medium text-gray-900 mb-2">Aucun patient trouvé</p>
                                <p class="text-gray-500">
                                    @if(request()->has('search'))
                                        Essayez de modifier vos critères de recherche.
                                    @else
                                        Ce praticien n'a pas encore de patients.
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
        @if($patients->hasPages())
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                <div class="flex items-center justify-between">
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700 leading-5">
                                Affichage de 
                                <span class="font-medium">{{ $patients->firstItem() }}</span>
                                à 
                                <span class="font-medium">{{ $patients->lastItem() }}</span>
                                sur 
                                <span class="font-medium">{{ $patients->total() }}</span>
                                résultats
                            </p>
                        </div>

                        <div>
                            {{ $patients->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal pour l'historique du patient -->
<div id="historyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-4/5 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Historique des rendez-vous</h3>
                <button onclick="closeHistoryModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="historyContent">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

<!-- Modal pour les détails du patient -->
<div id="detailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Détails du patient</h3>
                <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="detailsContent">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
function showPatientHistory(patientId) {
    document.getElementById('historyModal').classList.remove('hidden');
    document.getElementById('historyContent').innerHTML = '<p class="text-gray-500">Chargement de l\'historique...</p>';
    
    // Ici vous pourriez charger l'historique via AJAX
    // fetch(`/admin/patients/${patientId}/history`)...
}

function closeHistoryModal() {
    document.getElementById('historyModal').classList.add('hidden');
}

function showPatientDetails(patient) {
    document.getElementById('detailsModal').classList.remove('hidden');
    
    const content = `
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nom complet</label>
                <p class="text-sm text-gray-900">${patient.name}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <p class="text-sm text-gray-900">${patient.email}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                <p class="text-sm text-gray-900">${patient.telephone || 'Non renseigné'}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Inscription</label>
                <p class="text-sm text-gray-900">${new Date(patient.created_at).toLocaleDateString('fr-FR')}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Rendez-vous</label>
                <p class="text-sm text-gray-900">${patient.appointments_count} au total</p>
            </div>
            <div class="pt-4 border-t">
                <a href="/admin/users/${patient.id}" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-center block">
                    Voir le profil complet
                </a>
            </div>
        </div>
    `;
    
    document.getElementById('detailsContent').innerHTML = content;
}

function closeDetailsModal() {
    document.getElementById('detailsModal').classList.add('hidden');
}

// Fermer les modals en cliquant à l'extérieur
window.onclick = function(event) {
    const historyModal = document.getElementById('historyModal');
    const detailsModal = document.getElementById('detailsModal');
    
    if (event.target === historyModal) {
        closeHistoryModal();
    }
    if (event.target === detailsModal) {
        closeDetailsModal();
    }
}
</script>
@endpush
@endsection