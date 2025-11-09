<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de commande') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="text-center mb-10">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Commande confirmée !</h2>
                        <p class="text-gray-600">Merci pour votre commande. Un email de confirmation a été envoyé à {{ auth()->user()->email }}.</p>
                    </div>

                    <div class="max-w-3xl mx-auto">
                        <!-- Récapitulatif de la commande -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold">Récapitulatif de la commande</h3>
                                <span class="text-gray-600 text-sm">Commande #{{ $order->id }}</span>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-4">
                                <div class="mb-4">
                                    <div class="text-sm text-gray-600 mb-1">Date de la commande</div>
                                    <div>{{ $order->created_at->format('d/m/Y à H:i') }}</div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="text-sm text-gray-600 mb-1">Statut de la commande</div>
                                    <div>
                                        @if($order->status == 'pending')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">En attente</span>
                                        @elseif($order->status == 'processing')
                                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">En traitement</span>
                                        @elseif($order->status == 'shipped')
                                            <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">Expédié</span>
                                        @elseif($order->status == 'completed')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Terminé</span>
                                        @elseif($order->status == 'canceled')
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Annulé</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ $order->status }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="text-sm text-gray-600 mb-1">Statut du paiement</div>
                                    <div>
                                        @if($order->payment_status == 'paid')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Payé</span>
                                        @elseif($order->payment_status == 'pending')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">En attente</span>
                                        @elseif($order->payment_status == 'failed')
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Échoué</span>
                                        @elseif($order->payment_status == 'refunded')
                                            <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Remboursé</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ $order->payment_status }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="text-sm text-gray-600 mb-1">Méthode de paiement</div>
                                    <div>
                                        @if($order->payment_method == 'card')
                                            Carte bancaire
                                        @elseif($order->payment_method == 'paypal')
                                            PayPal
                                        @elseif($order->payment_method == 'bank_transfer')
                                            Virement bancaire
                                        @elseif($order->payment_method == 'mobile')
                                            Paiement mobile
                                            @if(isset($order->mobile_number))
                                                ({{ $order->mobile_number }})
                                            @endif
                                        @else
                                            {{ $order->payment_method }}
                                        @endif
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="text-sm text-gray-600 mb-1">Adresse de livraison</div>
                                    <div class="whitespace-pre-line">{{ $order->shipping_address }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Détail des produits -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold mb-4">Produits commandés</h3>
                            
                            <div class="divide-y divide-gray-200">
                                @foreach($order->orderItems as $item)
                                    <div class="py-4 flex justify-between">
                                        <div>
                                            <div class="text-gray-900 font-medium">{{ $item->product->name }}</div>
                                            <div class="text-sm text-gray-600">
                                                {{ number_format($item->price, 2, ',', ' ') }} € x {{ $item->quantity }}
                                            </div>
                                        </div>
                                        <div class="font-medium">
                                            {{ number_format($item->price * $item->quantity, 2, ',', ' ') }} €
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="border-t border-gray-200 mt-4 pt-4">
                                <div class="flex justify-between text-sm">
                                    <span>Sous-total</span>
                                    <span>{{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; }), 2, ',', ' ') }} €</span>
                                </div>
                                
                                @if($order->shipping_cost)
                                    <div class="flex justify-between text-sm mt-2">
                                        <span>Frais de livraison</span>
                                        <span>{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</span>
                                    </div>
                                @endif
                                
                                @if($order->discount)
                                    <div class="flex justify-between text-sm mt-2 text-green-600">
                                        <span>Réduction</span>
                                        <span>-{{ number_format($order->discount, 2, ',', ' ') }} €</span>
                                    </div>
                                @endif
                                
                                <div class="flex justify-between font-bold text-lg mt-2 pt-2 border-t border-gray-200">
                                    <span>Total</span>
                                    <span>{{ number_format($order->total_amount, 2, ',', ' ') }} €</span>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="mt-8 flex justify-between">
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-md text-gray-800">
                                Retour au tableau de bord
                            </a>
                            <a href="{{ route('shop.products.index') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md">
                                Continuer les achats
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>