<div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl border border-white/20 overflow-hidden">
    <div class="p-6 border-b border-slate-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                    <i data-lucide="calendar-days" class="w-5 h-5 text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900">Votre planning</h3>
            </div>
            <a href="{{ route('praticien.planning') }}" class="group text-purple-600 hover:text-purple-700 font-medium transition-colors">
                <span class="flex items-center">
                    <span>Voir tout</span>
                    <i data-lucide="external-link" class="w-4 h-4 ml-1 group-hover:scale-110 transition-transform"></i>
                </span>
            </a>
        </div>
    </div>
    
    <div class="p-6">
        @php
            $startOfWeek = now()->startOfWeek();
            $endOfWeek = now()->endOfWeek();
            $weekAppointments = App\Models\Appointment::where('praticien_id', Auth::id())
                ->where('status', '!=', 'canceled')
                ->whereBetween('date', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
                ->count();
        @endphp
        
        <!-- Vue hebdomadaire -->
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-6 border border-purple-200 mb-6">
            <div class="text-center">
                <h4 class="font-bold text-slate-900 mb-2">Cette semaine</h4>
                <p class="text-sm text-slate-600 mb-3">
                    {{ $startOfWeek->format('d/m') }} - {{ $endOfWeek->format('d/m/Y') }}
                </p>
                <div class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                    {{ $weekAppointments }}
                </div>
                <p class="text-sm text-slate-500">{{ $weekAppointments > 1 ? 'rendez-vous' : 'rendez-vous' }}</p>
            </div>
        </div>

        <!-- Jours avec rendez-vous -->
        @php
            $daysWithAppointments = App\Models\Appointment::where('praticien_id', Auth::id())
                ->where('status', '!=', 'canceled')
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->selectRaw('DATE(date) as day, COUNT(*) as count')
                ->groupBy('day')
                ->orderBy('day')
                ->take(5)
                ->get();
        @endphp

        @if($daysWithAppointments->count() > 0)
            <div>
                <h5 class="font-semibold text-slate-900 mb-4 flex items-center">
                    <i data-lucide="trending-up" class="w-4 h-4 mr-2 text-purple-500"></i>
                    Jours les plus chargés
                </h5>
                <div class="space-y-3">
                    @foreach($daysWithAppointments as $day)
                        <div class="flex items-center justify-between p-3 bg-white rounded-xl border border-slate-200 hover:border-purple-200 transition-colors">
                            <span class="text-sm font-medium text-slate-700">{{ \Carbon\Carbon::parse($day->day)->format('d/m/Y') }}</span>
                            <div class="flex items-center space-x-2">
                                <span class="text-sm font-bold text-purple-600">{{ $day->count }}</span>
                                <span class="text-xs text-slate-500">RDV</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center py-6">
                <i data-lucide="calendar" class="w-12 h-12 text-slate-400 mx-auto mb-3"></i>
                <p class="text-slate-500">Aucun rendez-vous ce mois-ci</p>
            </div>
        @endif
    </div>
</div>