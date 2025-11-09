<!-- Section Filtres et Recherche -->
<div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl border border-white/20 mb-8">
    <div class="p-8">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                <i data-lucide="search" class="w-6 h-6 text-white"></i>
            </div>
            <h2 class="text-2xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                Recherche et Filtres
            </h2>
        </div>
        
        <form action="{{ route('admin.blog.index') }}" method="GET" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-6 gap-6">
                <!-- Barre de recherche -->
                <div class="lg:col-span-2">
                    <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">Rechercher</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="search" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                               placeholder="Titre ou contenu..." 
                               class="w-full pl-12 pr-4 py-3 rounded-2xl border-0 bg-slate-50 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-slate-900 placeholder-slate-400 transition-all duration-300 hover:shadow-xl">
                    </div>
                </div>

                <!-- Filtre par catégorie -->
                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-700 mb-2">Catégorie</label>
                    <div class="relative">
                        <select name="category" id="category" class="w-full rounded-2xl border-0 bg-slate-50 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent py-3 px-4 text-slate-900 transition-all duration-300 hover:shadow-xl appearance-none cursor-pointer">
                            <option value="">Toutes</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Filtre par statut -->
                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">Statut</label>
                    <div class="relative">
                        <select name="status" id="status" class="w-full rounded-2xl border-0 bg-slate-50 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-amber-500 focus:border-transparent py-3 px-4 text-slate-900 transition-all duration-300 hover:shadow-xl appearance-none cursor-pointer">
                            <option value="">Tous</option>
                            <option value="published" @selected(request('status') == 'published')>Publié</option>
                            <option value="draft" @selected(request('status') == 'draft')>Brouillon</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Filtre par commentaires -->
                <div>
                    <label for="has_comments" class="block text-sm font-semibold text-slate-700 mb-2">Commentaires</label>
                    <div class="relative">
                        <select name="has_comments" id="has_comments" class="w-full rounded-2xl border-0 bg-slate-50 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent py-3 px-4 text-slate-900 transition-all duration-300 hover:shadow-xl appearance-none cursor-pointer">
                            <option value="">Tous</option>
                            <option value="1" @selected(request('has_comments') == '1')>Avec</option>
                            <option value="0" @selected(request('has_comments') == '0')>Sans</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Tri -->
                <div>
                    <label for="sort" class="block text-sm font-semibold text-slate-700 mb-2">Trier par</label>
                    <div class="relative">
                        <select name="sort" id="sort" class="w-full rounded-2xl border-0 bg-slate-50 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent py-3 px-4 text-slate-900 transition-all duration-300 hover:shadow-xl appearance-none cursor-pointer">
                            <option value="created_at_desc" {{ request('sort') === 'created_at_desc' ? 'selected' : '' }}>Plus récent</option>
                            <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>Plus ancien</option>
                            <option value="title" {{ request('sort') === 'title' ? 'selected' : '' }}>Titre A-Z</option>
                            <option value="title_desc" {{ request('sort') === 'title_desc' ? 'selected' : '' }}>Titre Z-A</option>
                            <option value="comments_count_desc" {{ request('sort') === 'comments_count_desc' ? 'selected' : '' }}>Plus commenté</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="flex flex-wrap gap-3 justify-between items-center pt-6 border-t border-slate-200">
                <div class="flex gap-3">
                    <button type="submit" class="group bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-600 hover:from-indigo-700 hover:via-indigo-800 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                        <span class="flex items-center">
                            <i data-lucide="filter" class="w-4 h-4 mr-2"></i>
                            Filtrer
                        </span>
                    </button>
                    <a href="{{ route('admin.blog.index') }}" class="group bg-gradient-to-r from-slate-500 to-slate-600 hover:from-slate-600 hover:to-slate-700 text-white font-bold py-3 px-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                        <span class="flex items-center">
                            <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                            Réinitialiser
                        </span>
                    </a>
                </div>
                
                <!-- Filtres actifs -->
                @if(request('search') || request('category') || request('status') || request('has_comments') || request('sort'))
                    <div class="flex items-center text-sm text-slate-600">
                        <i data-lucide="info" class="w-4 h-4 mr-2"></i>
                        <span class="mr-2">Filtres actifs:</span>
                        <div class="flex flex-wrap gap-2">
                            @if(request('search'))
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full font-medium">
                                    "{{ request('search') }}"
                                </span>
                            @endif
                            @if(request('category'))
                                <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-medium">
                                    {{ $categories->find(request('category'))->name ?? '' }}
                                </span>
                            @endif
                            @if(request('status'))
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full font-medium">
                                    {{ request('status') === 'published' ? 'Publié' : 'Brouillon' }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>