@php
    // Récupérer les statistiques depuis la base de données
    $todayAppointments = App\Models\Appointment::where('praticien_id', Auth::id())
        ->whereDate('date', now()->format('Y-m-d'))
        ->where('status', '!=', 'canceled')
        ->count();
    
    $totalAppointments = App\Models\Appointment::where('praticien_id', Auth::id())->count();
    
    $activePatients = App\Models\User::whereIn('id', function($query) {
        $query->select('user_id')
            ->from('appointments')
            ->where('praticien_id', Auth::id())
            ->where('status', '!=', 'canceled')
            ->whereDate('date', '>=', now()->subMonths(3)->format('Y-m-d'));
    })->count();
@endphp

<!-- Section Statistiques Ultra-Modernes -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <!-- Rendez-vous du jour -->
    <div class="group bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl p-8 border border-white/20 hover:shadow-3xl transition-all duration-300 transform hover:scale-105">
        <div class="flex items-center justify-between mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i data-lucide="calendar-check" class="w-8 h-8 text-white"></i>
            </div>
            <div class="text-right">
                <p class="text-slate-600 text-sm font-medium">Aujourd'hui</p>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                    <span class="text-xs text-blue-600 font-medium">Actif</span>
                </div>
            </div>
        </div>
        <div class="space-y-2">
            <h3 class="text-lg font-bold text-slate-900">Rendez-vous du jour</h3>
            <p class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                {{ $todayAppointments }}
            </p>
            <p class="text-sm text-slate-500">{{ $todayAppointments > 1 ? 'consultations programmées' : 'consultation programmée' }}</p>
        </div>
    </div>

    <!-- Total consultations -->
    <div class="group bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl p-8 border border-white/20 hover:shadow-3xl transition-all duration-300 transform hover:scale-105">
        <div class="flex items-center justify-between mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i data-lucide="activity" class="w-8 h-8 text-white"></i>
            </div>
            <div class="text-right">
                <p class="text-slate-600 text-sm font-medium">Total</p>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-emerald-400 rounded-full"></div>
                    <span class="text-xs text-emerald-600 font-medium">Cumulé</span>
                </div>
            </div>
        </div>
        <div class="space-y-2">
            <h3 class="text-lg font-bold text-slate-900">Consultations totales</h3>
            <p class="text-4xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                {{ $totalAppointments }}
            </p>
            <p class="text-sm text-slate-500">depuis le début</p>
        </div>
    </div>

    <!-- Patients actifs -->
    <div class="group bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl p-8 border border-white/20 hover:shadow-3xl transition-all duration-300 transform hover:scale-105">
        <div class="flex items-center justify-between mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i data-lucide="users" class="w-8 h-8 text-white"></i>
            </div>
            <div class="text-right">
                <p class="text-slate-600 text-sm font-medium">3 derniers mois</p>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-purple-400 rounded-full animate-pulse"></div>
                    <span class="text-xs text-purple-600 font-medium">Actifs</span>
                </div>
            </div>
        </div>
        <div class="space-y-2">
            <h3 class="text-lg font-bold text-slate-900">Patients actifs</h3>
            <p class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                {{ $activePatients }}
            </p>
            <p class="text-sm text-slate-500">patients suivis</p>
        </div>
    </div>
</div>