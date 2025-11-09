<div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl border border-white/20 overflow-hidden">
    <div class="p-8 border-b border-slate-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center">
                    <i data-lucide="clock" class="w-6 h-6 text-white"></i>
                </div>
                <h3 class="text-2xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                    Prochains rendez-vous
                </h3>
            </div>
            <a href="{{ route('praticien.appointments.index') }}" class="group inline-flex items-center text-blue-600 hover:text-blue-700 font-medium transition-colors">
                <span>Voir tous</span>
                <i data-lucide="arrow-right" class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>
    
    <div class="p-8">
        @php
            $upcomingAppointments = App\Models\Appointment::with('user')
                ->where('praticien_id', Auth::id())
                ->where('status', '!=', 'canceled')
                ->whereDate('date', '>=', now()->format('Y-m-d'))
                ->orderBy('date')
                ->orderBy('time')
                ->take(5)
                ->get();
            
            $statusConfig = [
                'pending' => ['color' => 'amber', 'label' => 'En attente', 'icon' => 'clock'],
                'confirmed' => ['color' => 'emerald', 'label' => 'Confirmé', 'icon' => 'check-circle'],
                'completed' => ['color' => 'blue', 'label' => 'Terminé', 'icon' => 'check-circle-2'],
                'canceled' => ['color' => 'red', 'label' => 'Annulé', 'icon' => 'x-circle'],
            ];
        @endphp

        @forelse($upcomingAppointments as $index => $appointment)
            @php
                $config = $statusConfig[$appointment->status] ?? ['color' => 'gray', 'label' => 'Inconnu', 'icon' => 'help-circle'];
                $isToday = \Carbon\Carbon::parse($appointment->date)->isToday();
                $dateFormatted = $isToday ? 'Aujourd\'hui' : 
                    (\Carbon\Carbon::parse($appointment->date)->isTomorrow() ? 'Demain' : 
                    \Carbon\Carbon::parse($appointment->date)->format('d/m/Y'));
            @endphp
            
            <div class="appointment-card group bg-gradient-to-br from-white to-slate-50 rounded-2xl p-6 border border-slate-200 hover:border-{{ $config['color'] }}-200 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-[1.02] {{ $index > 0 ? 'mt-4' : '' }}" style="animation-delay: {{ $index * 0.1 }}s">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <!-- Avatar patient -->
                        <div class="w-14 h-14 bg-gradient-to-r from-{{ $config['color'] }}-100 to-{{ $config['color'] }}-200 rounded-xl flex items-center justify-center">
                            <span class="text-{{ $config['color'] }}-700 font-bold text-lg">
                                {{ strtoupper(substr($appointment->user->name, 0, 1)) }}
                            </span>
                        </div>
                        
                        <!-- Informations patient -->
                        <div class="flex-grow">
                            <h4 class="text-lg font-bold text-slate-900 mb-1">{{ $appointment->user->name }}</h4>
                            <div class="flex items-center space-x-4 text-sm text-slate-600">
                                <span class="flex items-center">
                                    <i data-lucide="calendar" class="w-4 h-4 mr-1"></i>
                                    {{ $dateFormatted }}
                                </span>
                                <span class="flex items-center">
                                    <i data-lucide="clock" class="w-4 h-4 mr-1"></i>
                                    {{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }}
                                </span>
                            </div>
                            <div class="mt-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-800 border border-{{ $config['color'] }}-200">
                                    <i data-lucide="{{ $config['icon'] }}" class="w-3 h-3 mr-1"></i>
                                    {{ $config['label'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('praticien.appointments.show', $appointment) }}" class="group p-3 text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-xl transition-all duration-300 transform hover:scale-110">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </a>
                        @if($isToday)
                            <div class="w-3 h-3 bg-blue-400 rounded-full animate-pulse"></div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gradient-to-r from-slate-200 to-slate-300 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="calendar-x" class="w-10 h-10 text-slate-500"></i>
                </div>
                <h4 class="text-xl font-bold text-slate-900 mb-2">Aucun rendez-vous à venir</h4>
                <p class="text-slate-600 mb-6">Votre planning est libre pour les prochains jours</p>
                <a href="{{ route('praticien.appointments.index') }}" class="inline-flex items-center bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-bold py-3 px-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i data-lucide="calendar-plus" class="w-4 h-4 mr-2"></i>
                    Voir tous les rendez-vous
                </a>
            </div>
        @endforelse
    </div>
</div>