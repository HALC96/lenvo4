<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Section de bienvenue -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="bg-gradient-to-r from-emerald-700 to-emerald-500 p-6 text-white">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold">Bienvenue, {{ auth()->user()->name }} !</h1>
                            <p class="mt-2 text-emerald-100">Votre espace personnel pour suivre vos commandes, rendez-vous et bien plus encore.</p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <a href="{{ route('shop.products.index') }}" class="inline-flex items-center px-4 py-2 bg-white text-emerald-700 rounded-md font-semibold text-sm shadow-sm hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3z" />
                                </svg>
                                Explorer nos produits
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques principales - Cartes -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Mes commandes -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg relative">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-emerald-100 mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Mes commandes</p>
                                <div class="flex items-center">
                                    <p class="text-2xl font-bold text-gray-800">{{ auth()->user()->orders()->count() }}</p>
                                    @if(auth()->user()->orders()->count() > 0)
                                        <span class="ml-2 text-xs text-emerald-600 bg-emerald-100 px-2 py-1 rounded-full">Dernière: {{ auth()->user()->orders()->latest()->first()->created_at->format('d/m/Y') ?? 'N/A' }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
                    </div>
                </div>

                <!-- Rendez-vous -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg relative">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Mes rendez-vous</p>
                                <div class="flex items-center">
                                    <p class="text-2xl font-bold text-gray-800">{{ auth()->user()->appointments()->count() }}</p>
                                    @php
                                        $nextAppointment = auth()->user()->appointments()
                                            ->where('date', '>=', now()->format('Y-m-d'))
                                            ->where('status', '!=', 'canceled')
                                            ->orderBy('date')
                                            ->orderBy('time')
                                            ->first();
                                    @endphp
                                    @if($nextAppointment)
                                        <span class="ml-2 text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                                            Prochain: {{ \Carbon\Carbon::parse($nextAppointment->date)->format('d/m/Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-blue-500"></div>
                    </div>
                </div>

                <!-- Points fidélité -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg relative">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Points fidélité</p>
                                <div class="flex items-center">
                                    <p class="text-2xl font-bold text-gray-800">150</p>
                                    <span class="ml-2 text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">
                                        15€ de remise disponible
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-purple-500"></div>
                    </div>
                </div>
            </div>

            <!-- Sections principales -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Mes dernières commandes -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg lg:col-span-2">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Mes dernières commandes</h3>
                            <a href="#" class="text-sm text-emerald-600 hover:text-emerald-800">Voir tout</a>
                        </div>
                        
                        @if(auth()->user()->orders()->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° Commande</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach(auth()->user()->orders()->latest()->take(3)->get() as $order)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">#{{ $order->id }}</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y') }}</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm text-gray-900">{{ number_format($order->total_amount, 2, ',', ' ') }} €</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    @if($order->status == 'completed')
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                            Complétée
                                                        </span>
                                                    @elseif($order->status == 'pending')
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                            En attente
                                                        </span>
                                                    @else
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                            {{ ucfirst($order->status) }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune commande</h3>
                                <p class="text-gray-500 mb-4">Vous n'avez pas encore passé de commande.</p>
                                <a href="{{ route('shop.products.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                                    Découvrir nos produits
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Prochains rendez-vous -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Prochains rendez-vous</h3>
                            <a href="{{ route('consultations') }}" class="text-sm text-emerald-600 hover:text-emerald-800">Prendre RDV</a>
                        </div>
                        
                        @php
                            $upcomingAppointments = auth()->user()->appointments()
                                ->where('date', '>=', now()->format('Y-m-d'))
                                ->where('status', '!=', 'canceled')
                                ->orderBy('date')
                                ->orderBy('time')
                                ->take(3)
                                ->get();
                        @endphp
                        
                        @if($upcomingAppointments->count() > 0)
                            <div class="space-y-4">
                                @foreach($upcomingAppointments as $appointment)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex items-center mb-2">
                                            @if($appointment->status == 'confirmed')
                                                <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                                            @elseif($appointment->status == 'pending')
                                                <span class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></span>
                                            @else
                                                <span class="w-3 h-3 bg-gray-500 rounded-full mr-2"></span>
                                            @endif
                                            <span class="text-sm text-gray-500">
                                                {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                                à {{ $appointment->time }}
                                            </span>
                                        </div>
                                        <div class="font-medium">
                                            Praticien: {{ optional($appointment->praticien)->name ?? 'Non assigné' }}
                                        </div>
                                        @if($appointment->status == 'pending')
                                            <div class="mt-2 text-xs text-yellow-600">En attente de confirmation</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun rendez-vous</h3>
                                <p class="text-gray-500 mb-4">Vous n'avez pas de rendez-vous à venir.</p>
                                <a href="{{ route('consultations') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                                    Prendre rendez-vous
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Actions rapides</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="{{ route('consultations') }}" class="flex flex-col items-center justify-center p-4 bg-emerald-50 rounded-lg hover:bg-emerald-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm font-medium text-gray-900">Prendre rendez-vous</span>
                        </a>
                        <a href="{{ route('shop.products.index') }}" class="flex flex-col items-center justify-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-sm font-medium text-gray-900">Acheter des produits</span>
                        </a>
                        <a href="{{ route('blog.index') }}" class="flex flex-col items-center justify-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            <span class="text-sm font-medium text-gray-900">Consulter le blog</span>
                        </a>
                        <a href="{{ route('profile.show') }}" class="flex flex-col items-center justify-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="text-sm font-medium text-gray-900">Gérer mon profil</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Derniers articles du blog -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Derniers articles du blog</h3>
                        <a href="{{ route('blog.index') }}" class="text-sm text-emerald-600 hover:text-emerald-800">Voir tous les articles</a>
                    </div>
                    
                    @php
                        $recentPosts = \App\Models\BlogPost::where('is_published', true)
                            ->orderBy('published_at', 'desc')
                            ->take(3)
                            ->get();
                    @endphp
                    
                    @if($recentPosts->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($recentPosts as $post)
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <div class="h-40 bg-gray-100">
                                        @if($post->image)
                                            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <div class="text-xs text-gray-500 mb-1">{{ optional($post->category)->name }} • {{ optional($post->published_at)->format('d/m/Y') }}</div>
                                        <h4 class="font-medium text-gray-900 line-clamp-2 mb-2">{{ $post->title }}</h4>
                                        <!-- Correction de l'URL du blog en utilisant le slug du post -->
                                        <a href="{{ route('blog.show', $post->slug) }}" class="text-sm text-emerald-600 hover:text-emerald-800 font-medium">Lire l'article →</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6">
                            <p class="text-gray-500">Aucun article de blog disponible pour le moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>