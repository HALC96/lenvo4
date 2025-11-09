<!-- Footer ultramoderne -->
<footer class="bg-gradient-to-br from-gray-900 via-slate-900 to-gray-900 text-white relative overflow-hidden">
    <!-- Particules de fond -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-emerald-400 rounded-full animate-float"></div>
        <div class="absolute top-1/2 right-1/3 w-1 h-1 bg-cyan-400 rounded-full animate-float" style="animation-delay: -2s"></div>
        <div class="absolute bottom-1/3 left-1/2 w-3 h-3 bg-blue-400 rounded-full animate-float" style="animation-delay: -4s"></div>
    </div>

    <div class="container mx-auto px-6 py-16 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            <!-- Logo et About -->
            <div class="md:col-span-1">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="glass p-3 rounded-2xl">
                        <svg width="40" height="40" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="footerLogoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#10B981;stop-opacity:1" />
                                    <stop offset="50%" style="stop-color:#06D6A0;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#0891B2;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path d="M60 10 L110 35 L110 85 L60 110 L10 85 L10 35 Z" fill="url(#footerLogoGradient)" />
                            <text x="30" y="75" font-family="Inter" font-weight="900" font-size="40" fill="white">PL</text>
                        </svg>
                    </div>
                    <div class="font-bold">
                        <span class="block text-xl">PRISCA</span>
                        <span class="block text-sm text-emerald-400">LENVO</span>
                    </div>
                </div>
                <p class="text-gray-400 mb-6 leading-relaxed">
                    Révolutionnons ensemble l'avenir de la santé naturelle avec des solutions innovantes et personnalisées.
                </p>
                
                <!-- Réseaux sociaux -->
                <div class="flex space-x-4">
                    @foreach([
                        ['icon' => 'facebook', 'url' => '#'],
                        ['icon' => 'instagram', 'url' => '#'],
                        ['icon' => 'twitter', 'url' => '#'],
                        ['icon' => 'linkedin', 'url' => '#']
                    ] as $social)
                    <a href="{{ $social['url'] }}" 
                       class="w-10 h-10 bg-gradient-to-br from-gray-800 to-gray-700 hover:from-emerald-600 hover:to-cyan-600 rounded-xl flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
                        <i class="fab fa-{{ $social['icon'] }} text-gray-300 hover:text-white transition-colors"></i>
                    </a>
                    @endforeach
                </div>
            </div>
            
            <!-- Navigation rapide -->
            <div>
                <h3 class="text-lg font-bold mb-6 bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">
                    Navigation
                </h3>
                <ul class="space-y-3">
                    @foreach([
                        ['label' => 'Accueil', 'route' => 'home'],
                        ['label' => 'Boutique', 'route' => 'shop.index'],
                        ['label' => 'Consultations', 'route' => 'consultations'],
                        ['label' => 'Blog', 'route' => 'blog.index'],
                        ['label' => 'À propos', 'route' => '#about']
                    ] as $link)
                    <li>
                        <a href="{{ $link['route'] === '#about' ? $link['route'] : route($link['route']) }}" 
                           class="text-gray-400 hover:text-emerald-400 transition-colors duration-300 flex items-center group">
                            <span class="w-2 h-2 bg-gray-600 group-hover:bg-emerald-400 rounded-full mr-3 transition-colors duration-300"></span>
                            {{ $link['label'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            
            <!-- Services -->
            <div>
                <h3 class="text-lg font-bold mb-6 bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                    Services
                </h3>
                <ul class="space-y-3">
                    @foreach([
                        'Consultations IA+',
                        'Produits Quantiques',
                        'Knowledge Hub',
                        'Suivi Personnalisé',
                        'Support Premium'
                    ] as $service)
                    <li class="text-gray-400 hover:text-purple-400 transition-colors duration-300 flex items-center group cursor-pointer">
                        <span class="w-2 h-2 bg-gray-600 group-hover:bg-purple-400 rounded-full mr-3 transition-colors duration-300"></span>
                        {{ $service }}
                    </li>
                    @endforeach
                </ul>
            </div>
            
            <!-- Contact et Newsletter -->
            <div>
                <h3 class="text-lg font-bold mb-6 bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">
                    Restons connectés
                </h3>
                
                <!-- Informations de contact -->
                <div class="space-y-4 mb-6">
                    @foreach([
                        ['icon' => 'map-marker-alt', 'text' => 'Pointe-Noire, République du Congo'],
                        ['icon' => 'envelope', 'text' => 'contact@priscalenvo.com'],
                        ['icon' => 'phone', 'text' => '+242 06 123 45 67']
                    ] as $contact)
                    <div class="flex items-start space-x-3">
                        <div class="w-5 h-5 mt-0.5 text-blue-400">
                            <i class="fas fa-{{ $contact['icon'] }}"></i>
                        </div>
                        <span class="text-gray-400 text-sm">{{ $contact['text'] }}</span>
                    </div>
                    @endforeach
                </div>
                
                <!-- Newsletter -->
                <div class="glass p-4 rounded-2xl">
                    <h4 class="font-semibold mb-3 text-white">Newsletter IA</h4>
                    <p class="text-gray-400 text-sm mb-4">Conseils personnalisés par IA chaque semaine</p>
                    <form class="space-y-3">
                        <input type="email" 
                               placeholder="votre@email.com" 
                               class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white font-semibold py-2 px-4 rounded-xl transition-all duration-300 transform hover:scale-105">
                            S'abonner
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Séparateur avec effet -->
        <div class="relative my-12">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gradient-to-r from-transparent via-gray-700 to-transparent"></div>
            </div>
            <div class="relative flex justify-center">
                <div class="px-6 bg-gradient-to-br from-gray-900 via-slate-900 to-gray-900">
                    <div class="w-3 h-3 bg-gradient-to-r from-emerald-400 to-cyan-400 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>
        
        <!-- Copyright et liens légaux -->
        <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
            <div class="text-gray-400 text-sm">
                © {{ date('Y') }} Prisca Lenvo. 
                <span class="bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent font-medium">
                    Révolutionnons la santé naturelle.
                </span>
            </div>
            
            <div class="flex space-x-6 text-sm">
                @foreach([
                    'Politique de confidentialité',
                    'Conditions d\'utilisation',
                    'Mentions légales',
                    'Cookies'
                ] as $legal)
                <a href="#" class="text-gray-400 hover:text-emerald-400 transition-colors duration-300">
                    {{ $legal }}
                </a>
                @endforeach
            </div>
        </div>
        
        <!-- Badge technologique -->
        <div class="text-center mt-8">
            <div class="inline-flex items-center space-x-2 glass px-4 py-2 rounded-full text-xs text-gray-400">
                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                <span>Propulsé par l'Intelligence Artificielle</span>
                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
            </div>
        </div>
    </div>
</footer>