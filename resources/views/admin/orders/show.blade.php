<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détails de la commande #') . $order->id }}
            </h2>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Alertes -->
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Informations générales -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informations de la commande</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Client</p>
                                    <p class="mt-1 text-lg font-semibold">{{ $order->user->name }}</p>
                                    <p class="text-gray-600">{{ $order->user->email }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Date de commande</p>
                                    <p class="mt-1 text-lg font-semibold">{{ $order->created_at->format('d/m/Y') }}</p>
                                    <p class="text-gray-600">à {{ $order->created_at->format('H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Montant total</p>
                                    <p class="mt-1 text-xl font-semibold text-emerald-600">{{ number_format($order->total_amount, 2, ',', ' ') }} €</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Statut de la commande</p>
                                    <p class="mt-1">
                                        @if ($order->status == 'pending')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                En attente
                                            </span>
                                        @elseif ($order->status == 'processing')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                En traitement
                                            </span>
                                        @elseif ($order->status == 'shipped')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                                Expédié
                                            </span>
                                        @elseif ($order->status == 'completed')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Terminé
                                            </span>
                                        @elseif ($order->status == 'canceled')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Annulé
                                            </span>
                                        @else
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                {{ $order->status }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Statut du paiement</p>
                                    <p class="mt-1">
                                        @if ($order->payment_status == 'paid')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Payé
                                            </span>
                                        @elseif ($order->payment_status == 'pending')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                En attente
                                            </span>
                                        @elseif ($order->payment_status == 'failed')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Échoué
                                            </span>
                                        @elseif ($order->payment_status == 'refunded')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                                Remboursé
                                            </span>
                                        @else
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                {{ $order->payment_status }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Méthode de paiement</p>
                                    <p class="mt-1">
                                        @if ($order->payment_method == 'card')
                                            Carte bancaire
                                        @elseif ($order->payment_method == 'paypal')
                                            PayPal
                                        @elseif ($order->payment_method == 'bank_transfer')
                                            Virement bancaire
                                        @elseif ($order->payment_method == 'mobile')
                                            Paiement mobile
                                            @if (isset($order->mobile_number))
                                                <span class="block text-sm text-gray-600">{{ $order->mobile_number }}</span>
                                            @endif
                                        @else
                                            {{ $order->payment_method ?? 'Non spécifiée' }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Adresse de livraison -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Adresse de livraison</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="whitespace-pre-line">{{ $order->shipping_address }}</p>
                        </div>
                    </div>

                    <!-- Produits commandés -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Produits commandés</h3>
                        <div class="bg-gray-50 p-4 rounded-lg overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($order->orderItems as $item)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="h-10 w-10 flex-shrink-0">
                                                        @if ($item->product->image)
                                                            <img class="h-10 w-10 rounded-md object-cover" src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name }}">
                                                        @else
                                                            <div class="h-10 w-10 rounded-md bg-gray-100 flex items-center justify-center text-gray-500">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                </svg>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                                        <div class="text-sm text-gray-500">Réf. {{ $item->product->id }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ number_format($item->price, 2, ',', ' ') }} €</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $item->quantity }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                {{ number_format($item->price * $item->quantity, 2, ',', ' ') }} €
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right text-sm font-medium">
                                            Sous-total:
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            {{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; }), 2, ',', ' ') }} €
                                        </td>
                                    </tr>
                                    @if (isset($order->shipping_cost) && $order->shipping_cost > 0)
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right text-sm font-medium">
                                            Frais de livraison:
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            {{ number_format($order->shipping_cost, 2, ',', ' ') }} €
                                        </td>
                                    </tr>
                                    @endif
                                    @if (isset($order->discount) && $order->discount > 0)
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-green-600">
                                            Réduction:
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium text-green-600">
                                            -{{ number_format($order->discount, 2, ',', ' ') }} €
                                        </td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right text-base font-bold">
                                            Total:
                                        </td>
                                        <td class="px-6 py-4 text-right text-base font-bold">
                                            {{ number_format($order->total_amount, 2, ',', ' ') }} €
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap justify-between items-center">
                        <div class="flex space-x-2 mb-4 sm:mb-0">
                            <a href="{{ route('admin.orders.edit', $order) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Modifier
                            </a>
                            
                            @if ($order->status == 'canceled')
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ? Cette action est irréversible.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Supprimer
                                    </button>
                                </form>
                            @endif
                        </div>
                        
                        <div class="flex flex-wrap space-x-2">
                            @if ($order->status == 'pending')
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="processing">
                                    <input type="hidden" name="payment_status" value="{{ $order->payment_status }}">
                                    <input type="hidden" name="shipping_address" value="{{ $order->shipping_address }}">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mb-2">
                                        En traitement
                                    </button>
                                </form>
                            @endif
                            
                            @if ($order->status == 'processing')
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="shipped">
                                    <input type="hidden" name="payment_status" value="{{ $order->payment_status }}">
                                    <input type="hidden" name="shipping_address" value="{{ $order->shipping_address }}">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mb-2">
                                        Marquer comme expédié
                                    </button>
                                </form>
                            @endif
                            
                            @if ($order->status == 'shipped')
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="completed">
                                    <input type="hidden" name="payment_status" value="{{ $order->payment_status }}">
                                    <input type="hidden" name="shipping_address" value="{{ $order->shipping_address }}">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 mb-2">
                                        Marquer comme livré
                                    </button>
                                </form>
                            @endif
                            
                            @if ($order->status != 'canceled' && $order->status != 'completed')
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="canceled">
                                    <input type="hidden" name="payment_status" value="{{ $order->payment_status }}">
                                    <input type="hidden" name="shipping_address" value="{{ $order->shipping_address }}">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 mb-2" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?');">
                                        Annuler la commande
                                    </button>
                                </form>
                            @endif
                            
                            @if ($order->payment_status == 'pending')
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="{{ $order->status }}">
                                    <input type="hidden" name="payment_status" value="paid">
                                    <input type="hidden" name="shipping_address" value="{{ $order->shipping_address }}">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 mb-2">
                                        Marquer comme payé
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>