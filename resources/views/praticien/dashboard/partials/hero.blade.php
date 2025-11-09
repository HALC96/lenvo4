<!-- Hero Section avec Header intégré -->
<div class="relative py-16 md:py-24 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute inset-0">
        <div class="absolute top-0 -left-4 w-96 h-96 bg-emerald-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-teal-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>
    
    <div class="relative container mx-auto px-6 md:px-12">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <div class="inline-flex items-center px-6 py-3 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium text-emerald-200 mb-4">
                    <i data-lucide="stethoscope" class="w-4 h-4 mr-2"></i>
                    Espace Praticien
                </div>
                <h1 class="text-4xl md:text-6xl font-bold mb-4 bg-gradient-to-r from-white to-emerald-200 bg-clip-text text-transparent">
                    Bienvenue, {{ Auth::user()->name }}
                </h1>
                <p class="text-xl text-slate-300 max-w-2xl leading-relaxed">
                    Gérez vos consultations et suivez vos patients avec une interface moderne
                </p>
            </div>
            
            <!-- Date et statut -->
            <div class="flex flex-col items-end gap-4">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-6 py-4 border border-white/20">
                    <div class="flex items-center space-x-3">
                        <i data-lucide="calendar-days" class="w-5 h-5 text-emerald-300"></i>
                        <span class="text-white font-semibold">{{ now()->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center space-x-2 mt-2">
                        <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>
                        <span class="text-emerald-200 text-sm">En ligne</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>