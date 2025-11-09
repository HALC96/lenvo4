<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Blog Santé & Bien-être | Prisca Lenvo</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
   @include('layouts.navigation')


    <!-- Header with dropdown menu -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <h1 class="text-2xl font-bold text-gray-800 flex items-center">
                    Articles Récents
                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">
                        {{ $posts->total() }}
                    </span>
                </h1>
                
                <div class="relative">
                    <button id="categoriesDropdown" class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                        <span>Catégories</span>
                        <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    
                    <div id="categoriesMenu" class="hidden origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10">
                        <div class="py-1" role="menu" aria-orientation="vertical" aria-labelledby="categoriesDropdown">
                            <a href="{{ route('blog.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ !request('category') ? 'bg-gray-100 font-medium' : '' }}" role="menuitem">
                                Tous les articles
                            </a>
                            @foreach($categories as $category)
                                <a href="{{ route('blog.index', ['category' => $category->slug]) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request('category') == $category->slug ? 'bg-gray-100 font-medium' : '' }}" role="menuitem">
                                    {{ $category->name }} ({{ $category->posts_count }})
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Search Form -->
        <div class="mb-8">
            <form action="{{ route('blog.index') }}" method="GET" class="flex">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un article..." class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:ring-emerald-500 focus:border-emerald-500">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-r-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>
            </form>
        </div>

        <!-- Blog Posts -->
        @if($posts->count() > 0)
            <div class="space-y-6">
                @foreach($posts as $post)
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow border border-gray-200">
                        <div class="p-6">
                            <div class="flex items-start">
                                <!-- Left side - avatar or placeholder -->
                                <div class="mr-4 flex-shrink-0">
                                    @if($post->image)
                                        <img src="{{ Storage::url($post->image) }}" 
                                            alt="{{ $post->title }}" 
                                            class="h-12 w-12 rounded-lg object-cover"
                                            loading="lazy"
                                            onerror="this.onerror=null; this.src='/images/placeholder.jpg';">
                                    @else
                                        <div class="h-12 w-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <!-- Right side - content -->
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <span class="bg-emerald-100 text-emerald-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $post->category->name }}</span>
                                        <span class="text-xs text-gray-500">{{ $post->published_at->format('d M Y') }}</span>
                                        <span class="text-xs text-gray-500">•</span>
                                        <span class="text-xs text-gray-500">{{ $post->user->name }}</span>
                                    </div>
                                    
                                    <h2 class="text-xl font-bold text-gray-900 hover:text-emerald-600 transition-colors mb-2">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h2>
                                    
                                    <div class="prose prose-sm max-w-none text-gray-500 mb-3 line-clamp-2">
                                        {!! Str::limit(strip_tags($post->content), 150) !!}
                                    </div>
                                    
                                    <!-- Metrics row -->
                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center space-x-6">
                                            <!-- View count -->
                                            <div class="flex items-center text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="text-sm">{{ random_int(10, 999) }}</span>
                                            </div>
                                            <!-- Comment count -->
                                            <div class="flex items-center text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="text-sm">{{ $post->comments_count }}</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Read more link -->
                                        <a href="{{ route('blog.show', $post->slug) }}" class="text-emerald-600 hover:text-emerald-700 font-medium text-sm">
                                            Lire l'article →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <!-- Pagination -->
                <div class="mt-10">
                    {{ $posts->links() }}
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg p-10 text-center shadow-sm border border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun article trouvé</h3>
                <p class="text-gray-500">Essayez de modifier vos critères de recherche ou consultez nos autres catégories.</p>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -mx-4">
                <!-- Logo and About -->
                <div class="w-full md:w-1/4 px-4 mb-8 md:mb-0">
                    <div class="flex items-center space-x-3 mb-4">
                        <svg width="40" height="40" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="footerLogoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#4CAF50;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#2E7D32;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path d="M60 10 L110 35 L110 85 L60 110 L10 85 L10 35 Z" fill="url(#footerLogoGradient)" />
                            <text x="30" y="75" font-family="Arial" font-weight="900" font-size="40" fill="white">PL</text>
                        </svg>
                        <div class="font-bold">
                            <span class="block text-lg">PRISCA</span>
                            <span class="block text-sm text-emerald-300">LENVO</span>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Des produits naturels et des conseils pour votre bien-être quotidien et votre santé.
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div class="w-full md:w-1/4 px-4 mb-8 md:mb-0">
                    <h3 class="text-lg font-bold mb-4">Liens Rapides</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">Accueil</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">Boutique</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">À propos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">Blog</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="w-full md:w-1/4 px-4 mb-8 md:mb-0">
                    <h3 class="text-lg font-bold mb-4">Contact</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-emerald-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-gray-400">123 Rue de la Santé, 75000 Paris</span>
                        </li>
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-emerald-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span class="text-gray-400">contact@priscalenvo.com</span>
                        </li>
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-emerald-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span class="text-gray-400">+33 1 23 45 67 89</span>
                        </li>
                    </ul>
                </div>
                <!-- Newsletter -->
                <div class="w-full md:w-1/4 px-4">
                    <h3 class="text-lg font-bold mb-4">Newsletter</h3>
                    <p class="text-gray-400 mb-4">Inscrivez-vous pour recevoir nos derniers articles et offres spéciales.</p>
                    <form class="flex">
                        <input type="email" placeholder="Votre email" class="flex-grow px-4 py-2 rounded-l-md border-0 focus:ring-2 focus:ring-emerald-300">
                        <button type="submit" class="bg-emerald-500 text-white px-4 py-2 rounded-r-md hover:bg-emerald-600 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-10 pt-6 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0">© 2023 Prisca Lenvo. Tous droits réservés.</p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">
                        <i data-lucide="twitter" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-emerald-300 transition-colors">
                        <i data-lucide="linkedin" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Toggle categories dropdown
        document.getElementById('categoriesDropdown').addEventListener('click', function() {
            document.getElementById('categoriesMenu').classList.toggle('hidden');
        });
        
        // Close the dropdown when clicking outside
        window.addEventListener('click', function(e) {
            if (!document.getElementById('categoriesDropdown').contains(e.target)) {
                document.getElementById('categoriesMenu').classList.add('hidden');
            }
        });
    </script>
</body>
</html>