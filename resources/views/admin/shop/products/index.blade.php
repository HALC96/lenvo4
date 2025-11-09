<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Nos Produits') }}
            </h2>
            <a href="{{ route('shop.cart.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-500 text-white rounded-md hover:bg-emerald-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                </svg>
                Panier 
                @if(session()->has('cart') && count(session()->get('cart')) > 0)
                    <span class="ml-1 bg-white text-emerald-600 rounded-full px-2 py-0.5 text-xs font-bold">
                        {{ count(session()->get('cart')) }}
                    </span>
                @endif
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres et recherche -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('shop.products.index') }}" method="GET" class="space-y-4">
                    <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">
                        <!-- Recherche -->
                        <div class="flex-1">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Rechercher des produits..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                        </div>

                        <!-- Filtre par catégorie -->
                        <div class="w-full md:w-1/4">
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                            <select name="category" id="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ $category->products_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tri par prix -->
                        <div class="w-full md:w-1/4">
                            <label for="sort_price" class="block text-sm font-medium text-gray-700 mb-1">Trier par prix</label>
                            <select name="sort_price" id="sort_price" class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                                <option value="">Par défaut</option>
                                <option value="asc" {{ request('sort_price') == 'asc' ? 'selected' : '' }}>Prix croissant</option>
                                <option value="desc" {{ request('sort_price') == 'desc' ? 'selected' : '' }}>Prix décroissant</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">
                        <!-- Filtre par fourchette de prix -->
                        <div class="flex-1 flex space-x-4">
                            <div class="w-1/2">
                                <label for="min_price" class="block text-sm font-medium text-gray-700 mb-1">Prix min</label>
                                <input type="number" name="min_price" id="min_price" value="{{ request('min_price') }}" min="0" step="0.01" class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                            </div>
                            <div class="w-1/2">
                                <label for="max_price" class="block text-sm font-medium text-gray-700 mb-1">Prix max</label>
                                <input type="number" name="max_price" id="max_price" value="{{ request('max_price') }}" min="0" step="0.01" class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                            </div>
                        </div>

                        <!-- Produits en stock -->
                        <div class="w-full md:w-1/4 flex items-end">
                            <label class="flex items-center">
                                <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Produits en stock</span>
                            </label>
                        </div>

                        <!-- Bouton de filtrage -->
                        <div class="w-full md:w-1/4 flex items-end">
                            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-2 px-4 rounded-md transition duration-150 ease-in-out">
                                Filtrer
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Affichage des filtres actifs -->
            @if(request('search') || request('category') || request('min_price') || request('max_price') || request('in_stock') || request('sort_price'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 mb-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm text-gray-600 mr-2">Filtres actifs:</span>
                        
                        @if(request('search'))
                            <div class="inline-flex items-center bg-emerald-100 text-emerald-800 rounded-full px-3 py-1 text-sm">
                                <span>Recherche: {{ request('search') }}</span>
                                <a href="{{ route('shop.products.index', array_merge(request()->except('search'), ['page' => 1])) }}" class="ml-2 text-emerald-600 hover:text-emerald-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        @endif
                        
                        @if(request('category'))
                            @php
                                $categoryName = $categories->firstWhere('slug', request('category'))->name ?? request('category');
                            @endphp
                            <div class="inline-flex items-center bg-emerald-100 text-emerald-800 rounded-full px-3 py-1 text-sm">
                                <span>Catégorie: {{ $categoryName }}</span>
                                <a href="{{ route('shop.products.index', array_merge(request()->except('category'), ['page' => 1])) }}" class="ml-2 text-emerald-600 hover:text-emerald-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        @endif
                        
                        @if(request('min_price') || request('max_price'))
                            <div class="inline-flex items-center bg-emerald-100 text-emerald-800 rounded-full px-3 py-1 text-sm">
                                <span>
                                    Prix: 
                                    @if(request('min_price') && request('max_price'))
                                        {{ request('min_price') }}€ - {{ request('max_price') }}€
                                    @elseif(request('min_price'))
                                        Min: {{ request('min_price') }}€
                                    @elseif(request('max_price'))
                                        Max: {{ request('max_price') }}€
                                    @endif
                                </span>
                                <a href="{{ route('shop.products.index', array_merge(request()->except(['min_price', 'max_price']), ['page' => 1])) }}" class="ml-2 text-emerald-600 hover:text-emerald-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        @endif
                        
                        @if(request('in_stock'))
                            <div class="inline-flex items-center bg-emerald-100 text-emerald-800 rounded-full px-3 py-1 text-sm">
                                <span>En stock uniquement</span>
                                <a href="{{ route('shop.products.index', array_merge(request()->except('in_stock'), ['page' => 1])) }}" class="ml-2 text-emerald-600 hover:text-emerald-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        @endif
                        
                        @if(request('sort_price'))
                            <div class="inline-flex items-center bg-emerald-100 text-emerald-800 rounded-full px-3 py-1 text-sm">
                                <span>
                                    Tri: Prix {{ request('sort_price') == 'asc' ? 'croissant' : 'décroissant' }}
                                </span>
                                <a href="{{ route('shop.products.index', array_merge(request()->except('sort_price'), ['page' => 1])) }}" class="ml-2 text-emerald-600 hover:text-emerald-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        @endif
                        
                        <a href="{{ route('shop.products.index') }}" class="text-sm text-emerald-600 hover:text-emerald-800 font-medium">
                            Réinitialiser tous les filtres
                        </a>
                    </div>
                </div>
            @endif

            <!-- Liste des produits -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Messages d'alerte -->
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @if($products->isEmpty())
                    <div class="text-center py-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun produit trouvé</h3>
                        <p class="text-gray-500">Essayez de modifier vos critères de recherche ou consultez nos autres catégories.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow duration-300 flex flex-col">
                                <a href="{{ route('shop.products.show', $product->slug) }}" class="block relative">
                                    <div class="relative pt-[100%] overflow-hidden">
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-contain bg-gray-100 p-4">
                                    </div>
                                    @if($product->stock <= 0)
                                        <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                            Rupture de stock
                                        </div>
                                    @elseif($product->stock <= 5)
                                        <div class="absolute top-2 right-2 bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                            Stock limité
                                        </div>
                                    @endif
                                </a>
                                
                                <div class="p-4 flex-grow flex flex-col">
                                    <a href="{{ route('shop.products.show', $product->slug) }}" class="block">
                                        <h3 class="text-lg font-semibold text-gray-800 hover:text-emerald-600 transition-colors duration-300 mb-1 line-clamp-2">{{ $product->name }}</h3>
                                    </a>
                                    <div class="text-sm text-gray-500 mb-2">
                                        <a href="{{ route('shop.categories.show', $product->category->slug) }}" class="hover:text-emerald-600 transition-colors duration-300">
                                            {{ $product->category->name }}
                                        </a>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="flex justify-between items-center">
                                            <span class="text-xl font-bold text-emerald-600">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                                            
                                            @if($product->stock > 0)
                                                <form action="{{ route('shop.cart.add', $product) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white rounded-full p-2 transition duration-150 ease-in-out">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <button disabled class="bg-gray-300 text-gray-500 rounded-full p-2 cursor-not-allowed">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>