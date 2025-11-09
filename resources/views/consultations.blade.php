<x-app-layout>
    <!-- Hero Section avec gradient moderne -->
    <div class="relative py-24 md:py-32 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0">
            <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>
        
        <div class="relative container mx-auto px-6 md:px-12">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium text-purple-200 mb-6">
                    <i data-lucide="calendar-check" class="w-4 h-4 mr-2"></i>
                    Prise de rendez-vous en ligne
                </div>
                <h1 class="text-4xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                    Consultations avec nos praticiens
                </h1>
                <p class="text-xl md:text-2xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                    Réservez votre consultation personnalisée avec l'un de nos praticiens experts, disponible 24h/24
                </p>
            </div>
        </div>
    </div>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <div class="container mx-auto px-6 md:px-12 py-16">
            <!-- Messages de feedback avec design moderne -->
            @if(session('success'))
                <div class="mb-8 transform animate-slideInDown">
                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white p-6 rounded-2xl shadow-lg border border-emerald-200">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i data-lucide="check-circle" class="w-6 h-6"></i>
                            </div>
                            <div class="ml-3">
                                <p class="font-medium">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 transform animate-slideInDown">
                    <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-2xl shadow-lg border border-red-200">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i data-lucide="alert-circle" class="w-6 h-6"></i>
                            </div>
                            <div class="ml-3">
                                <p class="font-medium">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Section de sélection du praticien -->
            <div class="mb-12">
                <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-4">
                            <i data-lucide="user-search" class="w-6 h-6 text-white"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                            Sélectionnez votre praticien
                        </h2>
                    </div>
                    
                    <form action="{{ route('consultations') }}" method="GET" class="space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-end">
                            <div class="lg:col-span-3">
                                <label for="praticien" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Choisissez un praticien expert
                                </label>
                                <div class="relative">
                                    <select name="praticien" id="praticien" class="block w-full rounded-2xl border-0 bg-white/80 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent py-4 px-6 text-slate-900 placeholder-slate-400 transition-all duration-300 hover:shadow-xl">
                                        <option value="">Tous nos praticiens disponibles</option>
                                        @foreach($praticiens as $praticien)
                                            <option value="{{ $praticien->id }}" {{ $selectedPraticienId == $praticien->id ? 'selected' : '' }}>
                                                {{ $praticien->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6 pointer-events-none">
                                        <i data-lucide="chevron-down" class="w-5 h-5 text-slate-400"></i>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="group relative bg-gradient-to-r from-purple-600 via-purple-700 to-pink-600 hover:from-purple-700 hover:via-purple-800 hover:to-pink-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                                <span class="relative z-10 flex items-center justify-center">
                                    <i data-lucide="calendar-days" class="w-5 h-5 mr-2"></i>
                                    Voir les créneaux
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Section des créneaux disponibles -->
            @if($selectedPraticienId)
                <div class="mb-12">
                    <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl p-8 border border-white/20">
                        <div class="flex items-center mb-8">
                            <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mr-4">
                                <i data-lucide="clock" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                                Créneaux disponibles
                            </h2>
                        </div>
                        
                        @if(count($availableSlots) > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @php
                                    $slotsByDate = collect($availableSlots)->groupBy('date');
                                @endphp
                                
                                @foreach($slotsByDate as $date => $slots)
                                    <div class="group bg-gradient-to-br from-white to-slate-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-200 hover:border-purple-200">
                                        <div class="flex items-center mb-4">
                                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center mr-3">
                                                <i data-lucide="calendar" class="w-5 h-5 text-white"></i>
                                            </div>
                                            <h3 class="text-lg font-bold text-slate-800">
                                                {{ \Carbon\Carbon::parse($date)->locale('fr')->translatedFormat('l j F Y') }}
                                            </h3>
                                        </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            @foreach($slots as $slot)
                                                <form action="{{ route('consultations.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="praticien_id" value="{{ $slot['praticien_id'] }}">
                                                    <input type="hidden" name="date" value="{{ $slot['date'] }}">
                                                    <input type="hidden" name="time" value="{{ $slot['time'] }}">
                                                    <button type="submit" class="group w-full bg-gradient-to-r from-emerald-100 to-teal-100 hover:from-emerald-200 hover:to-teal-200 text-emerald-800 font-semibold py-3 px-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg border border-emerald-200 hover:border-emerald-300">
                                                        <div class="flex items-center justify-center">
                                                            <i data-lucide="clock" class="w-4 h-4 mr-2 opacity-70"></i>
                                                            {{ $slot['time'] }}
                                                        </div>
                                                    </button>
                                                </form>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-16">
                                <div class="w-24 h-24 bg-gradient-to-r from-slate-200 to-slate-300 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i data-lucide="calendar-x" class="w-12 h-12 text-slate-500"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-slate-900 mb-4">Aucun créneau disponible</h3>
                                <p class="text-slate-600 max-w-md mx-auto leading-relaxed">
                                    Ce praticien n'a pas de créneaux disponibles actuellement. Sélectionnez un autre praticien ou revenez plus tard.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="mb-12">
                    <div class="bg-gradient-to-br from-purple-50 via-white to-pink-50 rounded-3xl p-12 text-center border border-purple-100 shadow-xl">
                        <div class="w-24 h-24 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="user-plus" class="w-12 h-12 text-white"></i>
                        </div>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-900 mb-4">
                            Commencez votre réservation
                        </h3>
                        <p class="text-slate-600 mb-8 max-w-md mx-auto text-lg">
                            Sélectionnez un praticien dans la liste ci-dessus pour découvrir ses disponibilités et réserver votre consultation.
                        </p>
                        <div class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full text-purple-700 font-medium">
                            <i data-lucide="arrow-up" class="w-4 h-4 mr-2"></i>
                            Choisissez votre praticien
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Section des praticiens avec design ultra-moderne -->
            <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl p-8 border border-white/20">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                        <i data-lucide="users" class="w-6 h-6 text-white"></i>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                        Notre équipe d'experts
                    </h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($praticiens as $praticien)
                    <div class="group bg-gradient-to-br from-white to-slate-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-200 hover:border-purple-200 transform hover:scale-105">
                        <div class="h-56 relative overflow-hidden">
                            @if(isset($praticien->profile_photo_url))
                                <img src="{{ $praticien->profile_photo_url }}" alt="{{ $praticien->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-200 via-slate-300 to-slate-200 flex items-center justify-center">
                                    <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                                        <i data-lucide="user" class="w-10 h-10 text-white"></i>
                                    </div>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-purple-600 transition-colors duration-300">
                                {{ $praticien->name }}
                            </h3>
                            <div class="flex items-center mb-4">
                                <i data-lucide="award" class="w-4 h-4 text-emerald-500 mr-2"></i>
                                <p class="text-slate-600 font-medium">Praticien certifié</p>
                            </div>
                            
                            <div class="space-y-3">
                                <div class="flex items-center text-sm text-slate-500">
                                    <i data-lucide="clock" class="w-4 h-4 mr-2"></i>
                                    Disponible 7j/7
                                </div>
                                <div class="flex items-center text-sm text-slate-500">
                                    <i data-lucide="star" class="w-4 h-4 mr-2 text-yellow-400"></i>
                                    Expert certifié
                                </div>
                            </div>
                            
                            <div class="mt-6">
                                <a href="{{ route('consultations', ['praticien' => $praticien->id]) }}" class="group block w-full bg-gradient-to-r from-purple-600 via-purple-700 to-pink-600 hover:from-purple-700 hover:via-purple-800 hover:to-pink-700 text-white text-center font-bold py-3 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                    <span class="flex items-center justify-center">
                                        <i data-lucide="calendar-plus" class="w-4 h-4 mr-2"></i>
                                        Réserver maintenant
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Styles CSS personnalisés -->
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translate3d(0, -100%, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }
        .animate-slideInDown {
            animation: slideInDown 0.5s ease-out;
        }
    </style>

    <script>
        // Initialiser les icônes Lucide
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</x-app-layout>