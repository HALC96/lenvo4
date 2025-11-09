<!-- Hero Section avec Header intégré -->
<div class="relative py-16 md:py-24 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute inset-0">
        <div class="absolute top-0 -left-4 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>
    
    <div class="relative container mx-auto px-6 md:px-12">
        <!-- Navigation de retour -->
        <div class="mb-8">
            <a href="{{ route('admin.dashboard') }}" class="group inline-flex items-center text-purple-200 hover:text-white transition-all duration-300">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform"></i>
                Retour au tableau de bord
            </a>
        </div>
        
        <!-- Header principal -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <div class="inline-flex items-center px-6 py-3 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium text-purple-200 mb-4">
                    <i data-lucide="newspaper" class="w-4 h-4 mr-2"></i>
                    Administration
                </div>
                <h1 class="text-4xl md:text-6xl font-bold mb-4 bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                    Gestion du Blog
                </h1>
                <p class="text-xl text-slate-300 max-w-2xl">
                    Créez, modifiez et gérez vos articles de blog avec une interface moderne
                </p>
            </div>
            
            <!-- Actions rapides -->
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.blog.create') }}" class="group bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-600 hover:from-blue-700 hover:via-blue-800 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <span class="flex items-center">
                        <i data-lucide="plus-circle" class="w-5 h-5 mr-2"></i>
                        Nouvel Article
                    </span>
                </a>
                <a href="{{ route('admin.blog-categories.create') }}" class="group bg-gradient-to-r from-emerald-600 via-emerald-700 to-teal-600 hover:from-emerald-700 hover:via-emerald-800 hover:to-teal-700 text-white font-bold py-3 px-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <span class="flex items-center">
                        <i data-lucide="folder-plus" class="w-5 h-5 mr-2"></i>
                        Nouvelle Catégorie
                    </span>
                </a>
                <a href="{{ route('admin.blog-comments.index') }}" class="group bg-gradient-to-r from-purple-600 via-purple-700 to-pink-600 hover:from-purple-700 hover:via-purple-800 hover:to-pink-700 text-white font-bold py-3 px-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <span class="flex items-center">
                        <i data-lucide="message-circle" class="w-5 h-5 mr-2"></i>
                        Commentaires
                    </span>
                </a>
            </div>
        </div>
    </div>
</div>