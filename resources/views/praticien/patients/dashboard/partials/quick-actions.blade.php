<!-- Actions rapides ultra-modernes -->
<div class="mt-12">
    <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl border border-white/20 overflow-hidden">
        <div class="p-8 border-b border-slate-200">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center">
                    <i data-lucide="zap" class="w-6 h-6 text-white"></i>
                </div>
                <h3 class="text-2xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                    Actions rapides
                </h3>
            </div>
        </div>
        
        <div class="p-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Gérer rendez-vous -->
                <a href="{{ route('praticien.appointments.index') }}" class="group bg-gradient-to-br from-emerald-50 to-teal-50 hover:from-emerald-100 hover:to-teal-100 p-6 rounded-2xl text-center transition-all duration-300 transform hover:scale-105 border border-emerald-200 hover:border-emerald-300 shadow-lg hover:shadow-xl">
                    <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="calendar-check" class="w-7 h-7 text-white"></i>
                    </div>
                    <h4 class="font-bold text-emerald-800 mb-2">Rendez-vous</h4>
                    <p class="text-sm text-emerald-600">Gérer votre planning</p>
                </a>

                <!-- Patients -->
                <a href="{{ route('praticien.patients.index') }}" class="group bg-gradient-to-br from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 p-6 rounded-2xl text-center transition-all duration-300 transform hover:scale-105 border border-blue-200 hover:border-blue-300 shadow-lg hover:shadow-xl">
                    <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="users" class="w-7 h-7 text-white"></i>
                    </div>
                    <h4 class="font-bold text-blue-800 mb-2">Mes patients</h4>
                    <p class="text-sm text-blue-600">Liste de vos patients</p>
                </a>

                <!-- Notes -->
                <a href="{{ route('praticien.notes.index') }}" class="group bg-gradient-to-br from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 p-6 rounded-2xl text-center transition-all duration-300 transform hover:scale-105 border border-purple-200 hover:border-purple-300 shadow-lg hover:shadow-xl">
                    <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="file-text" class="w-7 h-7 text-white"></i>
                    </div>
                    <h4 class="font-bold text-purple-800 mb-2">Notes</h4>
                    <p class="text-sm text-purple-600">Notes de consultation</p>
                </a>