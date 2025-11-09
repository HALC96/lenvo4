<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-r from-emerald-800 to-emerald-600">
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <div class="flex justify-center mb-6">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <svg width="50" height="50" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#4CAF50;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#2E7D32;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <path d="M60 10 L110 35 L110 85 L60 110 L10 85 L10 35 Z" fill="url(#logoGradient)" />
                        <text x="30" y="75" font-family="Arial" font-weight="900" font-size="40" fill="white">PL</text>
                    </svg>
                    <div class="text-emerald-800 font-bold">
                        <span class="block text-xl">PRISCA</span>
                        <span class="block text-sm text-emerald-600">LENVO</span>
                    </div>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-center text-emerald-800 mb-6">Créer un compte</h2>

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <x-label for="name" value="{{ __('Nom complet') }}" class="text-emerald-800" />
                    <x-input id="name" class="block mt-1 w-full border-emerald-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 rounded-md shadow-sm" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                </div>

                <div class="mt-4">
                    <x-label for="email" value="{{ __('Email') }}" class="text-emerald-800" />
                    <x-input id="email" class="block mt-1 w-full border-emerald-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 rounded-md shadow-sm" type="email" name="email" :value="old('email')" required autocomplete="username" />
                </div>

                <div class="mt-4">
                    <x-label for="telephone" value="{{ __('Téléphone') }}" class="text-emerald-800" />
                    <x-input id="telephone" class="block mt-1 w-full border-emerald-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 rounded-md shadow-sm" type="tel" name="telephone" :value="old('telephone')" placeholder="+33 6 12 34 56 78" autocomplete="tel" />
                    <p class="mt-1 text-xs text-gray-500">Optionnel - Utile pour les consultations et rendez-vous</p>
                </div>

                <div class="mt-4">
                    <x-label for="role" value="{{ __('Type de compte') }}" class="text-emerald-800" />
                    <select id="role" name="role" class="block mt-1 w-full border-emerald-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 rounded-md shadow-sm">
                        <option value="client" {{ old('role') === 'client' ? 'selected' : '' }}>Client</option>
                        <option value="praticien" {{ old('role') === 'praticien' ? 'selected' : '' }}>Praticien</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Les comptes praticiens nécessitent une vérification par l'administration.</p>
                </div>

                <div class="mt-4">
                    <x-label for="password" value="{{ __('Mot de passe') }}" class="text-emerald-800" />
                    <x-input id="password" class="block mt-1 w-full border-emerald-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 rounded-md shadow-sm" type="password" name="password" required autocomplete="new-password" />
                </div>

                <div class="mt-4">
                    <x-label for="password_confirmation" value="{{ __('Confirmation du mot de passe') }}" class="text-emerald-800" />
                    <x-input id="password_confirmation" class="block mt-1 w-full border-emerald-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 rounded-md shadow-sm" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="mt-4">
                        <x-label for="terms">
                            <div class="flex items-center">
                                <x-checkbox name="terms" id="terms" required class="border-emerald-300 text-emerald-600 focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 rounded" />

                                <div class="ml-2">
                                    {!! __('J\'accepte les :terms_of_service et :privacy_policy', [
                                            'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-emerald-600 hover:text-emerald-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">'.__('Conditions d\'utilisation').'</a>',
                                            'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-emerald-600 hover:text-emerald-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">'.__('Politique de confidentialité').'</a>',
                                    ]) !!}
                                </div>
                            </div>
                        </x-label>
                    </div>
                @endif

                <div class="flex items-center justify-end mt-6">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('S\'inscrire') }}
                    </button>
                </div>
                
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">{{ __('Déjà inscrit ?') }}</p>
                    <a href="{{ route('login') }}" class="mt-2 inline-block text-emerald-600 hover:text-emerald-800 font-semibold">
                        {{ __('Se connecter') }}
                    </a>
                </div>
            </form>
        </div>
        
        <div class="mt-6 text-center text-white">
            <a href="{{ route('home') }}" class="inline-flex items-center text-white hover:text-emerald-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Retour à l\'accueil') }}
            </a>
        </div>
    </div>
</x-guest-layout>