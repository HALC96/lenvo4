<x-app-layout>
    <!-- Hero Section avec Header intégré -->
    <div class="relative py-16 md:py-24 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0">
            <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-96 h-96 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>
        
        <div class="relative container mx-auto px-6 md:px-12">
            <!-- Header Navigation -->
            <div class="flex justify-between items-center mb-8">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center">
                        <i data-lucide="shopping-bag" class="w-6 h-6 text-white"></i>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                        {{ $product->name }}
                    </h1>
                </div>
                <a href="{{ route('shop.cart.index') }}" class="group relative bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white font-bold py-3 px-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 border border-white/20">
                    <span class="flex items-center">
                        <i data-lucide="shopping-cart" class="w-5 h-5 mr-2"></i>
                        Panier
                        @if(session()->has('cart') && count(session()->get('cart')) > 0)
                            <span class="ml-2 bg-emerald-500 text-white rounded-full px-3 py-1 text-sm font-bold">
                                {{ count(session()->get('cart')) }}
                            </span>
                        @endif
                    </span>
                </a>
            </div>
            
            <!-- Breadcrumb moderne -->
            <div class="flex items-center space-x-3 text-purple-200">
                <a href="{{ route('shop.products.index') }}" class="hover:text-white transition-colors duration-300 flex items-center">
                    <i data-lucide="store" class="w-4 h-4 mr-1"></i>
                    Boutique
                </a>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <a href="{{ route('shop.categories.show', $product->category->slug) }}" class="hover:text-white transition-colors duration-300">
                    {{ $product->category->name }}
                </a>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span class="text-white font-medium">{{ $product->name }}</span>
            </div>
        </div>
    </div>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <div class="container mx-auto px-6 md:px-12 py-16">
            <!-- Messages de feedback ultra-modernes -->
            @if (session('success'))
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

            @if (session('error'))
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

            <!-- Contenu principal du produit -->
            <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl overflow-hidden border border-white/20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    <!-- Section Image -->
                    <div class="relative p-8 lg:p-12">
                        <div class="sticky top-24 bg-gradient-to-br from-slate-50 to-white rounded-2xl overflow-hidden shadow-xl border border-slate-200">
                            <div class="aspect-square relative group">
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-8 group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Informations -->
                    <div class="p-8 lg:p-12 space-y-8">
                        <!-- En-tête produit -->
                        <div class="space-y-4">
                            <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-emerald-100 to-teal-100 rounded-full">
                                <i data-lucide="tag" class="w-4 h-4 text-emerald-600 mr-2"></i>
                                <a href="{{ route('shop.categories.show', $product->category->slug) }}" class="text-emerald-800 font-semibold hover:text-emerald-900 transition-colors">
                                    {{ $product->category->name }}
                                </a>
                            </div>
                            
                            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                                {{ $product->name }}
                            </h1>
                            
                            <div class="flex items-center space-x-4">
                                <div class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                                    {{ number_format($product->price, 2, ',', ' ') }} €
                                </div>
                            </div>
                        </div>
                        
                        <!-- Statut de disponibilité -->
                        <div class="p-4 rounded-2xl">
                            @if($product->stock > 10)
                                <div class="flex items-center bg-gradient-to-r from-emerald-50 to-teal-50 p-4 rounded-xl border border-emerald-200">
                                    <div class="w-10 h-10 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-lg flex items-center justify-center mr-3">
                                        <i data-lucide="check-circle" class="w-5 h-5 text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-emerald-800">En stock</p>
                                        <p class="text-sm text-emerald-600">{{ $product->stock }} unités disponibles</p>
                                    </div>
                                </div>
                            @elseif($product->stock > 0)
                                <div class="flex items-center bg-gradient-to-r from-orange-50 to-amber-50 p-4 rounded-xl border border-orange-200">
                                    <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-amber-500 rounded-lg flex items-center justify-center mr-3">
                                        <i data-lucide="alert-triangle" class="w-5 h-5 text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-orange-800">Stock limité</p>
                                        <p class="text-sm text-orange-600">Plus que {{ $product->stock }} unités</p>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center bg-gradient-to-r from-red-50 to-pink-50 p-4 rounded-xl border border-red-200">
                                    <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                                        <i data-lucide="x-circle" class="w-5 h-5 text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-red-800">Rupture de stock</p>
                                        <p class="text-sm text-red-600">Produit temporairement indisponible</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Formulaire d'ajout au panier -->
                        @if($product->stock > 0)
                            <form action="{{ route('shop.cart.add', $product) }}" method="POST" class="space-y-6">
                                @csrf
                                <div class="space-y-4">
                                    <label class="block text-lg font-semibold text-slate-700">Quantité</label>
                                    <div class="flex items-center space-x-4">
                                        <div class="flex items-center bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
                                            <button type="button" class="p-4 hover:bg-slate-50 text-slate-600 transition-colors" onclick="decrementQuantity()">
                                                <i data-lucide="minus" class="w-5 h-5"></i>
                                            </button>
                                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 text-center border-0 focus:ring-0 text-lg font-semibold bg-transparent">
                                            <button type="button" class="p-4 hover:bg-slate-50 text-slate-600 transition-colors" onclick="incrementQuantity()">
                                                <i data-lucide="plus" class="w-5 h-5"></i>
                                            </button>
                                        </div>
                                        <span class="text-slate-600">sur {{ $product->stock }} disponibles</span>
                                    </div>
                                </div>
                                
                                <button type="submit" class="group w-full bg-gradient-to-r from-emerald-600 via-emerald-700 to-teal-600 hover:from-emerald-700 hover:via-emerald-800 hover:to-teal-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 relative overflow-hidden">
                                    <span class="relative z-10 flex items-center justify-center text-lg">
                                        <i data-lucide="shopping-cart" class="w-6 h-6 mr-3"></i>
                                        Ajouter au panier
                                    </span>
                                    <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </button>
                            </form>
                        @else
                            <button disabled class="w-full bg-gradient-to-r from-slate-300 to-slate-400 text-slate-600 font-bold py-4 px-8 rounded-2xl cursor-not-allowed shadow-lg">
                                <span class="flex items-center justify-center text-lg">
                                    <i data-lucide="x-circle" class="w-6 h-6 mr-3"></i>
                                    Produit indisponible
                                </span>
                            </button>
                        @endif
                        
                        <!-- Description -->
                        <div class="border-t border-slate-200 pt-8 space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                                    <i data-lucide="file-text" class="w-4 h-4 text-white"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-slate-900">Description</h2>
                            </div>
                            <div class="prose text-slate-700 leading-relaxed text-lg">
                                {!! nl2br(e($product->description)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Produits similaires avec design ultra-moderne -->
            @if($similarProducts->count() > 0)
                <div class="mt-16">
                    <div class="text-center mb-12">
                        <div class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full mb-4">
                            <i data-lucide="heart" class="w-5 h-5 text-purple-600 mr-2"></i>
                            <span class="text-purple-800 font-medium">Découvrez aussi</span>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                            Produits similaires
                        </h2>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                        @foreach($similarProducts as $similar)
                            <div class="group bg-white/80 backdrop-blur-sm rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-white/20 transform hover:scale-105">
                                <div class="relative aspect-square overflow-hidden">
                                    <a href="{{ route('shop.products.show', $similar->slug) }}">
                                        <img src="{{ Storage::url($similar->image) }}" alt="{{ $similar->name }}" class="w-full h-full object-contain bg-gradient-to-br from-slate-50 to-white p-6 group-hover:scale-110 transition-transform duration-500">
                                    </a>
                                    
                                    <!-- Badge de statut -->
                                    @if($similar->stock <= 0)
                                        <div class="absolute top-4 right-4 bg-gradient-to-r from-red-500 to-pink-500 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                            <i data-lucide="x" class="w-3 h-3 mr-1 inline"></i>
                                            Rupture
                                        </div>
                                    @elseif($similar->stock <= 5)
                                        <div class="absolute top-4 right-4 bg-gradient-to-r from-orange-500 to-amber-500 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                            <i data-lucide="alert-triangle" class="w-3 h-3 mr-1 inline"></i>
                                            Limité
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="p-6 space-y-4">
                                    <a href="{{ route('shop.products.show', $similar->slug) }}">
                                        <h3 class="text-lg font-bold text-slate-900 hover:text-purple-600 transition-colors duration-300 line-clamp-2">
                                            {{ $similar->name }}
                                        </h3>
                                    </a>
                                    
                                    <div class="flex justify-between items-center">
                                        <span class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                                            {{ number_format($similar->price, 2, ',', ' ') }} €
                                        </span>
                                        
                                        @if($similar->stock > 0)
                                            <form action="{{ route('shop.cart.add', $similar) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="group bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white rounded-xl p-3 transition-all duration-300 transform hover:scale-110 shadow-lg hover:shadow-xl">
                                                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button disabled class="bg-gradient-to-r from-slate-300 to-slate-400 text-slate-600 rounded-xl p-3 cursor-not-allowed shadow-lg">
                                                <i data-lucide="x" class="w-5 h-5"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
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

    <script>
        // Initialiser les icônes Lucide
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });

        function incrementQuantity() {
            const input = document.getElementById('quantity');
            const max = parseInt(input.getAttribute('max'));
            const value = parseInt(input.value);
            
            if (value < max) {
                input.value = value + 1;
            }
        }
        
        function decrementQuantity() {
            const input = document.getElementById('quantity');
            const value = parseInt(input.value);
            
            if (value > 1) {
                input.value = value - 1;
            }
        }
    </script>
</x-app-layout>