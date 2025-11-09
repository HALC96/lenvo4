<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mon Panier') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(count($cartItems) > 0)
                        <form action="{{ route('shop.cart.update') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($cartItems as $id => $item)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="h-10 w-10 rounded-md overflow-hidden bg-gray-100 flex-shrink-0">
                                                            @if($item['image'])
                                                                <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" class="h-10 w-10 object-cover">
                                                            @else
                                                                <div class="h-10 w-10 bg-gray-200 flex items-center justify-center text-gray-500">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                    </svg>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">{{ $item['name'] }}</div>
                                                            <div class="text-sm text-gray-500 truncate max-w-xs">{{ $item['description'] }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm text-gray-900">{{ number_format($item['price'], 2, ',', ' ') }} €</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <input type="number" name="quantities[{{ $id }}]" value="{{ $item['quantity'] }}" min="1" max="100" class="w-16 border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm">
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} €</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <button type="button" onclick="document.getElementById('remove-form-{{ $id }}').submit()" class="text-red-600 hover:text-red-900">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                    <form id="remove-form-{{ $id }}" action="{{ route('shop.cart.remove') }}" method="POST" class="hidden">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="id" value="{{ $id }}">
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-6 flex justify-between">
                                <div class="flex space-x-2">
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                                        Mettre à jour le panier
                                    </button>
                                    <a href="{{ route('shop.cart.clear') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                                        Vider le panier
                                    </a>
                                </div>
                                <a href="{{ route('shop.products.index') }}" class="text-indigo-600 hover:text-indigo-800 px-4 py-2">
                                    Continuer les achats
                                </a>
                            </div>
                        </form>

                        <!-- Récapitulatif et commande -->
                        <div class="mt-10 border-t pt-6">
                            <div class="md:flex md:justify-between">
                                <div class="md:w-1/2 mb-6 md:mb-0">
                                    <h3 class="text-lg font-semibold mb-4">Récapitulatif de la commande</h3>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex justify-between mb-2">
                                            <span>Sous-total</span>
                                            <span>{{ number_format($subtotal, 2, ',', ' ') }} €</span>
                                        </div>
                                        <div class="flex justify-between mb-2">
                                            <span>Frais de livraison</span>
                                            <span>{{ number_format($shipping, 2, ',', ' ') }} €</span>
                                        </div>
                                        @if($discount > 0)
                                            <div class="flex justify-between mb-2 text-green-600">
                                                <span>Réduction</span>
                                                <span>-{{ number_format($discount, 2, ',', ' ') }} €</span>
                                            </div>
                                        @endif
                                        <div class="flex justify-between font-bold text-lg border-t pt-2 mt-2">
                                            <span>Total</span>
                                            <span>{{ number_format($total, 2, ',', ' ') }} €</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="md:w-1/2 md:pl-6">
                                    <h3 class="text-lg font-semibold mb-4">Finaliser ma commande</h3>
                                    <form action="{{ route('shop.checkout.process') }}" method="POST">
                                        @csrf
                                        <div class="space-y-4">
                                            <div>
                                                <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1">Adresse de livraison</label>
                                                <textarea name="shipping_address" id="shipping_address" rows="3" class="w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm" required>{{ old('shipping_address', auth()->user()->address ?? '') }}</textarea>
                                                @error('shipping_address')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Mode de paiement</label>
                                                <select name="payment_method" id="payment_method" class="w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm" required>
                                                    <option value="card">Carte bancaire</option>
                                                    <option value="paypal">PayPal</option>
                                                    <option value="bank_transfer">Virement bancaire</option>
                                                </select>
                                                @error('payment_method')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div class="mt-6">
                                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 px-4 rounded-md font-semibold">
                                                    Passer la commande
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <h2 class="text-2xl font-semibold text-gray-800 mb-2">Votre panier est vide</h2>
                            <p class="text-gray-600 mb-6">Vous n'avez pas encore ajouté d'articles à votre panier.</p>
                            <a href="{{ route('shop.products.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                                Découvrir nos produits
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>