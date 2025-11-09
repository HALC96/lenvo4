<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Boutique Quantique - {{ config('app.name', 'PRISCA LENVO') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Animations ultramodernes */
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }
        @keyframes pulse-glow { 0%, 100% { box-shadow: 0 0 20px rgba(16, 185, 129, 0.4); } 50% { box-shadow: 0 0 40px rgba(16, 185, 129, 0.8); } }
        @keyframes slide-up { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes gradient-shift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        @keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
        
        .animate-float { animation: float 4s ease-in-out infinite; }
        .animate-pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }
        .animate-slide-up { animation: slide-up 0.6s ease-out forwards; }
        .animate-gradient { animation: gradient-shift 6s ease infinite; background-size: 200% 200%; }
        
        /* Glassmorphism avancé */
        .glass { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .glass-dark { background: rgba(0, 0, 0, 0.3); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); }
        
        /* Néomorphisme */
        .neomorph { background: linear-gradient(145deg, #f0f0f0, #cacaca); box-shadow: 20px 20px 60px #bebebe, -20px -20px 60px #ffffff; }
        .neomorph-inset { background: linear-gradient(145deg, #cacaca, #f0f0f0); box-shadow: inset 20px 20px 60px #bebebe, inset -20px -20px 60px #ffffff; }
        
        /* Hover effects 3D */
        .hover-3d { transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .hover-3d:hover { transform: perspective(1000px) rotateX(5deg) rotateY(5deg) translateZ(10px) scale(1.02); }
        
        /* Effets de shimmer */
        .shimmer { position: relative; overflow: hidden; }
        .shimmer::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent); animation: shimmer 2s infinite; }
        
        /* Grid patterns */
        .grid-pattern { background-image: linear-gradient(rgba(16, 185, 129, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(16, 185, 129, 0.1) 1px, transparent 1px); background-size: 30px 30px; }
        
        /* Product card effects */
        .product-card { transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
        .product-card:hover { transform: translateY(-10px) scale(1.03); box-shadow: 0 25px 50px rgba(0,0,0,0.15); }
        
        /* Filter animations */
        .filter-slide { transition: all 0.3s ease-in-out; }
        .filter-slide.active { transform: translateX(0); }
    </style>
</head>

<body class="font-sans antialiased overflow-x-hidden bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Navigation -->
    @include('layouts.navigation')

    <!-- Hero Section Boutique -->
    <section class="relative pt-24 pb-16 bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 overflow-hidden">
        <!-- Particules animées -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-3 h-3 bg-purple-400 rounded-full animate-float opacity-60"></div>
            <div class="absolute top-32 right-20 w-2 h-2 bg-pink-400 rounded-full animate-float opacity-40" style="animation-delay: -2s"></div>
            <div class="absolute bottom-20 left-1/4 w-4 h-4 bg-cyan-400 rounded-full animate-float opacity-80" style="animation-delay: -4s"></div>
        </div>
        
        <!-- Grid pattern -->
        <div class="absolute inset-0 grid-pattern opacity-10"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-12">
                <div class="inline-block bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-6 animate-slide-up">
                    BOUTIQUE QUANTIQUE
                </div>
                <h1 class="text-5xl md:text-6xl font-black text-white mb-6">
                    Formules 
                    <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">Révolutionnaires</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto font-light">
                    Découvrez notre collection exclusive de produits quantiques pour votre bien-être optimal
                </p>
            </div>
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                @foreach([
                    ['number' => $products->total(), 'label' => 'Produits Premium', 'icon' => 'fas fa-cube'],
                    ['number' => $categories->count(), 'label' => 'Catégories', 'icon' => 'fas fa-layer-group'],
                    ['number' => '98%', 'label' => 'Satisfaction', 'icon' => 'fas fa-star'],
                    ['number' => '24h', 'label' => 'Livraison', 'icon' => 'fas fa-shipping-fast']
                ] as $stat)
                <div class="glass-dark p-6 rounded-2xl text-center hover:scale-105 transition-all duration-300">
                    <i class="{{ $stat['icon'] }} text-2xl text-purple-400 mb-3"></i>
                    <div class="text-2xl font-black text-white mb-1">{{ $stat['number'] }}</div>
                    <div class="text-gray-400 text-sm">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Messages -->
    @if (session('success'))
        <div class="fixed top-24 right-6 z-50 bg-gradient-to-r from-green-500 to-emerald-500 text-white px-6 py-4 rounded-2xl shadow-2xl animate-slide-up">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-3"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="fixed top-24 right-6 z-50 bg-gradient-to-r from-red-500 to-pink-500 text-white px-6 py-4 rounded-2xl shadow-2xl animate-slide-up">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Contenu principal -->
    <main class="relative -mt-8">
        <div class="container mx-auto px-6 pb-20">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar Filtres -->
                <aside class="lg:w-1/4">
                    <!-- Panier flottant -->
                    <div class="glass-card p-6 rounded-3xl mb-8 sticky top-24">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Panier Quantique</h3>
                            <div class="relative">
                                <i class="fas fa-shopping-cart text-2xl text-purple-600"></i>
                                @if(session()->has('cart') && count(session()->get('cart')) > 0)
                                    <span class="absolute -top-2 -right-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-bold animate-pulse-glow">
                                        {{ count(session()->get('cart')) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('shop.cart.index') }}" 
                           class="w-full bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
                            <i class="fas fa-eye mr-2"></i>
                            Voir le panier
                        </a>
                    </div>

                    <!-- Filtres avancés -->
                    <div class="glass-card p-6 rounded-3xl">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-filter mr-3 text-purple-600"></i>
                            Filtres Intelligents
                        </h3>
                        
                        <form action="{{ route('shop.products.index') }}" method="GET" class="space-y-6">
                            <!-- Recherche -->
                            <div class="relative">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Recherche quantique</label>
                                <div class="relative">
                                    <input type="text" 
                                           name="search" 
                                           value="{{ request('search') }}" 
                                           placeholder="Rechercher des formules..." 
                                           class="w-full pl-12 pr-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all duration-300">
                                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                            </div>

                            <!-- Catégorie -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                                <div class="relative">
                                    <select name="category" class="w-full pl-4 pr-12 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all duration-300 appearance-none">
                                        <option value="">Toutes les formules</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                                {{ $category->name }} ({{ $category->products_count }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                            </div>

                            <!-- Prix avec sliders -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gamme de prix</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="relative">
                                        <input type="number" 
                                               name="min_price" 
                                               value="{{ request('min_price') }}" 
                                               placeholder="Min €" 
                                               class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all duration-300">
                                    </div>
                                    <div class="relative">
                                        <input type="number" 
                                               name="max_price" 
                                               value="{{ request('max_price') }}" 
                                               placeholder="Max €" 
                                               class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all duration-300">
                                    </div>
                                </div>
                            </div>

                            <!-- Tri -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tri intelligent</label>
                                <select name="sort_price" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all duration-300">
                                    <option value="">Pertinence</option>
                                    <option value="asc" {{ request('sort_price') == 'asc' ? 'selected' : '' }}>Prix croissant</option>
                                    <option value="desc" {{ request('sort_price') == 'desc' ? 'selected' : '' }}>Prix décroissant</option>
                                </select>
                            </div>

                            <!-- Options avancées -->
                            <div class="space-y-3">
                                <label class="flex items-center p-3 bg-gray-50 rounded-xl cursor-pointer hover:bg-gray-100 transition-colors">
                                    <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') == '1' ? 'checked' : '' }} class="w-5 h-5 text-purple-600 rounded focus:ring-purple-500">
                                    <span class="ml-3 text-sm font-medium text-gray-700">En stock uniquement</span>
                                    <i class="fas fa-check-circle ml-auto text-green-500"></i>
                                </label>
                            </div>

                            <!-- Boutons d'action -->
                            <div class="flex space-x-3">
                                <button type="submit" 
                                        class="flex-1 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105">
                                    <i class="fas fa-search mr-2"></i>Filtrer
                                </button>
                                <a href="{{ route('shop.products.index') }}" 
                                   class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 text-center">
                                    <i class="fas fa-redo mr-2"></i>Reset
                                </a>
                            </div>
                        </form>

                        <!-- Catégories rapides -->
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h4 class="font-semibold text-gray-800 mb-4">Accès rapide</h4>
                            <div class="space-y-2">
                                <a href="{{ route('shop.products.index') }}" 
                                   class="block px-4 py-2 rounded-lg hover:bg-purple-50 transition-colors {{ !request('category') ? 'bg-purple-100 text-purple-700' : 'text-gray-700' }}">
                                    <i class="fas fa-layer-group mr-2"></i>Toutes les formules
                                </a>
                                @foreach($categories as $category)
                                <a href="{{ route('shop.products.index', ['category' => $category->slug]) }}" 
                                   class="block px-4 py-2 rounded-lg hover:bg-purple-50 transition-colors {{ request('category') == $category->slug ? 'bg-purple-100 text-purple-700' : 'text-gray-700' }}">
                                    <i class="fas fa-cube mr-2"></i>{{ $category->name }}
                                    <span class="float-right text-xs bg-gray-200 px-2 py-1 rounded-full">{{ $category->products_count }}</span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Grille de produits -->
                <main class="lg:w-3/4">
                    @if ($products->count() > 0)
                        <!-- En-tête résultats -->
                        <div class="glass-card p-6 rounded-3xl mb-8">
                            <div class="flex flex-col md:flex-row justify-between items-center">
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-800">
                                        {{ $products->total() }} Formules Découvertes
                                    </h2>
                                    <p class="text-gray-600">Solutions quantiques pour votre bien-être</p>
                                </div>
                                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-600">Affichage :</span>
                                        <button class="p-2 bg-purple-100 text-purple-600 rounded-lg">
                                            <i class="fas fa-th-large"></i>
                                        </button>
                                        <button class="p-2 hover:bg-gray-100 rounded-lg">
                                            <i class="fas fa-list"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grille de produits -->
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                            @foreach($products as $product)
                            <div class="product-card glass-card rounded-3xl overflow-hidden hover-3d">
                                <div class="relative">
                                    <!-- Image produit -->
                                    <div class="relative h-64 overflow-hidden">
                                        @if($product->image)
                                            <img src="{{ Storage::url($product->image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center">
                                                <i class="fas fa-cube text-white text-4xl opacity-60"></i>
                                            </div>
                                        @endif
                                        
                                        <!-- Overlay avec gradient -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
                                    </div>
                                    
                                    <!-- Badge de statut -->
                                    @if($product->stock <= 0)
                                        <div class="absolute top-4 right-4 bg-red-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-2 rounded-full">
                                            <i class="fas fa-times mr-1"></i>Épuisé
                                        </div>
                                    @elseif($product->stock <= 5)
                                        <div class="absolute top-4 right-4 bg-orange-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-2 rounded-full animate-pulse">
                                            <i class="fas fa-exclamation mr-1"></i>Stock limité
                                        </div>
                                    @else
                                        <div class="absolute top-4 right-4 bg-green-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-2 rounded-full">
                                            <i class="fas fa-check mr-1"></i>Disponible
                                        </div>
                                    @endif
                                    
                                    <!-- Badge catégorie -->
                                    <div class="absolute top-4 left-4 bg-purple-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-2 rounded-full">
                                        {{ $product->category->name }}
                                    </div>
                                </div>
                                
                                <!-- Contenu -->
                                <div class="p-6">
                                    <a href="{{ route('shop.products.show', $product->slug) }}" class="block mb-3">
                                        <h3 class="text-xl font-bold text-gray-800 hover:text-purple-600 transition-colors duration-300 line-clamp-2">
                                            {{ $product->name }}
                                        </h3>
                                    </a>
                                    
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                        {{ Str::limit($product->description, 100) }}
                                    </p>
                                    
                                    <!-- Prix et actions -->
                                    <div class="flex items-center justify-between">
                                        <div class="text-3xl font-black text-transparent bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text">
                                            {{ number_format($product->price, 2, ',', ' ') }}€
                                        </div>
                                        
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('shop.products.show', $product->slug) }}" 
                                               class="bg-gray-100 hover:bg-gray-200 text-gray-700 p-3 rounded-2xl transition-all duration-300 transform hover:scale-110">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            @if($product->stock > 0)
                                                <form action="{{ route('shop.cart.add', $product) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" 
                                                            class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white p-3 rounded-2xl transition-all duration-300 transform hover:scale-110 hover:rotate-3 shimmer">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <button disabled class="bg-gray-300 text-gray-500 p-3 rounded-2xl cursor-not-allowed">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination futuriste -->
                        @if($products->hasPages())
                        <div class="mt-12 flex justify-center">
                            <div class="glass-card p-6 rounded-2xl">
                                <div class="flex items-center justify-center space-x-4">
                                    {{-- Pagination précédente --}}
                                    @if ($products->onFirstPage())
                                        <span class="px-4 py-2 text-gray-400 cursor-not-allowed">
                                            <i class="fas fa-chevron-left mr-2"></i>Précédent
                                        </span>
                                    @else
                                        <a href="{{ $products->previousPageUrl() }}" 
                                           class="px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-xl transition-all duration-300 transform hover:scale-105">
                                            <i class="fas fa-chevron-left mr-2"></i>Précédent
                                        </a>
                                    @endif

                                    {{-- Numéros de pages --}}
                                    <div class="flex items-center space-x-2">
                                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                            @if ($page == $products->currentPage())
                                                <span class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold">
                                                    {{ $page }}
                                                </span>
                                            @else
                                                <a href="{{ $url }}" 
                                                   class="px-4 py-2 text-gray-600 hover:bg-purple-100 rounded-xl transition-all duration-300">
                                                    {{ $page }}
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>

                                    {{-- Pagination suivante --}}
                                    @if ($products->hasMorePages())
                                        <a href="{{ $products->nextPageUrl() }}" 
                                           class="px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-xl transition-all duration-300 transform hover:scale-105">
                                            Suivant<i class="fas fa-chevron-right ml-2"></i>
                                        </a>
                                    @else
                                        <span class="px-4 py-2 text-gray-400 cursor-not-allowed">
                                            Suivant<i class="fas fa-chevron-right ml-2"></i>
                                        </span>
                                    @endif
                                </div>
                                
                                {{-- Informations de pagination --}}
                                <div class="text-center mt-4 text-sm text-gray-600">
                                    Affichage de {{ $products->firstItem() }} à {{ $products->lastItem() }} 
                                    sur {{ $products->total() }} produits
                                </div>
                            </div>
                        </div>
                        @endif

                    @else
                        <!-- État vide avec design futuriste -->
                        <div class="glass-card rounded-3xl p-12 text-center">
                            <div class="mb-8">
                                <div class="w-24 h-24 mx-auto bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center mb-6">
                                    <i class="fas fa-search text-white text-3xl"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-4">Aucune formule trouvée</h3>
                                <p class="text-gray-600 mb-8 max-w-md mx-auto">
                                    Nos algorithmes quantiques n'ont trouvé aucun produit correspondant à vos critères. 
                                    Essayez d'ajuster vos filtres ou explorez nos catégories.
                                </p>
                            </div>
                            
                            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                <a href="{{ route('shop.products.index') }}" 
                                   class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-3 px-8 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                    <i class="fas fa-redo mr-2"></i>Réinitialiser les filtres
                                </a>
                                <a href="{{ route('home') }}" 
                                   class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-2xl transition-all duration-300">
                                    <i class="fas fa-home mr-2"></i>Retour à l'accueil
                                </a>
                            </div>
                        </div>
                    @endif
                </main>
            </div>
        </div>
    </main>

    @include('partials.home.footer')

    <!-- Scripts -->
    <script>
        // Animation d'entrée des cartes
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.product-card');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                    }
                });
            });

            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });

            // Fermeture automatique des messages
            setTimeout(() => {
                const messages = document.querySelectorAll('[class*="fixed top-24"]');
                messages.forEach(msg => {
                    if (msg) {
                        msg.style.transform = 'translateX(100%)';
                        setTimeout(() => {
                            if (msg && msg.parentNode) {
                                msg.remove();
                            }
                        }, 300);
                    }
                });
            }, 5000);

            // Effet de hover sur les cartes
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) scale(1.03)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Animation des filtres
            const filterInputs = document.querySelectorAll('input, select');
            filterInputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('scale-105');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('scale-105');
                });
            });
        });

        // Fonction pour ajouter au panier avec animation
        function addToCartWithAnimation(button) {
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;
            
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-plus"></i>';
                    button.disabled = false;
                }, 1000);
            }, 500);
        }

        // Ajout d'événements aux boutons d'ajout au panier
        document.addEventListener('DOMContentLoaded', function() {
            const addToCartButtons = document.querySelectorAll('button[type="submit"]');
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!this.disabled) {
                        addToCartWithAnimation(this);
                    }
                });
            });
        });
    </script>
</body>
</html>