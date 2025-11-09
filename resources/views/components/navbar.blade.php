<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="navbar">
    <!-- Navbar avec glassmorphism -->
    <div class="bg-gradient-to-r from-slate-900/95 via-purple-900/95 to-slate-900/95 backdrop-blur-xl border-b border-white/10 shadow-2xl">
        <div class="max-w-7xl mx-auto px-6 md:px-12 xl:px-6">
            <div class="flex flex-wrap items-center justify-between py-3 gap-6 md:py-4 md:gap-0 relative">
                <!-- Mobile toggle input -->
                <input aria-hidden="true" type="checkbox" name="toggle_nav" id="toggle_nav" class="hidden peer">
                
                <!-- Logo Section Ultra-Moderne -->
                <div class="relative z-20 w-full flex justify-between lg:w-max md:px-0">
                    <a href="{{ route('home') }}" aria-label="logo" class="flex items-center space-x-3 group">
                        <!-- Logo SVG avec animation -->
                        <div class="relative">
                            <svg width="48" height="48" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" class="transform group-hover:scale-110 transition-all duration-300 group-hover:rotate-3">
                                <defs>
                                    <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                                        <stop offset="50%" style="stop-color:#059669;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#047857;stop-opacity:1" />
                                    </linearGradient>
                                    <filter id="glow">
                                        <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
                                        <feMerge> 
                                            <feMergeNode in="coloredBlur"/>
                                            <feMergeNode in="SourceGraphic"/>
                                        </feMerge>
                                    </filter>
                                </defs>
                                <!-- Hexagon avec effet de lueur -->
                                <path d="M60 10 L110 35 L110 85 L60 110 L10 85 L10 35 Z" 
                                      fill="url(#logoGradient)" 
                                      filter="url(#glow)"
                                      class="drop-shadow-lg group-hover:drop-shadow-2xl transition-all duration-300" />
                                <!-- Lettres PL -->
                                <text x="30" y="75" 
                                      font-family="Arial" 
                                      font-weight="900" 
                                      font-size="40" 
                                      fill="white"
                                      class="group-hover:scale-110 transition-transform duration-300">PL</text>
                            </svg>
                            <!-- Effet de brillance au hover -->
                            <div class="absolute -inset-1 bg-gradient-to-r from-emerald-400 to-teal-400 rounded-lg blur opacity-0 group-hover:opacity-30 transition-opacity duration-300"></div>
                        </div>
                        
                        <!-- Nom de l'entreprise avec gradients -->
                        <div class="text-white font-bold">
                            <span class="block text-xl bg-gradient-to-r from-white to-emerald-200 bg-clip-text text-transparent group-hover:from-emerald-200 group-hover:to-white transition-all duration-300">PRISCA</span>
                            <span class="block text-sm text-emerald-300 font-medium group-hover:text-emerald-200 transition-colors duration-300">LENVO</span>
                        </div>
                    </a>

                    <!-- Mobile Menu Button Ultra-Moderne -->
                    <div class="relative flex items-center lg:hidden">
                        <label role="button" for="toggle_nav" aria-label="hamburger" class="relative p-3 group cursor-pointer">
                            <!-- Bouton hamburger animé -->
                            <div class="relative w-6 h-6 flex flex-col justify-center items-center">
                                <div id="line1" class="w-6 h-0.5 bg-white rounded-full transition-all duration-300 transform origin-center peer-checked:rotate-45 peer-checked:translate-y-1"></div>
                                <div id="line2" class="w-6 h-0.5 bg-white rounded-full mt-1.5 transition-all duration-300 transform origin-center peer-checked:-rotate-45 peer-checked:-translate-y-1"></div>
                            </div>
                            <!-- Effet de cercle au hover -->
                            <div class="absolute inset-0 rounded-full bg-white/10 scale-0 group-hover:scale-100 transition-transform duration-300"></div>
                        </label>
                    </div>
                </div>

                <!-- Overlay sombre pour mobile -->
                <div aria-hidden="true" class="fixed z-10 inset-0 h-screen w-screen bg-black/80 backdrop-blur-2xl origin-bottom scale-y-0 transition-all duration-500 peer-checked:origin-top peer-checked:scale-y-100 lg:hidden"></div>

                <!-- Menu de navigation ultra-moderne -->
                <div class="flex-col z-20 flex-wrap gap-6 p-8 rounded-3xl bg-slate-800/95 backdrop-blur-xl border border-white/20 shadow-2xl justify-end w-full invisible opacity-0 translate-y-1 absolute top-full left-0 transition-all duration-300 scale-95 origin-top 
                    lg:relative lg:scale-100 lg:peer-checked:translate-y-0 lg:translate-y-0 lg:flex lg:flex-row lg:items-center lg:gap-0 lg:p-0 lg:bg-transparent lg:w-auto lg:visible lg:opacity-100 lg:border-none
                    peer-checked:scale-100 peer-checked:opacity-100 peer-checked:visible lg:shadow-none">

                    <!-- Liens de navigation principaux -->
                    <div class="text-gray-600 lg:pr-6 lg:w-auto w-full lg:pt-0">
                        <ul class="tracking-wide font-medium lg:text-sm flex-col flex lg:flex-row gap-2 lg:gap-1">
                            <li>
                                <a href="{{ route('home') }}" class="group relative block px-6 py-3 text-lg lg:text-base text-white hover:text-emerald-300 rounded-xl lg:rounded-lg transition-all duration-300 transform hover:scale-105 {{ request()->routeIs('home') ? 'bg-gradient-to-r from-emerald-500 to-teal-500 shadow-lg' : 'hover:bg-white/10' }}">
                                    <span class="relative z-10 flex items-center">
                                        <i data-lucide="home" class="w-4 h-4 mr-2 lg:hidden"></i>
                                        Accueil
                                    </span>
                                    @if(request()->routeIs('home'))
                                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('shop.products.index') }}" class="group relative block px-6 py-3 text-lg lg:text-base text-white hover:text-emerald-300 rounded-xl lg:rounded-lg transition-all duration-300 transform hover:scale-105 {{ request()->routeIs('shop.*') ? 'bg-gradient-to-r from-emerald-500 to-teal-500 shadow-lg' : 'hover:bg-white/10' }}">
                                    <span class="relative z-10 flex items-center">
                                        <i data-lucide="shopping-bag" class="w-4 h-4 mr-2 lg:hidden"></i>
                                        Boutique
                                    </span>
                                    @if(request()->routeIs('shop.*'))
                                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a href="#" class="group relative block px-6 py-3 text-lg lg:text-base text-white hover:text-emerald-300 rounded-xl lg:rounded-lg transition-all duration-300 transform hover:scale-105 hover:bg-white/10">
                                    <span class="relative z-10 flex items-center">
                                        <i data-lucide="info" class="w-4 h-4 mr-2 lg:hidden"></i>
                                        À propos
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('blog.index') }}" class="group relative block px-6 py-3 text-lg lg:text-base text-white hover:text-emerald-300 rounded-xl lg:rounded-lg transition-all duration-300 transform hover:scale-105 {{ request()->routeIs('blog.*') ? 'bg-gradient-to-r from-emerald-500 to-teal-500 shadow-lg' : 'hover:bg-white/10' }}">
                                    <span class="relative z-10 flex items-center">
                                        <i data-lucide="book-open" class="w-4 h-4 mr-2 lg:hidden"></i>
                                        Blog
                                    </span>
                                    @if(request()->routeIs('blog.*'))
                                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('consultations') }}" class="group relative block px-6 py-3 text-lg lg:text-base text-white hover:text-emerald-300 rounded-xl lg:rounded-lg transition-all duration-300 transform hover:scale-105 {{ request()->routeIs('consultations*') ? 'bg-gradient-to-r from-emerald-500 to-teal-500 shadow-lg' : 'hover:bg-white/10' }}">
                                    <span class="relative z-10 flex items-center">
                                        <i data-lucide="calendar-check" class="w-4 h-4 mr-2 lg:hidden"></i>
                                        Consultations
                                    </span>
                                    @if(request()->routeIs('consultations*'))
                                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    @endif
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Section utilisateur et panier -->
                    <div class="flex items-center space-x-4 ml-auto pt-6 lg:pt-0 border-t border-white/20 lg:border-t-0">
                        @auth
                            <!-- Menu déroulant utilisateur connecté -->
                            <div class="relative group">
                                <x-dropdown align="right" width="64">
                                    <x-slot name="trigger">
                                        <button class="flex items-center space-x-3 p-2 rounded-2xl bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/20 transition-all duration-300 transform hover:scale-105 group">
                                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                                <img class="h-10 w-10 rounded-xl object-cover border-2 border-emerald-400/50" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                            @else
                                                <div class="h-10 w-10 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 flex items-center justify-center border-2 border-emerald-400/50">
                                                    <span class="text-white font-bold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                                </div>
                                            @endif
                                            <div class="hidden lg:block text-left">
                                                <p class="text-white font-medium text-sm">{{ Auth::user()->name }}</p>
                                                <p class="text-emerald-300 text-xs">
                                                    @if (Auth::user()->isAdmin())
                                                        Admin
                                                    @elseif (Auth::user()->isPraticien())
                                                        Praticien
                                                    @else
                                                        Membre
                                                    @endif
                                                </p>
                                            </div>
                                            <i data-lucide="chevron-down" class="w-4 h-4 text-white group-hover:rotate-180 transition-transform duration-300"></i>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <!-- Menu déroulant avec style moderne -->
                                        <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/20 overflow-hidden">
                                            <!-- En-tête du menu -->
                                            <div class="px-4 py-3 bg-gradient-to-r from-slate-50 to-slate-100 border-b border-slate-200">
                                                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Gérer le compte</p>
                                            </div>

                                            <!-- Liens du menu -->
                                            <div class="py-2">
                                                <x-dropdown-link href="{{ route('profile.show') }}" class="flex items-center px-4 py-3 text-slate-700 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-teal-50 hover:text-emerald-700 transition-all duration-200">
                                                    <i data-lucide="user" class="w-4 h-4 mr-3 text-emerald-500"></i>
                                                    {{ __('Profil') }}
                                                </x-dropdown-link>

                                                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                                    <x-dropdown-link href="{{ route('api-tokens.index') }}" class="flex items-center px-4 py-3 text-slate-700 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-teal-50 hover:text-emerald-700 transition-all duration-200">
                                                        <i data-lucide="key" class="w-4 h-4 mr-3 text-emerald-500"></i>
                                                        {{ __('API Tokens') }}
                                                    </x-dropdown-link>
                                                @endif

                                                <!-- Dashboard selon le rôle -->
                                                @if (Auth::user()->isAdmin())
                                                    <x-dropdown-link href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-slate-700 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-teal-50 hover:text-emerald-700 transition-all duration-200">
                                                        <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3 text-emerald-500"></i>
                                                        {{ __('Dashboard Admin') }}
                                                    </x-dropdown-link>
                                                @elseif (Auth::user()->isPraticien())
                                                    <x-dropdown-link href="{{ route('praticien.dashboard') }}" class="flex items-center px-4 py-3 text-slate-700 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-teal-50 hover:text-emerald-700 transition-all duration-200">
                                                        <i data-lucide="stethoscope" class="w-4 h-4 mr-3 text-emerald-500"></i>
                                                        {{ __('Dashboard Praticien') }}
                                                    </x-dropdown-link>
                                                @else
                                                    <x-dropdown-link href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-slate-700 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-teal-50 hover:text-emerald-700 transition-all duration-200">
                                                        <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3 text-emerald-500"></i>
                                                        {{ __('Dashboard') }}
                                                    </x-dropdown-link>
                                                @endif

                                                <!-- Panier -->
                                                <x-dropdown-link href="{{ route('shop.cart.index') }}" class="flex items-center px-4 py-3 text-slate-700 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-teal-50 hover:text-emerald-700 transition-all duration-200">
                                                    <div class="relative mr-3">
                                                        <i data-lucide="shopping-cart" class="w-4 h-4 text-emerald-500"></i>
                                                        @if(session()->has('cart') && count(session()->get('cart')) > 0)
                                                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-500 text-white text-xs rounded-full flex items-center justify-center">{{ count(session()->get('cart')) }}</span>
                                                        @endif
                                                    </div>
                                                    {{ __('Mon panier') }}
                                                </x-dropdown-link>
                                            </div>

                                            <!-- Séparateur -->
                                            <div class="border-t border-slate-200 my-2"></div>

                                            <!-- Déconnexion -->
                                            <div class="py-2">
                                                <form method="POST" action="{{ route('logout') }}" x-data>
                                                    @csrf
                                                    <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();" class="flex items-center px-4 py-3 text-red-600 hover:bg-red-50 hover:text-red-700 transition-all duration-200">
                                                        <i data-lucide="log-out" class="w-4 h-4 mr-3"></i>
                                                        {{ __('Déconnexion') }}
                                                    </x-dropdown-link>
                                                </form>
                                            </div>
                                        </div>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @else
                            <!-- Bouton de connexion ultra-moderne -->
                            <a href="{{ route('login') }}" class="group relative inline-flex items-center justify-center px-6 py-3 text-base font-bold text-white bg-gradient-to-r from-emerald-500 via-emerald-600 to-teal-500 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 overflow-hidden">
                                <span class="relative z-10 flex items-center">
                                    <i data-lucide="log-in" class="w-5 h-5 mr-2"></i>
                                    Connexion
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </a>
                        @endauth

                        <!-- Icône panier ultra-moderne -->
                        <a href="{{ route('shop.cart.index') }}" class="group relative p-3 text-white hover:text-emerald-300 rounded-2xl bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/20 transition-all duration-300 transform hover:scale-110">
                            <div class="relative">
                                <i data-lucide="shopping-cart" class="w-6 h-6 group-hover:scale-110 transition-transform duration-300"></i>
                                @if(session()->has('cart') && count(session()->get('cart')) > 0)
                                    <span class="absolute -top-2 -right-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full shadow-lg animate-pulse">
                                        {{ count(session()->get('cart')) }}
                                    </span>
                                @endif
                            </div>
                            <!-- Tooltip -->
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-1 text-xs text-white bg-gray-900 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                Mon panier
                                <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Script pour la navbar -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les icônes Lucide
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        const navbar = document.getElementById('navbar');
        const toggle = document.getElementById('toggle_nav');
        
        // Effet de scroll sur la navbar
        let lastScrollTop = 0;
        
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            // Changer l'opacité selon le scroll
            if (scrollTop > 100) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
            
            // Auto-hide sur mobile quand on scroll vers le bas
            if (window.innerWidth <= 1024) {
                if (scrollTop > lastScrollTop && scrollTop > 200) {
                    navbar.style.transform = 'translateY(-100%)';
                } else {
                    navbar.style.transform = 'translateY(0)';
                }
            }
            
            lastScrollTop = scrollTop;
        }, { passive: true });
        
        // Fermer le menu mobile quand on clique sur un lien
        const mobileLinks = document.querySelectorAll('.peer-checked\\:scale-100 a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                toggle.checked = false;
            });
        });
        
        // Fermer le menu mobile quand on clique en dehors
        document.addEventListener('click', function(e) {
            if (!navbar.contains(e.target) && toggle.checked) {
                toggle.checked = false;
            }
        });
        
        // Animation du bouton hamburger
        toggle.addEventListener('change', function() {
            const line1 = document.getElementById('line1');
            const line2 = document.getElementById('line2');
            
            if (this.checked) {
                line1.style.transform = 'rotate(45deg) translateY(3px)';
                line2.style.transform = 'rotate(-45deg) translateY(-3px)';
            } else {
                line1.style.transform = 'rotate(0) translateY(0)';
                line2.style.transform = 'rotate(0) translateY(0)';
            }
        });
        
        // Effet de parallax léger sur le logo
        window.addEventListener('scroll', function() {
            const logo = document.querySelector('[aria-label="logo"] svg');
            if (logo) {
                const scrolled = window.pageYOffset;
                logo.style.transform = `translateY(${scrolled * 0.1}px) rotate(${scrolled * 0.05}deg)`;
            }
        }, { passive: true });
    });
</script>

<!-- Styles CSS personnalisés pour la navbar -->
<style>
    /* Animation pour la navbar au scroll */
    .navbar-scrolled {
        background: rgba(15, 23, 42, 0.98) !important;
        backdrop-filter: blur(20px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    /* Animation smooth pour les transitions */
    #navbar {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Effet de lueur pour les liens actifs */
    .nav-link-active {
        position: relative;
        background: linear-gradient(135deg, #10b981, #14b8a6);
        box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.4);
    }
    
    /* Animation pour le menu mobile */
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    .peer-checked\\:scale-100 {
        animation: slideInDown 0.3s ease-out;
    }
    
    /* Effet de hover personnalisé pour les liens */
    .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        transform: translateY(-1px);
    }
    
    /* Animation du panier */
    @keyframes cartBounce {
        0%, 20%, 60%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-3px);
        }
        80% {
            transform: translateY(-1px);
        }
    }
    
    .cart-icon:hover {
        animation: cartBounce 0.6s ease-in-out;
    }
    
    /* Responsive design amélioré */
    @media (max-width: 1024px) {
        .peer-checked\\:scale-100 {
            position: fixed;
            top: 80px;
            left: 1rem;
            right: 1rem;
            max-height: calc(100vh - 100px);
            overflow-y: auto;
        }
    }
    
    /* Effet de focus amélioré pour l'accessibilité */
    .focus-visible:focus {
        outline: 2px solid #10b981;
        outline-offset: 2px;
        border-radius: 0.75rem;
    }
</style>