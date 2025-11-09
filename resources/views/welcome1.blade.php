<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <x-banner />
l
<nav class="fixed top-0 left-0 right-0 z-50 py-2 bg-[#999999]/80">
       <div class="max-w-7xl mx-auto px-6 md:px-12 xl:px-6">
           <div class="flex flex-wrap items-center justify-between py-2 gap-6 md:py-4 md:gap-0 relative">
               <input type="checkbox" name="toggle_nav" id="toggle_nav" class="hidden peer">
               
               <!-- Logo Section -->
               <div class="relative z-20 w-full flex justify-between lg:w-max md:px-0">
                   <a href="/" class="flex items-center space-x-3">
                       <svg width="40" height="40" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                           <defs>
                               <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                   <stop offset="0%" style="stop-color:#4CAF50;stop-opacity:1" />
                                   <stop offset="100%" style="stop-color:#2E7D32;stop-opacity:1" />
                               </linearGradient>
                           </defs>
                           <path d="M60 10 L110 35 L110 85 L60 110 L10 85 L10 35 Z" fill="url(#logoGradient)" />
                           <text x="30" y="75" font-family="Arial" font-weight="900" font-size="40" fill="white">PL</text>
                       </svg>
                       <div class="text-white font-bold">
                           <span class="block text-lg">PRISCA</span>
                           <span class="block text-sm text-emerald-300">LENVO</span>
                       </div>
                   </a>

                   <!-- Mobile Menu Button -->
                   <div class="relative flex items-center lg:hidden max-h-10">
                       <label for="toggle_nav" class="relative p-6 -mr-6">
                           <div class="m-auto h-0.5 w-5 rounded bg-white transition duration-300"></div>
                           <div class="m-auto mt-2 h-0.5 w-5 rounded bg-white transition duration-300"></div>
                       </label>
                   </div>
               </div>

               <!-- Dark Overlay -->
               <div class="fixed z-10 inset-0 h-screen w-screen bg-black/70 backdrop-blur-2xl origin-bottom scale-y-0 transition duration-500 peer-checked:origin-top peer-checked:scale-y-100 lg:hidden"></div>

               <!-- Navigation Menu -->
               <div class="flex-col z-20 flex-wrap gap-6 p-8 rounded-3xl bg-gray-800/95 backdrop-blur-md border border-gray-700 shadow-2xl justify-end w-full invisible opacity-0 translate-y-1 absolute top-full left-0 transition-all duration-300 scale-95 origin-top lg:relative lg:scale-100 lg:peer-checked:translate-y-0 lg:translate-y-0 lg:flex lg:flex-row lg:items-center lg:gap-0 lg:p-0 lg:bg-transparent lg:w-7/12 lg:visible lg:opacity-100 lg:border-none peer-checked:scale-100 peer-checked:opacity-100 peer-checked:visible lg:shadow-none">
                   
                   <!-- Navigation Links -->
                   <div class="text-gray-600 lg:pr-4 lg:w-auto w-full lg:pt-0">
                       <ul class="tracking-wide font-medium lg:text-sm flex-col flex lg:flex-row gap-4 lg:gap-0">
                           <li><a href="/" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">Accueil</a></li>
                           <li><a href="/" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">Boutique</a></li>
                           <li><a href="/" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">A propos</a></li>
                           <li><a href="/" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">Blog</a></li>
                           <li><a href="/" class="block px-4 py-3 text-lg text-white hover:bg-emerald-500/80 rounded transition-all">Consultations</a></li>
                       </ul>
                   </div>

                   <!-- User Menu -->
                   <div class="flex items-center space-x-4 ml-auto">
                       @auth
                           <!-- Settings Dropdown -->
                           <div class="ml-3 relative">
                           <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                    <img class="h-8 w-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        {{ Auth::user()->name }}

                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-gray-200"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf

                                <x-dropdown-link href="{{ route('logout') }}"
                                         @click.prevent="$root.submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                          </x-dropdown>
                           </div>
                       @else
                           <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 text-base font-medium text-white bg-emerald-500 border border-transparent rounded-md hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                        <!-- Authentication -->
         <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf

                    <x-responsive-nav-link href="{{ route('logout') }}"
                                   @click.prevent="$root.submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
                           </a>
                       @endauth
                   </div>
               </div>
           </div>
       </div>
   </nav>

   <!-- Page Content -->
  

   @stack('modals')
   @livewireScripts
   
   <script>
       lucide.createIcons();
   </script>
</body>
</html> 