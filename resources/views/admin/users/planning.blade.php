@extends('layouts.admin')

@section('title', 'Planning de ' . $user->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- En-tête -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Planning de {{ $user->name }}</h1>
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
                   class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-users mr-2"></i>Patients
                </a>
                <a href="{{ route('admin.users.notes', $user) }}" 
                   class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-sticky-note mr-2"></i>Notes
                </a>
                <a href="{{ route('admin.users.planning', $user) }}" 
                   class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-calendar mr-2"></i>Planning
                </a>
            </nav>
        </div>
    </div>

    <!-- Navigation du calendrier -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <h2 class="text-xl font-semibold text-gray-900">
                    {{ $date->locale('fr')->isoFormat('MMMM YYYY') }}
                </h2>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.users.planning', array_merge(['user' => $user], $previousMonthLink)) }}" 
                       class="p-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-600">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <a href="{{ route('admin.users.planning', array_merge(['user' => $user], $nextMonthLink)) }}" 
                       class="p-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-600">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Boutons de vue -->
                <div class="flex bg-gray-100 rounded-lg p-1">
                    <button onclick="changeView('month')" 
                            class="px-3 py-1 rounded bg-blue-500 text-white text-sm font-medium">
                        Mois
                    </button>
                    <button onclick="changeView('week')" 
                            class="px-3 py-1 rounded text-gray-600 hover:bg-gray-200 text-sm font-medium">
                        Semaine
                    </button>
                    <button onclick="changeView('day')" 
                            class="px-3 py-1 rounded text-gray-600 hover:bg-gray-200 text-sm font-medium">
                        Jour
                    </button>
                </div>
                
                <!-- Bouton aujourd'hui -->
                <a href="{{ route('admin.users.planning', $user) }}" 
                   class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-md text-sm">
                    Aujourd'hui
                </a>
            </div>
        </div>
    </div>

    <!-- Légende -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <div class="flex items-center justify-center space-x-8 text-sm">
            <div class="flex items-center">
                <div class="w-4 h-4 bg-yellow-200 border border-yellow-400 rounded mr-2"></div>
                <span class="text-gray-700">En attente</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 bg-blue-200 border border-blue-400 rounded mr-2"></div>
                <span class="text-gray-700">Confirmé</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 bg-green-200 border border-green-400 rounded mr-2"></div>
                <span class="text-gray-700">Terminé</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 bg-red-200 border border-red-400 rounded mr-2"></div>
                <span class="text-gray-700">Annulé</span>
            </div>
        </div>
    </div>

    <!-- Calendrier mensuel -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- En-tête des jours -->
        <div class="grid grid-cols-7 bg-gray-50">
            @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $day)
                <div class="p-4 text-center text-sm font-medium text-gray-700 border-r border-gray-200 last:border-r-0">
                    {{ $day }}
                </div>
            @endforeach
        </div>

        <!-- Grille du calendrier -->
        <div class="grid grid-cols-7">
            @foreach($calendar as $index => $day)
                <div class="min-h-32 p-2 border-r border-b border-gray-200 last:border-r-0 
                     {{ $day['current'] ? 'bg-white' : 'bg-gray-50' }}
                     {{ isset($day['today']) && $day['today'] ? 'bg-blue-50' : '' }}">
                    
                    <!-- Numéro du jour -->
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium 
                            {{ $day['current'] ? 'text-gray-900' : 'text-gray-400' }}
                            {{ isset($day['today']) && $day['today'] ? 'text-blue-600 font-bold' : '' }}">
                            {{ $day['day'] }}
                        </span>
                        
                        @if($day['current'] && count($day['appointments']) > 0)
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-blue-500 rounded-full">
                                {{ count($day['appointments']) }}
                            </span>
                        @endif
                    </div>

                    <!-- Rendez-vous du jour -->
                    @if($day['current'])
                        <div class="space-y-1">
                            @foreach($day['appointments']->take(3) as $appointment)
                                <div class="text-xs p-1 rounded cursor-pointer truncate
                                    @if($appointment->status === 'pending') bg-yellow-200 text-yellow-800 border border-yellow-300
                                    @elseif($appointment->status === 'confirmed') bg-blue-200 text-blue-800 border border-blue-300
                                    @elseif($appointment->status === 'completed') bg-green-200 text-green-800 border border-green-300
                                    @else bg-red-200 text-red-800 border border-red-300 @endif"
                                    onclick="showAppointmentDetails({{ json_encode($appointment) }})"
                                    title="{{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }} - {{ $appointment->user->name }}">
                                    
                                    <div class="flex items-center">
                                        <span class="font-medium">{{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }}</span>
                                        <span class="ml-1 truncate">{{ $appointment->user->name }}</span>
                                    </div>
                                </div>
                            @endforeach
                            
                            @if(count($day['appointments']) > 3)
                                <div class="text-xs text-gray-500 text-center py-1">
                                    +{{ count($day['appointments']) - 3 }} autres
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Statistiques du mois -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-calendar-alt text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">RDV ce mois</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ collect($calendar)->where('current', true)->sum(function($day) { return count($day['appointments']); }) }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Terminés</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ collect($calendar)->where('current', true)->sum(function($day) { 
                            return $day['appointments']->where('status', 'completed')->count(); 
                        }) }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">En attente</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ collect($calendar)->where('current', true)->sum(function($day) { 
                            return $day['appointments']->where('status', 'pending')->count(); 
                        }) }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Patients uniques</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ collect($calendar)->where('current', true)->flatMap(function($day) { 
                            return $day['appointments']->pluck('user_id'); 
                        })->unique()->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour les détails du rendez-vous -->
<div id="appointmentDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-4/5 max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Détails du rendez-vous</h3>
                <button onclick="closeAppointmentDetailsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="appointmentDetailsContent">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

<!-- Modal pour la vue journalière -->
<div id="dayViewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-5 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Planning détaillé</h3>
                <button onclick="closeDayViewModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="dayViewContent">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showAppointmentDetails(appointment) {
    document.getElementById('appointmentDetailsModal').classList.remove('hidden');
    
    const statusLabels = {
        'pending': 'En attente',
        'confirmed': 'Confirmé', 
        'completed': 'Terminé',
        'canceled': 'Annulé'
    };
    
    const statusColors = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'confirmed': 'bg-blue-100 text-blue-800',
        'completed': 'bg-green-100 text-green-800',
        'canceled': 'bg-red-100 text-red-800'
    };
    
    const content = `
        <div class="space-y-6">
            <!-- Informations du rendez-vous -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-3">Informations du rendez-vous</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <label class="font-medium text-gray-700">Date :</label>
                        <p class="text-gray-900">${new Date(appointment.date).toLocaleDateString('fr-FR')}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Heure :</label>
                        <p class="text-gray-900">${appointment.time}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Statut :</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusColors[appointment.status]}">
                            ${statusLabels[appointment.status]}
                        </span>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">ID :</label>
                        <p class="text-gray-900">#${appointment.id}</p>
                    </div>
                </div>
            </div>
            
            <!-- Informations patient -->
            <div class="bg-blue-50 p-4 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-3">Informations patient</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <label class="font-medium text-gray-700">Nom :</label>
                        <p class="text-gray-900">${appointment.user.name}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Email :</label>
                        <p class="text-gray-900">${appointment.user.email}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Téléphone :</label>
                        <p class="text-gray-900">${appointment.user.telephone || 'Non renseigné'}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Patient ID :</label>
                        <p class="text-gray-900">#${appointment.user.id}</p>
                    </div>
                </div>
            </div>
            
            ${appointment.notes ? `
                <div class="bg-yellow-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900 mb-3">Notes de consultation</h4>
                    <div class="bg-white border rounded p-3 max-h-32 overflow-y-auto">
                        <p class="text-sm text-gray-800 whitespace-pre-wrap">${appointment.notes}</p>
                    </div>
                </div>
            ` : ''}
            
            <!-- Actions -->
            <div class="flex justify-end space-x-2 pt-4 border-t">
                <a href="/admin/users/${appointment.user.id}" 
                   class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    <i class="fas fa-user mr-2"></i>Voir le patient
                </a>
                <button onclick="printAppointment(${appointment.id})" 
                        class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                    <i class="fas fa-print mr-2"></i>Imprimer
                </button>
            </div>
        </div>
    `;
    
    document.getElementById('appointmentDetailsContent').innerHTML = content;
}

function closeAppointmentDetailsModal() {
    document.getElementById('appointmentDetailsModal').classList.add('hidden');
}

function changeView(view) {
    // Ici vous pourriez implémenter la logique pour changer de vue
    if (view === 'day' || view === 'week') {
        document.getElementById('dayViewModal').classList.remove('hidden');
        
        let content = '';
        if (view === 'day') {
            content = '<p class="text-center text-gray-500 py-8">Vue journalière à implémenter</p>';
        } else {
            content = '<p class="text-center text-gray-500 py-8">Vue hebdomadaire à implémenter</p>';
        }
        
        document.getElementById('dayViewContent').innerHTML = content;
    }
}

function closeDayViewModal() {
    document.getElementById('dayViewModal').classList.add('hidden');
}

function printAppointment(appointmentId) {
    window.print();
}

// Fermer les modals en cliquant à l'extérieur
window.onclick = function(event) {
    const detailsModal = document.getElementById('appointmentDetailsModal');
    const dayModal = document.getElementById('dayViewModal');
    
    if (event.target === detailsModal) {
        closeAppointmentDetailsModal();
    }
    if (event.target === dayModal) {
        closeDayViewModal();
    }
}

// Navigation clavier
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeAppointmentDetailsModal();
        closeDayViewModal();
    }
});
</script>
@endpush
@endsection