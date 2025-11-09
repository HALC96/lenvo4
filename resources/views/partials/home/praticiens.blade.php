<!-- Section Praticiens -->
<section class="py-32 bg-gradient-to-b from-white to-gray-50 relative overflow-hidden">
    <div class="container mx-auto px-6 md:px-12 relative z-10">
        <div class="text-center mb-20">
            <div class="inline-block bg-gradient-to-r from-blue-500 to-indigo-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-6">
                NOTRE ÉQUIPE D'EXPERTS
            </div>
            <h2 class="text-5xl md:text-6xl font-black text-gray-900 mb-6">
                Nos 
                <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Praticiens</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto font-light">
                Des professionnels qualifiés pour vous accompagner dans votre parcours bien-être
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($praticiens as $praticien)
            <div class="group relative overflow-hidden rounded-3xl hover-3d transition-all duration-700 hover:shadow-2xl">
                <div class="relative h-96 overflow-hidden">
                    @if($praticien->profile_photo_url)
                        <img src="{{ $praticien->profile_photo_url }}" alt="{{ $praticien->name }}" 
                             class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500 group-hover:scale-110">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center">
                            <svg class="w-24 h-24 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    @endif
                    
                    <!-- Overlay gradient -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                </div>

                <!-- Contenu superposé -->
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-2xl font-bold mb-2">{{ $praticien->name }}</h3>
                    <p class="text-gray-300 mb-4 opacity-80 group-hover:opacity-100 transition-opacity">
                        Praticien certifié • Expert en bien-être
                    </p>
                    
                    <div class="flex items-center justify-between">
                        <a href="{{ route('consultations', ['praticien' => $praticien->id]) }}" 
                           class="bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white font-semibold py-2 px-6 rounded-xl transition-all duration-300 transform hover:scale-105">
                            Consulter
                        </a>
                        
                        <div class="flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            @if($praticien->telephone)
                                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
                <!-- Praticiens factices si aucun n'existe -->
                @foreach([
                    ['name' => 'Sophie Martin', 'specialty' => 'Naturopathe', 'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330'],
                    ['name' => 'Thomas Dubois', 'specialty' => 'Ostéopathe', 'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a'],
                    ['name' => 'Amina Ndiaye', 'specialty' => 'Nutritionniste', 'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2'],
                    ['name' => 'Marc Lefèvre', 'specialty' => 'Acupuncteur', 'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e'],
                    ['name' => 'Julie Chen', 'specialty' => 'Réflexologue', 'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956'],
                    ['name' => 'David Moreau', 'specialty' => 'Sophrologue', 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d']
                ] as $fakePraticien)
                <div class="group relative overflow-hidden rounded-3xl hover-3d transition-all duration-700 hover:shadow-2xl">
                    <div class="relative h-96 overflow-hidden">
                        <img src="{{ $fakePraticien['image'] }}" alt="{{ $fakePraticien['name'] }}" 
                             class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500 group-hover:scale-110">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                    </div>

                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="text-2xl font-bold mb-2">{{ $fakePraticien['name'] }}</h3>
                        <p class="text-gray-300 mb-4 opacity-80 group-hover:opacity-100 transition-opacity">
                            {{ $fakePraticien['specialty'] }} • Expert certifié
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <a href="{{ route('consultations') }}" 
                               class="bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white font-semibold py-2 px-6 rounded-xl transition-all duration-300 transform hover:scale-105">
                                Consulter
                            </a>
                            
                            <div class="flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @endforelse
        </div>

        <!-- Call to action -->
        <div class="text-center mt-16">
            <a href="{{ route('consultations') }}" 
               class="group inline-flex items-center bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white font-bold py-4 px-10 rounded-2xl transition-all duration-500 transform hover:scale-105 hover:shadow-2xl">
                <span class="mr-2">Prendre rendez-vous</span>
                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </a>
        </div>
    </div>
</section>