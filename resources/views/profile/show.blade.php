<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mon profil') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Sidebar de navigation -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sticky top-20">
                        <div class="flex flex-col items-center mb-6">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <div class="mb-4">
                                    <img class="h-24 w-24 rounded-full object-cover border-4 border-emerald-100" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </div>
                            @endif
                            <h3 class="text-lg font-semibold text-gray-800">{{ Auth::user()->name }}</h3>
                            <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                            <p class="mt-1 px-3 py-1 bg-emerald-100 text-emerald-800 text-xs rounded-full uppercase font-semibold">
                                {{ ucfirst(Auth::user()->role) }}
                            </p>
                        </div>

                        <nav class="space-y-1">
                            <a href="#profile-info" class="group flex items-center px-3 py-2 text-sm font-medium rounded-md bg-emerald-50 text-emerald-700" aria-current="page">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 mr-2 h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Informations du profil
                            </a>
                            <a href="#password" class="group flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 mr-2 h-5 w-5 text-gray-400 group-hover:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                                Mot de passe
                            </a>
                            <a href="#2fa" class="group flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 mr-2 h-5 w-5 text-gray-400 group-hover:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Authentification à deux facteurs
                            </a>
                            <a href="#sessions" class="group flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 mr-2 h-5 w-5 text-gray-400 group-hover:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Sessions de navigateur
                            </a>
                            <a href="#delete-account" class="group flex items-center px-3 py-2 text-sm font-medium rounded-md text-red-700 hover:bg-red-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 mr-2 h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Supprimer le compte
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Contenu principal -->
                <div class="md:col-span-3 space-y-6">
                    <!-- Informations du profil -->
                    <div id="profile-info" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                            @livewire('profile.update-profile-information-form')
                        @endif
                    </div>

                    <!-- Mot de passe -->
                    <div id="password" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                            @livewire('profile.update-password-form')
                        @endif
                    </div>

                    <!-- Authentification à deux facteurs -->
                    <div id="2fa" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                            @livewire('profile.two-factor-authentication-form')
                        @endif
                    </div>

                    <!-- Sessions de navigateur -->
                    <div id="sessions" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        @livewire('profile.logout-other-browser-sessions-form')
                    </div>

                    <!-- Suppression du compte -->
                    <div id="delete-account" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                            @livewire('profile.delete-user-form')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>