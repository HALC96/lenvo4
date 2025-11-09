<!-- Section Statistiques -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <!-- Total des articles -->
    <div class="group bg-white/80 backdrop-blur-sm shadow-2xl rounded-2xl p-6 border border-white/20 hover:shadow-3xl transition-all duration-300 transform hover:scale-105">
        <div class="flex items-center">
            <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i data-lucide="file-text" class="w-7 h-7 text-white"></i>
            </div>
            <div>
                <p class="text-slate-600 text-sm font-medium">Total des articles</p>
                <p class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                    {{ $posts->total() }}
                </p>
            </div>
        </div>
    </div>
    
    <!-- Articles publiés -->
    <div class="group bg-white/80 backdrop-blur-sm shadow-2xl rounded-2xl p-6 border border-white/20 hover:shadow-3xl transition-all duration-300 transform hover:scale-105">
        <div class="flex items-center">
            <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i data-lucide="check-circle" class="w-7 h-7 text-white"></i>
            </div>
            <div>
                <p class="text-slate-600 text-sm font-medium">Articles publiés</p>
                <p class="text-3xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                    {{ $publishedCount ?? 0 }}
                </p>
            </div>
        </div>
    </div>
    
    <!-- Articles en brouillon -->
    <div class="group bg-white/80 backdrop-blur-sm shadow-2xl rounded-2xl p-6 border border-white/20 hover:shadow-3xl transition-all duration-300 transform hover:scale-105">
        <div class="flex items-center">
            <div class="w-14 h-14 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i data-lucide="edit" class="w-7 h-7 text-white"></i>
            </div>
            <div>
                <p class="text-slate-600 text-sm font-medium">Articles en brouillon</p>
                <p class="text-3xl font-bold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">
                    {{ $draftCount ?? 0 }}
                </p>
            </div>
        </div>
    </div>
    
    <!-- Total des commentaires -->
    <div class="group bg-white/80 backdrop-blur-sm shadow-2xl rounded-2xl p-6 border border-white/20 hover:shadow-3xl transition-all duration-300 transform hover:scale-105">
        <div class="flex items-center">
            <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i data-lucide="message-square" class="w-7 h-7 text-white"></i>
            </div>
            <div>
                <p class="text-slate-600 text-sm font-medium">Total commentaires</p>
                <div class="flex items-center space-x-3">
                    <p class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                        {{ $totalComments ?? 0 }}
                    </p>
                    <a href="{{ route('admin.blog-comments.index') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        Voir →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>