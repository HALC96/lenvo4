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

            <h2 class="text-2xl font-bold text-center text-emerald-800 mb-6">Réinitialisation du mot de passe</h2>

            <div class="mb-6 text-sm text-gray-600 text-center">
                {{ __('Vous avez oublié votre mot de passe ? Pas de problème. Indiquez-nous simplement votre adresse e-mail et nous vous enverrons un lien de réinitialisation.') }}
            </div>

            @if (session('status'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="block">
                    <x-label for="email" value="{{ __('Email') }}" class="text-emerald-800" />
                    <x-input id="email" class="block mt-1 w-full border-emerald-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 rounded-md shadow-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                </div>

                <div class="flex items-center justify-center mt-6">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('Envoyer le lien de réinitialisation') }}
                    </button>
                </div>
                
                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-emerald-600 hover:text-emerald-800">
                        {{ __('Retour à la page de connexion') }}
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