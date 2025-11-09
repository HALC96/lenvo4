<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Paiement Mobile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="max-w-md mx-auto">
                        <div class="text-center mb-8">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Paiement par Mobile</h2>
                            <p class="text-gray-600 mb-4">Commande #{{ $order->id }} - {{ number_format($order->total_amount, 2, ',', ' ') }} €</p>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-semibold mb-4">Instructions</h3>
                            <p class="mb-4">Pour finaliser votre paiement par mobile, veuillez suivre ces étapes :</p>
                            
                            <ol class="list-decimal list-inside space-y-3 text-gray-700">
                                <li>Ouvrez l'application de paiement mobile sur votre téléphone</li>
                                <li>Sélectionnez l'option "Payer un commerçant"</li>
                                <li>Entrez le code marchand : <span class="font-semibold">EXEMPLE123</span></li>
                                <li>Saisissez le montant: <span class="font-semibold">{{ number_format($order->total_amount, 2, ',', ' ') }} €</span></li>
                                <li>Ajoutez la référence: <span class="font-semibold">CMD{{ $order->id }}</span></li>
                                <li>Validez le paiement avec votre code PIN</li>
                            </ol>
                            
                            <div class="mt-6 p-4 bg-yellow-50 text-yellow-800 rounded-lg">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                    <p>Utilisez le numéro mobile que vous avez fourni : <strong>{{ $order->mobile_number ?? 'Non spécifié' }}</strong></p>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="mb-6 text-gray-600">Une fois le paiement effectué, cliquez sur le bouton ci-dessous pour continuer.</p>
                            
                            <form action="{{ route('shop.payment.confirm', $order) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-md shadow-sm">
                                    J'ai effectué le paiement
                                </button>
                            </form>
                            
                            <a href="{{ route('dashboard') }}" class="block mt-4 text-sm text-gray-600 hover:text-gray-800">
                                Je paierai plus tard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>