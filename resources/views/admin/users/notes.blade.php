@extends('layouts.admin')

@section('title', 'Notes de ' . $user->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- En-tête -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Notes de consultation - {{ $user->name }}</h1>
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
                   class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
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
        <form method="GET" action="{{ route('admin.users.notes', $user) }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Recherche dans les notes -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Rechercher dans les notes</label>
                    <input type="text" 
                           name="search" 
                           id="search"
                           value="{{ request('search') }}"
                           placeholder="Mots-clés dans les notes..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Filtre par patient -->
                <div>
                    <label for="patient" class="block text-sm font-medium text-gray-700 mb-2">Patient</label>
                    <select name="patient" id="patient" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Tous les patients</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ request('patient') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Date de début -->
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">Date de début</label>
                    <input type="date" 
                           name="date_from" 
                           id="date_from"
                           value="{{ request('date_from') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Date de fin -->
                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2">Date de fin</label>
                    <input type="date" 
                           name="date_to" 
                           id="date_to"
                           value="{{ request('date_to') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Boutons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-search mr-2"></i>Filtrer
                </button>
                <a href="{{ route('admin.users.notes', $user) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-times mr-2"></i>Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-yellow-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-yellow-600">{{ $notes->total() }}</div>
            <div class="text-sm text-yellow-600">Total notes</div>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-blue-600">
                {{ $notes->groupBy('user_id')->count() }}
            </div>
            <div class="text-sm text-blue-600">Patients avec notes</div>
        </div>
        <div class="bg-green-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-green-600">
                {{ $notes->where('created_at', '>=', now()->startOfMonth())->count() }}
            </div>
            <div class="text-sm text-green-600">Ce mois-ci</div>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg">
            <div class="text-2xl font-bold text-purple-600">
                {{ $notes->where('created_at', '>=', now()->startOfWeek())->count() }}
            </div>
            <div class="text-sm text-purple-600">Cette semaine</div>
        </div>
    </div>

    <!-- Liste des notes -->
    <div class="space-y-4">
        @forelse($notes as $note)
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-200">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <!-- En-tête de la note -->
                    <div class="flex items-center mb-3">
                        @if($note->user->profile_photo_path)
                            <img class="h-10 w-10 rounded-full object-cover mr-3" 
                                 src="{{ $note->user->profile_photo_url }}" 
                                 alt="Photo de {{ $note->user->name }}">
                        @else
                            <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                <span class="text-gray-600 font-medium">
                                    {{ strtoupper(substr($note->user->name, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                        
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">{{ $note->user->name }}</h3>
                                    <div class="flex items-center text-sm text-gray-500 space-x-4">
                                        <span>
                                            <i class="fas fa-calendar mr-1"></i>
                                            {{ \Carbon\Carbon::parse($note->date)->format('d/m/Y') }}
                                        </span>
                                        <span>
                                            <i class="fas fa-clock mr-1"></i>
                                            {{ \Carbon\Carbon::parse($note->time)->format('H:i') }}
                                        </span>
                                        @if($note->user->telephone)
                                            <span>
                                                <i class="fas fa-phone mr-1"></i>
                                                {{ $note->user->telephone }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-2">
                                    <!-- Badge du statut du RDV -->
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($note->status === 'completed') bg-green-100 text-green-800
                                        @elseif($note->status === 'confirmed') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        @if($note->status === 'completed') 
                                            <i class="fas fa-check-circle mr-1"></i>Consultation terminée
                                        @elseif($note->status === 'confirmed') 
                                            <i class="fas fa-check mr-1"></i>RDV confirmé
                                        @else 
                                            <i class="fas fa-sticky-note mr-1"></i>Note libre
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu de la note -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                        <div class="prose prose-sm max-w-none">
                            <div class="text-gray-800 whitespace-pre-wrap">{{ $note->notes }}</div>
                        </div>
                    </div>

                    <!-- Métadonnées -->
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <div class="flex items-center space-x-4">
                            <span>
                                <i class="fas fa-file-medical mr-1"></i>
                                ID consultation : #{{ $note->id }}
                            </span>
                            <span>
                                <i class="fas fa-user mr-1"></i>
                                Patient ID : #{{ $note->user->id }}
                            </span>
                        </div>
                        <div>
                            <span>Créé le {{ $note->created_at->format('d/m/Y à H:i') }}</span>
                            @if($note->updated_at != $note->created_at)
                                <span class="ml-2">• Modifié le {{ $note->updated_at->format('d/m/Y à H:i') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="ml-4 flex flex-col space-y-2">
                    <button onclick="printNote({{ $note->id }})" 
                            class="text-blue-600 hover:text-blue-900 p-2 rounded hover:bg-blue-50" title="Imprimer">
                        <i class="fas fa-print"></i>
                    </button>
                    
                    <button onclick="exportNote({{ $note->id }})" 
                            class="text-green-600 hover:text-green-900 p-2 rounded hover:bg-green-50" title="Exporter PDF">
                        <i class="fas fa-file-pdf"></i>
                    </button>
                    
                    <a href="{{ route('admin.users.show', $note->user) }}" 
                       class="text-purple-600 hover:text-purple-900 p-2 rounded hover:bg-purple-50" title="Voir le patient">
                        <i class="fas fa-user"></i>
                    </a>
                    
                    <button onclick="showNoteDetails({{ json_encode($note) }})" 
                            class="text-gray-600 hover:text-gray-900 p-2 rounded hover:bg-gray-50" title="Détails">
                        <i class="fas fa-info-circle"></i>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-sticky-note text-gray-300 text-6xl mb-6"></i>
            <h3 class="text-xl font-medium text-gray-900 mb-2">Aucune note trouvée</h3>
            <p class="text-gray-500 mb-6">
                @if(request()->hasAny(['search', 'patient', 'date_from', 'date_to']))
                    Aucune note ne correspond à vos critères de recherche.
                @else
                    Ce praticien n'a pas encore rédigé de notes de consultation.
                @endif
            </p>
            @if(request()->hasAny(['search', 'patient', 'date_from', 'date_to']))
                <a href="{{ route('admin.users.notes', $user) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    <i class="fas fa-times mr-2"></i>Réinitialiser les filtres
                </a>
            @endif
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notes->hasPages())
        <div class="mt-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-700 leading-5">
                        Affichage de 
                        <span class="font-medium">{{ $notes->firstItem() }}</span>
                        à 
                        <span class="font-medium">{{ $notes->lastItem() }}</span>
                        sur 
                        <span class="font-medium">{{ $notes->total() }}</span>
                        notes
                    </p>
                </div>
                <div>
                    {{ $notes->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal pour les détails de la note -->
<div id="noteDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-4/5 max-w-3xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Détails de la consultation</h3>
                <button onclick="closeNoteDetailsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="noteDetailsContent">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function printNote(noteId) {
    // Créer une nouvelle fenêtre pour l'impression
    const printWindow = window.open('', '_blank');
    const noteElement = document.querySelector(`[data-note-id="${noteId}"]`);
    
    if (noteElement) {
        printWindow.document.write(`
            <html>
                <head>
                    <title>Note de consultation #${noteId}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { border-bottom: 2px solid #ccc; padding-bottom: 10px; margin-bottom: 20px; }
                        .content { line-height: 1.6; }
                        .meta { margin-top: 20px; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>Note de consultation</h2>
                        <p>Praticien: {{ $user->name }}</p>
                    </div>
                    <div class="content">
                        ${noteElement.innerHTML}
                    </div>
                    <div class="meta">
                        <p>Imprimé le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}</p>
                    </div>
                </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    }
}

function exportNote(noteId) {
    // Ici vous pourriez implémenter l'export PDF
    alert('Fonctionnalité d\'export PDF à implémenter');
}

function showNoteDetails(note) {
    document.getElementById('noteDetailsModal').classList.remove('hidden');
    
    const content = `
        <div class="space-y-6">
            <!-- Informations patient -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-2">Informations patient</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <label class="font-medium text-gray-700">Nom :</label>
                        <p class="text-gray-900">${note.user.name}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Email :</label>
                        <p class="text-gray-900">${note.user.email}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Téléphone :</label>
                        <p class="text-gray-900">${note.user.telephone || 'Non renseigné'}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Patient depuis :</label>
                        <p class="text-gray-900">${new Date(note.user.created_at).toLocaleDateString('fr-FR')}</p>
                    </div>
                </div>
            </div>
            
            <!-- Informations consultation -->
            <div class="bg-blue-50 p-4 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-2">Informations consultation</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <label class="font-medium text-gray-700">Date :</label>
                        <p class="text-gray-900">${new Date(note.date).toLocaleDateString('fr-FR')}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Heure :</label>
                        <p class="text-gray-900">${note.time}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Statut :</label>
                        <p class="text-gray-900">${note.status === 'completed' ? 'Terminé' : note.status === 'confirmed' ? 'Confirmé' : 'En attente'}</p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">ID consultation :</label>
                        <p class="text-gray-900">#${note.id}</p>
                    </div>
                </div>
            </div>
            
            <!-- Notes complètes -->
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Notes de consultation</h4>
                <div class="bg-white border rounded-lg p-4 max-h-64 overflow-y-auto">
                    <div class="whitespace-pre-wrap text-gray-800">${note.notes}</div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex justify-end space-x-2 pt-4 border-t">
                <button onclick="printNote(${note.id})" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    <i class="fas fa-print mr-2"></i>Imprimer
                </button>
                <button onclick="exportNote(${note.id})" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                    <i class="fas fa-file-pdf mr-2"></i>Export PDF
                </button>
            </div>
        </div>
    `;
    
    document.getElementById('noteDetailsContent').innerHTML = content;
}

function closeNoteDetailsModal() {
    document.getElementById('noteDetailsModal').classList.add('hidden');
}

// Fermer le modal en cliquant à l'extérieur
window.onclick = function(event) {
    const modal = document.getElementById('noteDetailsModal');
    if (event.target === modal) {
        closeNoteDetailsModal();
    }
}
</script>
@endpush
@endsection