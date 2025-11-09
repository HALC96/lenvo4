<!-- Section Produits avec design avant-gardiste -->
<section class="py-32 bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 relative overflow-hidden">
    <div class="container mx-auto px-6 md:px-12 relative z-10">
        <div class="text-center mb-20">
            <div class="inline-block bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-6">
                COLLECTION PREMIUM
            </div>
            <h2 class="text-5xl md:text-6xl font-black text-white mb-6">
                Produits 
                <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">Révolutionnaires</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
            <div class="group relative overflow-hidden rounded-3xl glass-dark hover:bg-white/10 transition-all duration-700 transform hover:scale-105 hover:rotate-1">
                <!-- Image avec overlay -->
                <div class="relative h-64 overflow-hidden">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-purple-600 to-pink-600 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    @endif
                    
                    <!-- Overlay avec effets -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <!-- Badge de statut -->
                    @if($product->stock <= 0)
                        <div class="absolute top-4 right-4 bg-red-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">
                            Épuisé
                        </div>
                    @elseif($product->stock <= 5)
                        <div class="absolute top-4 right-4 bg-orange-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full animate-pulse">
                            Dernières pièces
                        </div>
                    @endif
                </div>
                
                <!-- Contenu -->
                <div class="p-6">
                    <div class="text-sm text-purple-400 mb-2 font-medium">{{ $product->category->name }}</div>
                    <h3 class="text-lg font-bold text-white mb-3 line-clamp-2">{{ $product->name }}</h3>
                    
                    <!-- Prix avec effet -->
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-black text-transparent bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text">
                            {{ number_format($product->price, 2, ',', ' ') }}€
                        </span>
                        
                        @if($product->stock > 0)
                            <form action="{{ route('shop.cart.add', $product) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" 
                                        class="bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-2xl p-3 transition-all duration-300 transform hover:scale-110 hover:rotate-3 group-hover:shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </button>
                            </form>
                        @else
                            <div class="bg-gray-600 text-gray-400 rounded-2xl p-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Call to action -->
        <div class="text-center mt-16">
            <a href="{{ route('shop.index') }}" 
               class="group inline-flex items-center bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-4 px-10 rounded-2xl transition-all duration-500 transform hover:scale-105 hover:shadow-2xl">
                <span class="mr-2">Découvrir toute la collection</span>
                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>