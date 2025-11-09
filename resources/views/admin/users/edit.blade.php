@extends('layouts.admin')

@section('title', 'Modifier l\'utilisateur')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- En-tête -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Modifier l'utilisateur</h1>
                <p class="text-gray-600 mt-1">{{ $user->name }} - {{ $user->email }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.users.show', $user) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-eye mr-2"></i>Voir
                </a>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>
    </div>

    <!-- Messages de succès/erreur -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Formulaire -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" 
                           name="email" 
                           id="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Téléphone -->
                <div>
                    <label for="telephone" class="block text-sm font-medium text-gray-700 mb-2">
                        Téléphone
                    </label>
                    <input type="tel" 
                           name="telephone" 
                           id="telephone"
                           value="{{ old('telephone', $user->telephone) }}"
                           placeholder="+33 6 12 34 56 78"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('telephone') border-red-500 @enderror">
                    @error('telephone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rôle -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                        Rôle <span class="text-red-500">*</span>
                    </label>
                    <select name="role" 
                            id="role" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('role') border-red-500 @enderror">
                        <option value="client" {{ old('role', $user->role) === 'client' ? 'selected' : '' }}>
                            <i class="fas fa-user mr-1"></i>Client
                        </option>
                        <option value="praticien" {{ old('role', $user->role) === 'praticien' ? 'selected' : '' }}>
                            <i class="fas fa-user-md mr-1"></i>Praticien
                        </option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            <i class="fas fa-user-shield mr-1"></i>Administrateur
                        </option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Photo de profil actuelle -->
            @if($user->profile_photo_path)
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Photo de profil actuelle</label>
                <div class="flex items-center space-x-4">
                    <img src="{{ $user->profile_photo_url }}" alt="Photo actuelle" class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">
                    <div class="text-sm text-gray-600">
                        <p>Photo actuelle de {{ $user->name }}</p>
                        <p class="text-xs text-gray-500">Vous pouvez la remplacer en sélectionnant une nouvelle image ci-dessous</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Nouvelle photo de profil -->
            <div class="mt-6">
                <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $user->profile_photo_path ? 'Changer la photo de profil' : 'Ajouter une photo de profil' }}
                </label>
                <input type="file" 
                       name="profile_photo" 
                       id="profile_photo"
                       accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('profile_photo') border-red-500 @enderror">
                <p class="mt-1 text-sm text-gray-500">Formats acceptés: JPG, PNG, GIF. Taille max: 1MB</p>
                @error('profile_photo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Informations sur le mot de passe -->
            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mr-2 mt-0.5"></i>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 mb-1">Modification du mot de passe</h4>
                        <p class="text-sm text-blue-700">
                            Pour changer le mot de passe de cet utilisateur, vous pouvez soit :
                        </p>
                        <ul class="text-sm text-blue-700 mt-2 list-disc list-inside">
                            <li>Utiliser la fonctionnalité "Mot de passe oublié" du site</li>
                            <li>Demander à l'utilisateur de changer son mot de passe via son profil</li>
                            <li>Créer une fonction admin dédiée (non implémentée actuellement)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Compte créé le</label>
                    <p class="text-sm text-gray-900">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Dernière modification</label>
                    <p class="text-sm text-gray-900">{{ $user->updated_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email vérifié</label>
                    <p class="text-sm">
                        @if($user->email_verified_at)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Vérifié le {{ $user->email_verified_at->format('d/m/Y') }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i>En attente de vérification
                            </span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">ID utilisateur</label>
                    <p class="text-sm text-gray-900 font-mono">#{{ $user->id }}</p>
                </div>
            </div>

            <!-- Avertissement pour les changements de rôle -->
            @if($user->role === 'admin')
            <div class="mt-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-yellow-500 mr-2 mt-0.5"></i>
                    <div>
                        <h4 class="text-sm font-medium text-yellow-800 mb-1">Attention - Compte Administrateur</h4>
                        <p class="text-sm text-yellow-700">
                            Cet utilisateur est actuellement administrateur. Modifier son rôle lui retirera tous les privilèges d'administration.
                            Assurez-vous qu'il existe d'autres comptes administrateurs avant de procéder à ce changement.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Boutons -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.users.show', $user) }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-md flex items-center">
                    <i class="fas fa-times mr-2"></i>Annuler
                </a>
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md flex items-center">
                    <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                </button>
            </div>
        </form>

        <!-- Section Actions supplémentaires -->
        <div class="mt-8 pt-6 border-t border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Actions supplémentaires</h3>
            <div class="flex flex-wrap gap-4">
                @if($user->role === 'praticien')
                    <a href="{{ route('admin.users.appointments', $user) }}" 
                       class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md flex items-center">
                        <i class="fas fa-calendar-alt mr-2"></i>Voir les rendez-vous
                    </a>
                    <a href="{{ route('admin.users.patients', $user) }}" 
                       class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-md flex items-center">
                        <i class="fas fa-users mr-2"></i>Voir les patients
                    </a>
                @endif
                
                @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $user) }}" 
                          method="POST" 
                          class="inline"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md flex items-center">
                            <i class="fas fa-trash mr-2"></i>Supprimer l'utilisateur
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection