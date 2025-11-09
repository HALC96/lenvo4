<!-- Services Section avec design futuriste -->
<section class="py-32 bg-gradient-to-b from-slate-50 to-white relative overflow-hidden">
    <!-- Background pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, #10B981 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>
    
    <div class="container mx-auto px-6 md:px-12 relative z-10">
        <div class="text-center mb-20">
            <div class="inline-block bg-gradient-to-r from-emerald-500 to-cyan-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-6 animate-slide-up">
                NOS SERVICES PREMIUM
            </div>
            <h2 class="text-5xl md:text-6xl font-black text-gray-900 mb-6 animate-slide-up">
                L'excellence à votre 
                <span class="bg-gradient-to-r from-emerald-600 to-cyan-600 bg-clip-text text-transparent">service</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto font-light animate-slide-up">
                Trois piliers révolutionnaires pour transformer votre bien-être
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Service 1 - Design ultra-moderne -->
            <div class="group relative overflow-hidden rounded-3xl hover-3d transition-all duration-700 hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/20 to-cyan-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10 bg-white p-8 h-full">
                    <!-- Icône moderne -->
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-cyan-500 rounded-2xl flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Consultations IA+</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Révolutionnez votre suivi santé avec notre intelligence artificielle avancée combinée à l'expertise de praticiens certifiés.
                    </p>
                    
                    <!-- Statistiques -->
                    <div class="flex justify-between items-center mb-6 text-sm">
                        <span class="flex items-center text-emerald-600">
                            <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></div>
                            98% satisfaction
                        </span>
                        <span class="flex items-center text-cyan-600">
                            <div class="w-2 h-2 bg-cyan-500 rounded-full mr-2"></div>
                            24/7 disponible
                        </span>
                    </div>
                    
                    <a href="{{ route('consultations') }}" 
                       class="group/btn inline-flex items-center justify-center w-full bg-gradient-to-r from-emerald-500 to-cyan-500 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 hover:shadow-lg transform hover:-translate-y-1">
                        Commencer
                        <svg class="w-4 h-4 ml-2 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="group relative overflow-hidden rounded-3xl hover-3d transition-all duration-700 hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/20 to-pink-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10 bg-white p-8 h-full">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Produits Quantiques</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Des formulations révolutionnaires basées sur la science quantique pour une efficacité optimisée et mesurable.
                    </p>
                    
                    <div class="flex justify-between items-center mb-6 text-sm">
                        <span class="flex items-center text-purple-600">
                            <div class="w-2 h-2 bg-purple-500 rounded-full mr-2"></div>
                            Bio-certifié
                        </span>
                        <span class="flex items-center text-pink-600">
                            <div class="w-2 h-2 bg-pink-500 rounded-full mr-2"></div>
                            Zero impact
                        </span>
                    </div>
                    
                    <a href="{{ route('shop.index') }}" 
                       class="group/btn inline-flex items-center justify-center w-full bg-gradient-to-r from-purple-500 to-pink-500 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 hover:shadow-lg transform hover:-translate-y-1">
                        Découvrir
                        <svg class="w-4 h-4 ml-2 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="group relative overflow-hidden rounded-3xl hover-3d transition-all duration-700 hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/20 to-indigo-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10 bg-white p-8 h-full">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-2xl flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Knowledge Hub</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Accédez à notre bibliothèque de connaissances alimentée par l'IA pour des conseils personnalisés en temps réel.
                    </p>
                    
                    <div class="flex justify-between items-center mb-6 text-sm">
                        <span class="flex items-center text-blue-600">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                            1000+ articles
                        </span>
                        <span class="flex items-center text-indigo-600">
                            <div class="w-2 h-2 bg-indigo-500 rounded-full mr-2"></div>
                            MAJ quotidienne
                        </span>
                    </div>
                    
                    <a href="{{ route('blog.index') }}" 
                       class="group/btn inline-flex items-center justify-center w-full bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 hover:shadow-lg transform hover:-translate-y-1">
                        Explorer
                        <svg class="w-4 h-4 ml-2 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistiques modernes -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-20">
            @foreach([
                ['number' => $stats['products_count'], 'label' => 'Formules Exclusives', 'color' => 'emerald'],
                ['number' => $stats['praticiens_count'], 'label' => 'Experts Certifiés', 'color' => 'cyan'], 
                ['number' => $stats['appointments_count'], 'label' => 'Consultations Réalisées', 'color' => 'purple'],
                ['number' => $stats['blog_posts_count'], 'label' => 'Ressources Disponibles', 'color' => 'blue']
            ] as $stat)
            <div class="text-center group">
                <div class="glass-dark p-8 rounded-3xl hover:scale-105 transition-all duration-500">
                    <div class="text-4xl md:text-5xl font-black text-{{ $stat['color'] }}-400 mb-2">{{ $stat['number'] }}+</div>
                    <div class="text-gray-300 font-medium">{{ $stat['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>