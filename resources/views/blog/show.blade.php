<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $post->title }} | Blog Santé & Bien-être | Prisca Lenvo</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-[#999999]/80 sticky top-0 py-2 z-50">
        <div class="max-w-7xl mx-auto px-6 md:px-12 xl:px-6">
            <div class="flex flex-wrap items-center justify-between py-2 gap-6 md:py-4 md:gap-0 relative">
                <input aria-hidden="true" type="checkbox" name="toggle_nav" id="toggle_nav" class="hidden peer">
                
                <!-- Logo Section -->
                <div class="relative z-20 w-full flex justify-between lg:w-max md:px-0">
                    <a href="{{ route('home') }}" aria-label="logo" class="flex items-center space-x-3">
                        <!-- Logo SVG -->
                        <svg width="40" height="40" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#4CAF50;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#2E7D32;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path d="M60 10 L110 35 L110 85 L60 110 L10 85 L10 35 Z" 
                                  fill="url(#logoGradient)" />
                            <text x="30" y="75" 
                                  font-family="Arial" 
                                  font-weight="900" 
                                  font-size="40" 
                                  fill="white">PL</text>
                        </svg>
                        <!-- Company Name -->
                        <div class="text-white font-bold">
                            <span class="block text-lg">PRISCA</span>
                            <span class="block text-sm text-emerald-300">LENVO</span>
                        </div>
                    </a>

                    <!-- Mobile Menu Button -->
                    <div class="relative flex items-center lg:hidden max-h-10">
                        <label role="button" for="toggle_nav" aria-label="hamburger" class="relative p-6 -mr-6">
                            <div id="line" class="m-auto h-0.5 w-5 rounded bg-white transition duration-300"></div>
                            <div id="line2" class="m-auto mt-2 h-0.5 w-5 rounded bg-white transition duration-300"></div>
                        </label>
                    </div>
                </div>

                <!-- Dark Overlay for Mobile -->
                <div aria-hidden="true" class="fixed z-10 inset-0 h-screen w-screen bg-black/70 backdrop-blur-2xl origin-bottom scale-y-0 transition duration-500 peer-checked:origin-top peer-checked:scale-y-100 lg:hidden"></div>

                <!-- Navigation Menu -->
                <div class="flex-col z-20 flex-wrap gap-6 p-8 rounded-3xl bg-gray-800/95 backdrop-blur-md border border-gray-700 shadow-2xl justify-end w-full invisible opacity-0 translate-y-1 absolute top-full left-0 transition-all duration-300 scale-95 origin-top 
                    lg:relative lg:scale-100 lg:peer-checked:translate-y-0 lg:translate-y-0 lg:flex lg:flex-row lg:items-center lg:gap-0 lg:p-0 lg:bg-transparent lg:w-7/12 lg:visible lg:opacity-100 lg:border-none
                    peer-checked:scale-100 peer-checked:opacity-100 peer-checked:visible lg:shadow-none">

                    <!-- Main Navigation Links -->
                    <div class="text-gray-600 lg:pr-4 lg:w-auto w-full lg:pt-0">
                        <ul class="tracking-wide font-medium lg:text-sm flex-col flex lg:flex-row gap-4 lg:gap-0">
                            <li><a href="{{ route('home') }}" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">Accueil</a></li>
                            <li><a href="#" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">Boutique</a></li>
                            <li><a href="#" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">A propos</a></li>
                            <li><a href="{{ route('blog.index') }}" class="block px-4 py-3 text-lg text-white bg-emerald-500/80 rounded transition-all">Blog</a></li>
                            <li><a href="#" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">Consultations</a></li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center space-x-4 ml-auto">
                        <!-- Login Button -->
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-4 py-2 text-base font-medium text-white bg-emerald-500 border border-transparent rounded-md hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                Tableau de bord
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 text-base font-medium text-white bg-emerald-500 border border-transparent rounded-md hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                Connexion
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto px-4 py-8">
        <!-- Message de succès -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Breadcrumb -->
        <div class="mb-6 flex items-center text-sm text-gray-500">
            <a href="{{ route('blog.index') }}" class="hover:text-emerald-600">Blog</a>
            <svg class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="hover:text-emerald-600">{{ $post->category->name }}</a>
            <svg class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="truncate">{{ $post->title }}</span>
        </div>

        <!-- Post Card -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden mb-8">
            <!-- Post Header -->
            <div class="border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $post->category->name }}</span>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm">{{ random_int(100, 999) }}</span>
                        </div>
                        <div class="flex items-center text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm">{{ $post->comments->count() }}</span>
                        </div>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mt-3">{{ $post->title }}</h1>
                <div class="flex items-center mt-3">
                    <div class="flex-shrink-0 mr-3">
                        <div class="h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center">
                            <span class="text-emerald-600 font-bold">{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $post->user->name }}</p>
                        <p class="text-xs text-gray-500">
                            Publié {{ $post->published_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Post Content -->
            <div class="p-6">
                <!-- Featured Image if available (très petite) -->
                @if($post->image)
                    <div class="mb-6 flex justify-start">
                        <img src="{{ Storage::url($post->image) }}" 
                            alt="{{ $post->title }}" 
                            class="h-16 w-16 rounded-lg object-cover"
                            loading="lazy"
                            onerror="this.onerror=null; this.src='/images/placeholder.jpg';">
                    </div>
                @endif

                <!-- Content -->
                <div class="prose prose-emerald max-w-none">
                    {!! $post->content !!}
                </div>

                <!-- Tags if available -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex flex-wrap gap-2">
                        <span class="text-sm text-gray-500">Mots-clés:</span>
                        <a href="#" class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded hover:bg-gray-200">Santé</a>
                        <a href="#" class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded hover:bg-gray-200">Bien-être</a>
                        <a href="#" class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded hover:bg-gray-200">Nutrition</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Commentaires ({{ $post->comments->count() }})</h2>
            </div>

            @if($post->comments->count() > 0)
                <!-- Comments List -->
                <div class="divide-y divide-gray-200">
                    @foreach($post->comments as $comment)
                        <div class="p-6">
                            <div class="flex">
                                <div class="flex-shrink-0 mr-4">
                                    <div class="h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center">
                                        <span class="text-emerald-600 font-bold">{{ strtoupper(substr($comment->user->name ?? 'A', 0, 1)) }}</span>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $comment->user->name ?? 'Anonyme' }}</h4>
                                        <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="text-sm text-gray-700 mb-2">
                                        {{ $comment->content }}
                                    </div>
                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                        <button class="flex items-center hover:text-emerald-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z" />
                                            </svg>
                                            J'aime
                                        </button>
                                        <button class="flex items-center hover:text-emerald-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd" />
                                            </svg>
                                            Répondre
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    Aucun commentaire pour le moment. Soyez le premier à réagir !
                </div>
            @endif

            <!-- Comment Form -->
            <div class="p-6 bg-gray-50 border-t border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ajouter un commentaire</h3>
                

                
                <form action="{{ route('blog.comment.store', $post) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="content" class="sr-only">Votre commentaire</label>
                        <textarea id="content" name="content" rows="3" 
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 @error('content') border-red-300 @enderror" 
                            placeholder="Votre commentaire..." required>{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    @guest
                        <div class="text-sm text-gray-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="inline-block h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                            Vous commentez en tant qu'invité. <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-700">Connectez-vous</a> pour une publication immédiate.
                        </div>
                    @endguest
                    
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                            Publier le commentaire
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Related Posts -->
        @if($relatedPosts->count() > 0)
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900">Articles similaires</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($relatedPosts as $relatedPost)
                        <div class="p-4 hover:bg-gray-50">
                            <a href="{{ route('blog.show', $relatedPost->slug) }}" class="flex items-start">
                                <!-- Post thumbnail -->
                                <div class="flex-shrink-0 mr-4">
                                    @if($relatedPost->image)
                                        <img src="{{ Storage::url($relatedPost->image) }}" alt="{{ $relatedPost->title }}" class="h-12 w-12 object-cover rounded">
                                    @else
                                        <div class="h-12 w-12 bg-emerald-100 flex items-center justify-center rounded">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Post details -->
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        {{ $relatedPost->title }}
                                    </p>
                                    <div class="flex items-center mt-1 text-xs text-gray-500">
                                        <span>{{ $relatedPost->published_at->format('d M Y') }}</span>
                                        <span class="mx-1">•</span>
                                        <span>{{ $relatedPost->comments_count }} commentaires</span>
                                    </div>
                                </div>
                                
                                <!-- Arrow icon -->
                                <div class="flex-shrink-0 ml-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Back to Blog -->
        <div class="flex items-center justify-between">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center text-sm font-medium text-emerald-600 hover:text-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Retour aux articles
            </a>
            
            <div class="flex space-x-3">
                <a href="#" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-gray-200 text-gray-500 hover:bg-gray-300">
                    <i data-lucide="facebook" class="h-4 w-4"></i>
                    <span class="sr-only">Partager sur Facebook</span>
                </a>
                <a href="#" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-gray-200 text-gray-500 hover:bg-gray-300">
                    <i data-lucide="twitter" class="h-4 w-4"></i>
                    <span class="sr-only">Partager sur Twitter</span>
                </a>
                <a href="#" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-gray-200 text-gray-500 hover:bg-gray-300">
                    <i data-lucide="linkedin" class="h-4 w-4"></i>
                    <span class="sr-only">Partager sur LinkedIn</span>
                </a>
            </div>
        </div>
    </div>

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
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-emeral