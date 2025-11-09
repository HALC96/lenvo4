<!-- Section Blog -->
<section class="py-32 bg-gradient-to-br from-slate-900 via-gray-900 to-slate-900 relative overflow-hidden">
    <!-- Particules de fond -->
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-cyan-400 rounded-full animate-float opacity-40"></div>
        <div class="absolute top-3/4 right-1/4 w-3 h-3 bg-emerald-400 rounded-full animate-float opacity-60" style="animation-delay: -3s"></div>
        <div class="absolute bottom-1/4 left-1/3 w-1 h-1 bg-blue-400 rounded-full animate-float opacity-80" style="animation-delay: -1s"></div>
    </div>

    <div class="container mx-auto px-6 md:px-12 relative z-10">
        <div class="text-center mb-20">
            <div class="inline-block bg-gradient-to-r from-cyan-500 to-blue-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-6">
                KNOWLEDGE HUB
            </div>
            <h2 class="text-5xl md:text-6xl font-black text-white mb-6">
                Notre Blog 
                <span class="bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">Santé</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto font-light">
                Conseils, astuces et actualités pour prendre soin de vous au quotidien
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($recentPosts as $post)
            <article class="group relative overflow-hidden rounded-3xl glass-dark hover:bg-white/5 transition-all duration-700 transform hover:scale-105">
                <!-- Image avec overlay -->
                <div class="relative h-48 overflow-hidden">
                    @if($post->image)
                        <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-cyan-600 to-blue-600 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                            </svg>
                        </div>
                    @endif
                    
                    <!-- Overlay gradient -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <!-- Badge catégorie -->
                    <div class="absolute top-4 left-4 bg-cyan-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">
                        {{ $post->category->name }}
                    </div>
                </div>
                
                <!-- Contenu -->
                <div class="p-6">
                    <!-- Meta informations -->
                    <div class="flex items-center justify-between mb-3 text-sm text-gray-400">
                        <time datetime="{{ $post->published_at->format('Y-m-d') }}">
                            {{ $post->published_at->format('d M Y') }}
                        </time>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>5 min</span>
                        </div>
                    </div>
                    
                    <!-- Titre -->
                    <h3 class="text-xl font-bold text-white mb-3 line-clamp-2 group-hover:text-cyan-400 transition-colors duration-300">
                        {{ $post->title }}
                    </h3>
                    
                    <!-- Extrait -->
                    <p class="text-gray-300 mb-6 line-clamp-3 text-sm leading-relaxed">
                        {{ Str::limit(strip_tags($post->content), 120) }}
                    </p>
                    
                    <!-- Lien de lecture -->
                    <div class="flex items-center justify-between">
                        <a href="{{ route('blog.show', $post->slug) }}" 
                           class="group/link inline-flex items-center text-cyan-400 hover:text-cyan-300 font-medium text-sm transition-colors duration-300">
                            Lire l'article
                            <svg class="w-4 h-4 ml-2 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                        
                        <!-- Indicateur de lecture -->
                        <div class="flex items-center space-x-1 text-gray-400 text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>{{ rand(100, 500) }}</span>
                        </div>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Call to action -->
        <div class="text-center mt-16">
            <a href="{{ route('blog.index') }}" 
               class="group inline-flex items-center bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600 text-white font-bold py-4 px-10 rounded-2xl transition-all duration-500 transform hover:scale-105 hover:shadow-2xl">
                <span class="mr-2">Explorer tous les articles</span>
                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>