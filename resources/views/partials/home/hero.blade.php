<!-- Hero Section Ultra-moderne -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background animé -->
    <div class="absolute inset-0 bg-gradient-to-br from-emerald-900 via-teal-800 to-cyan-900 animate-gradient"></div>
    
    <!-- Particules flottantes -->
    <div class="absolute inset-0">
        <div class="absolute top-20 left-10 w-4 h-4 bg-emerald-400 rounded-full animate-float opacity-60"></div>
        <div class="absolute top-40 right-20 w-6 h-6 bg-cyan-400 rounded-full animate-float opacity-40" style="animation-delay: -2s"></div>
        <div class="absolute bottom-32 left-1/4 w-3 h-3 bg-teal-300 rounded-full animate-float opacity-80" style="animation-delay: -4s"></div>
        <div class="absolute bottom-20 right-1/3 w-5 h-5 bg-emerald-300 rounded-full animate-float opacity-50" style="animation-delay: -1s"></div>
    </div>
    
    <!-- Grid pattern subtil -->
    <div class="absolute inset-0 grid-pattern opacity-20"></div>
    
    <!-- Contenu Hero -->
    <div class="container mx-auto px-6 md:px-12 relative z-10 text-center text-white">
        <!-- Logo flottant -->
        <div class="mb-8 flex justify-center">
            <div class="glass p-6 rounded-3xl animate-pulse-glow">
                <svg width="80" height="80" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" class="animate-float">
                    <defs>
                        <linearGradient id="heroLogoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#10B981;stop-opacity:1" />
                            <stop offset="50%" style="stop-color:#06D6A0;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#0891B2;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <path d="M60 10 L110 35 L110 85 L60 110 L10 85 L10 35 Z" fill="url(#heroLogoGradient)" />
                    <text x="30" y="75" font-family="Inter" font-weight="900" font-size="40" fill="white">PL</text>
                </svg>
            </div>
        </div>
        
        <!-- Titre principal avec effet typewriter -->
        <h1 class="text-6xl md:text-7xl lg:text-8xl font-black mb-8 leading-tight animate-slide-up">
            <span class="bg-gradient-to-r from-emerald-400 via-cyan-400 to-teal-300 bg-clip-text text-transparent">
                Bien-être
            </span>
            <br>
            <span class="text-white">Redéfini</span>
        </h1>
        
        <p class="text-xl md:text-2xl max-w-4xl mx-auto mb-12 text-gray-200 font-light leading-relaxed animate-slide-up" style="animation-delay: 0.2s">
            L'avenir de la santé naturelle commence ici. Découvrez une approche révolutionnaire du bien-être avec nos produits ultra-premium et nos consultations personnalisées par IA.
        </p>
        
        <!-- Boutons d'action modernes -->
        <div class="flex flex-col sm:flex-row gap-6 justify-center animate-slide-up" style="animation-delay: 0.4s">
            <a href="{{ route('shop.index') }}" 
               class="group relative overflow-hidden bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-white font-bold py-4 px-10 rounded-2xl transition-all duration-500 transform hover:scale-105 hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                <span class="relative flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Explorer la boutique
                </span>
            </a>
            
            <a href="{{ route('consultations') }}" 
               class="group glass hover:bg-white/20 text-white font-bold py-4 px-10 rounded-2xl transition-all duration-500 transform hover:scale-105 hover:shadow-2xl border border-white/30 hover:border-white/50">
                <span class="flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Consultation IA
                </span>
            </a>
        </div>
        
        <!-- Indicateurs de scroll -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white/60 animate-bounce">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </div>
</section>