<x-app-layout>
    <!-- Hero Section avec Header intégré -->
    <div class="relative py-16 md:py-24 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0">
            <div class="absolute top-0 -left-4 w-96 h-96 bg-emerald-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>
        
        <div class="relative container mx-auto px-6 md:px-12">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-flex items-center px-6 py-3 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium text-purple-200 mb-6">
                    <i data-lucide="shopping-cart" class="w-4 h-4 mr-2"></i>
                    Gestion de votre panier
                </div>
                <h1 class="text-4xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                    Mon Panier
                </h1>
                <p class="text-xl md:text-2xl text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Finalisez votre sélection et procédez au paiement sécurisé
                </p>
            </div>
        </div>
    </div>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <div class="container mx-auto px-6 md:px-12 py-16">
            <!-- Messages de feedback ultra-modernes -->
            @if(session('success'))
                <div class="mb-8 transform animate-slideInDown">
                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white p-6 rounded-2xl shadow-lg border border-emerald-200">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i data-lucide="check-circle" class="w-6 h-6"></i>
                            </div>
                            <div class="ml-3">
                                <p class="font-medium">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 transform animate-slideInDown">
                    <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-2xl shadow-lg border border-red-200">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i data-lucide="alert-circle" class="w-6 h-6"></i>
                            </div>
                            <div class="ml-3">
                                <p class="font-medium">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(count($cartItems) > 0)
                <!-- Contenu du panier -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                    <!-- Section Articles -->
                    <div class="xl:col-span-2">
                        <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl overflow-hidden border border-white/20">
                            <div class="p-8">
                                <div class="flex items-center mb-8">
                                    <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mr-4">
                                        <i data-lucide="shopping-bag" class="w-6 h-6 text-white"></i>
                                    </div>
                                    <h2 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                                        Vos articles ({{ count($cartItems) }})
                                    </h2>
                                </div>

                                <form action="{{ route('shop.cart.update') }}" method="POST" id="cart-form">
                                    @csrf
                                    @method('PATCH')
                                    
                                    <div class="space-y-6">
                                        @foreach($cartItems as $id => $item)
                                            <div class="group bg-gradient-to-br from-white to-slate-50 rounded-2xl p-6 border border-slate-200 hover:border-purple-200 transition-all duration-300 shadow-lg hover:shadow-xl">
                                                <div class="flex items-center space-x-6">
                                                    <!-- Image du produit -->
                                                    <div class="relative flex-shrink-0">
                                                        <div class="w-20 h-20 bg-gradient-to-br from-slate-100 to-slate-200 rounded-xl overflow-hidden shadow-md">
                                                            @if($item['image'])
                                                                <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                                            @else
                                                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                                    <i data-lucide="image" class="w-8 h-8"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <!-- Informations produit -->
                                                    <div class="flex-grow min-w-0">
                                                        <h3 class="text-lg font-bold text-slate-900 mb-1 truncate">{{ $item['name'] }}</h3>
                                                        <p class="text-slate-600 text-sm mb-3 line-clamp-2">{{ $item['description'] }}</p>
                                                        
                                                        <div class="flex items-center justify-between">
                                                            <div class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                                                                {{ number_format($item['price'], 2, ',', ' ') }} €
                                                            </div>
                                                            
                                                            <!-- Contrôle quantité -->
                                                            <div class="flex items-center space-x-4">
                                                                <div class="flex items-center bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
                                                                    <button type="button" class="p-2 hover:bg-slate-50 text-slate-600 transition-colors" onclick="decrementQuantity('{{ $id }}')">
                                                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                                                    </button>
                                                                    <input type="number" name="quantities[{{ $id }}]" id="quantity-{{ $id }}" value="{{ $item['quantity'] }}" min="1" max="100" class="w-16 text-center border-0 focus:ring-0 text-sm font-semibold bg-transparent">
                                                                    <button type="button" class="p-2 hover:bg-slate-50 text-slate-600 transition-colors" onclick="incrementQuantity('{{ $id }}')">
                                                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                                                    </button>
                                                                </div>
                                                                
                                                                <div class="text-lg font-bold text-slate-900">
                                                                    {{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} €
                                                                </div>
                                                                
                                                                <button type="button" onclick="document.getElementById('remove-form-{{ $id }}').submit()" class="group p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-all duration-300">
                                                                    <i data-lucide="trash-2" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Form de suppression caché -->
                                            <form id="remove-form-{{ $id }}" action="{{ route('shop.cart.remove') }}" method="POST" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $id }}">
                                            </form>
                                        @endforeach
                                    </div>

                                    <!-- Actions panier -->
                                    <div class="mt-8 pt-6 border-t border-slate-200">
                                        <div class="flex flex-wrap gap-4 justify-between items-center">
                                            <div class="flex gap-3">
                                                <button type="submit" class="group bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-600 hover:from-blue-700 hover:via-blue-800 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                                    <span class="flex items-center">
                                                        <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
                                                        Mettre à jour
                                                    </span>
                                                </button>
                                                <a href="{{ route('shop.cart.clear') }}" class="group bg-gradient-to-r from-slate-500 to-slate-600 hover:from-slate-600 hover:to-slate-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                                    <span class="flex items-center">
                                                        <i data-lucide="trash" class="w-4 h-4 mr-2"></i>
                                                        Vider le panier
                                                    </span>
                                                </a>
                                            </div>
                                            <a href="{{ route('shop.products.index') }}" class="group text-purple-600 hover:text-purple-700 font-medium py-3 px-6 rounded-xl hover:bg-purple-50 transition-all duration-300">
                                                <span class="flex items-center">
                                                    <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                                                    Continuer les achats
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Section Commande -->
                    <div class="xl:col-span-1">
                        <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl border border-white/20 sticky top-8">
                            <!-- Récapitulatif -->
                            <div class="p-8 border-b border-slate-200">
                                <div class="flex items-center mb-6">
                                    <div class="w-10 h-10 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-lg flex items-center justify-center mr-3">
                                        <i data-lucide="calculator" class="w-5 h-5 text-white"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-900">Récapitulatif</h3>
                                </div>
                                
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center py-2">
                                        <span class="text-slate-600">Sous-total</span>
                                        <span class="font-semibold text-slate-900">{{ number_format($subtotal, 2, ',', ' ') }} €</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2">
                                        <span class="text-slate-600">Frais de livraison</span>
                                        <span class="font-semibold text-slate-900">{{ number_format($shipping, 2, ',', ' ') }} €</span>
                                    </div>
                                    @if($discount > 0)
                                        <div class="flex justify-between items-center py-2 text-emerald-600">
                                            <span class="flex items-center">
                                                <i data-lucide="tag" class="w-4 h-4 mr-1"></i>
                                                Réduction
                                            </span>
                                            <span class="font-semibold">-{{ number_format($discount, 2, ',', ' ') }} €</span>
                                        </div>
                                    @endif
                                    <div class="border-t border-slate-200 pt-4">
                                        <div class="flex justify-between items-center">
                                            <span class="text-lg font-bold text-slate-900">Total</span>
                                            <span class="text-2xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                                                {{ number_format($total, 2, ',', ' ') }} €
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Formulaire de commande -->
                            <div class="p-8">
                                <div class="flex items-center mb-6">
                                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                                        <i data-lucide="credit-card" class="w-5 h-5 text-white"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-900">Finaliser la commande</h3>
                                </div>
                                
                                <form action="{{ route('shop.checkout.process') }}" method="POST" class="space-y-6">
                                    @csrf
                                    
                                    <!-- Adresse de livraison -->
                                    <div class="space-y-2">
                                        <label for="shipping_address" class="block text-sm font-semibold text-slate-700">
                                            <i data-lucide="map-pin" class="w-4 h-4 inline mr-1"></i>
                                            Adresse de livraison
                                        </label>
                                        <textarea name="shipping_address" id="shipping_address" rows="3" class="w-full rounded-xl border-0 bg-slate-50 shadow-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent py-3 px-4 text-slate-900 placeholder-slate-400 transition-all duration-300" required placeholder="Votre adresse complète de livraison...">{{ old('shipping_address', auth()->user()->address ?? '') }}</textarea>
                                        @error('shipping_address')
                                            <p class="text-sm text-red-600 flex items-center">
                                                <i data-lucide="alert-circle" class="w-4 h-4 mr-1"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <!-- Mode de paiement -->
                                    <div class="space-y-2">
                                        <label for="payment_method" class="block text-sm font-semibold text-slate-700">
                                            <i data-lucide="credit-card" class="w-4 h-4 inline mr-1"></i>
                                            Mode de paiement
                                        </label>
                                        <select name="payment_method" id="payment_method" class="w-full rounded-xl border-0 bg-slate-50 shadow-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent py-3 px-4 text-slate-900 transition-all duration-300" required onchange="toggleMobileField()">
                                            <option value="card">💳 Carte bancaire</option>
                                            <option value="paypal">🌐 PayPal</option>
                                            <option value="bank_transfer">🏦 Virement bancaire</option>
                                            <option value="mobile">📱 Paiement mobile</option>
                                        </select>
                                        @error('payment_method')
                                            <p class="text-sm text-red-600 flex items-center">
                                                <i data-lucide="alert-circle" class="w-4 h-4 mr-1"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <!-- Champ numéro mobile -->
                                    <div id="mobile_field" style="display: none;" class="space-y-2">
                                        <label for="mobile_number" class="block text-sm font-semibold text-slate-700">
                                            <i data-lucide="smartphone" class="w-4 h-4 inline mr-1"></i>
                                            Numéro de téléphone mobile
                                        </label>
                                        <input type="text" name="mobile_number" id="mobile_number" class="w-full rounded-xl border-0 bg-slate-50 shadow-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent py-3 px-4 text-slate-900 placeholder-slate-400 transition-all duration-300" placeholder="Ex: +33 6 12 34 56 78">
                                        @error('mobile_number')
                                            <p class="text-sm text-red-600 flex items-center">
                                                <i data-lucide="alert-circle" class="w-4 h-4 mr-1"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <!-- Bouton de commande -->
                                    <button type="submit" class="group w-full bg-gradient-to-r from-emerald-600 via-emerald-700 to-teal-600 hover:from-emerald-700 hover:via-emerald-800 hover:to-teal-700 text-white font-bold py-4 px-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 relative overflow-hidden">
                                        <span class="relative z-10 flex items-center justify-center text-lg">
                                            <i data-lucide="lock" class="w-5 h-5 mr-2"></i>
                                            Passer la commande
                                        </span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Panier vide -->
                <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl border border-white/20 p-16 text-center">
                    <div class="w-32 h-32 bg-gradient-to-r from-slate-200 to-slate-300 rounded-full flex items-center justify-center mx-auto mb-8">
                        <i data-lucide="shopping-cart" class="w-16 h-16 text-slate-500"></i>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent mb-4">
                        Votre panier est vide
                    </h2>
                    <p class="text-xl text-slate-600 mb-8 max-w-md mx-auto">
                        Découvrez notre sélection de produits et ajoutez vos favoris au panier
                    </p>
                    <a href="{{ route('shop.products.index') }}" class="group inline-flex items-center bg-gradient-to-r from-emerald-600 via-emerald-700 to-teal-600 hover:from-emerald-700 hover:via-emerald-800 hover:to-teal-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                        <i data-lucide="shopping-bag" class="w-5 h-5 mr-2"></i>
                        Découvrir nos produits
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Styles CSS personnalisés -->
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translate3d(0, -100%, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }
        .animate-slideInDown {
            animation: slideInDown 0.5s ease-out;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <!-- JavaScript -->
    <script>
        // Initialiser les icônes Lucide
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });

        function toggleMobileField() {
            const paymentMethod = document.getElementById('payment_method').value;
            const mobileField = document.getElementById('mobile_field');
            const mobileInput = document.getElementById('mobile_number');
            
            if (paymentMethod === 'mobile') {
                mobileField.style.display = 'block';
                mobileInput.setAttribute('required', 'required');
            } else {
                mobileField.style.display = 'none';
                mobileInput.removeAttribute('required');
            }
        }

        function incrementQuantity(id) {
            const input = document.getElementById('quantity-' + id);
            const value = parseInt(input.value);
            const max = parseInt(input.getAttribute('max'));
            
            if (value < max) {
                input.value = value + 1;
            }
        }
        
        function decrementQuantity(id) {
            const input = document.getElementById('quantity-' + id);
            const value = parseInt(input.value);
            
            if (value > 1) {
                input.value = value - 1;
            }
        }
        
        // Exécuter au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            toggleMobileField();
        });
    </script>
</x-app-layout>