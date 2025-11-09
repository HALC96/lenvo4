<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PRISCA LENVO') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
        
        <!-- Styles personnalisés -->
        @include('partials.home.styles')
    </head>
    <body class="font-sans antialiased overflow-x-hidden">
        <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
            <!-- Navigation Bar -->
            @include('layouts.navigation')

            <!-- Page Content -->
            <main class="relative">
                <!-- Hero Section -->
                @include('partials.home.hero')

                <!-- Services Section -->
                @include('partials.home.services', ['stats' => $stats])

                <!-- Products Section -->
                @include('partials.home.products', ['featuredProducts' => $featuredProducts])

                <!-- Praticiens Section -->
                @include('partials.home.praticiens', ['praticiens' => $praticiens])

                <!-- Blog Section -->
                @include('partials.home.blog', ['recentPosts' => $recentPosts])
            </main>

            <!-- Footer -->
            @include('partials.home.footer')

            @stack('modals')
            @livewireScripts
            
            <script>
                lucide.createIcons();
            </script>
        </div>
    </body>
</html>