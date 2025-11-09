<!-- Liste des articles -->
<div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl border border-white/20 overflow-hidden">
    <div class="p-8">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-r from-slate-600 to-slate-700 rounded-xl flex items-center justify-center mr-4">
                    <i data-lucide="list" class="w-6 h-6 text-white"></i>
                </div>
                <h2 class="text-2xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                    Articles ({{ $posts->total() }})
                </h2>
            </div>
        </div>

        @if(count($posts) > 0)
            <div class="space-y-4">
                @foreach($posts as $post)
                    <div class="article-card group bg-gradient-to-br from-white to-slate-50 rounded-2xl p-6 border border-slate-200 hover:border-purple-200 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-[1.02]">
                        <div class="flex items-center justify-between">
                            <!-- Contenu de l'article -->
                            <div class="flex items-center space-x-6 flex-grow">
                                <!-- Image -->
                                <div class="flex-shrink-0">
                                    @if($post->image)
                                        <div class="w-16 h-16 rounded-xl overflow-hidden shadow-md">
                                            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" 
                                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                        </div>
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-slate-200 to-slate-300 rounded-xl flex items-center justify-center">
                                            <i data-lucide="image" class="w-6 h-6 text-slate-500"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Informations -->
                                <div class="flex-grow min-w-0">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h3 class="text-lg font-bold text-slate-900 truncate">{{ $post->title }}</h3>
                                        <span class="px-3 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800 font-medium">
                                            {{ $post->category->name }}
                                        </span>
                                    </div>
                                    <div class="flex items-center space-x-4 text-sm text-slate-600">
                                        <span class="flex items-center">
                                            <i data-lucide="user" class="w-4 h-4 mr-1"></i>
                                            {{ $post->user->name }}
                                        </span>
                                        <span class="flex items-center">
                                            <i data-lucide="calendar" class="w-4 h-4 mr-1"></i>
                                            {{ $post->published_at ? $post->published_at->format('d/m/Y') : 'Non publié' }}
                                        </span>
                                        @if(isset($post->comments_count))
                                            <a href="{{ route('admin.blog-comments.index', ['post' => $post->id]) }}" 
                                               class="flex items-center hover:text-purple-600 transition-colors">
                                                <i data-lucide="message-circle" class="w-4 h-4 mr-1"></i>
                                                {{ $post->comments_count }} commentaire{{ $post->comments_count > 1 ? 's' : '' }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Statut et Actions -->
                            <div class="flex items-center space-x-4">
                                <!-- Statut -->
                                @if($post->is_published)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-800">
                                        <i data-lucide="check-circle" class="w-3 h-3 mr-1"></i>
                                        Publié
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-amber-100 text-amber-800">
                                        <i data-lucide="edit" class="w-3 h-3 mr-1"></i>
                                        Brouillon
                                    </span>
                                @endif

                                <!-- Actions -->
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.blog.edit', $post) }}" 
                                       class="group p-2 text-indigo-600 hover:text-indigo-700 hover:bg-indigo-50 rounded-lg transition-all duration-300">
                                        <i data-lucide="edit-2" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                    </a>
                                    <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="group p-2 text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-all duration-300"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                                            <i data-lucide="trash-2" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gradient-to-r from-slate-200 to-slate-300 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="file-text" class="w-12 h-12 text-slate-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-4">Aucun article trouvé</h3>
                <p class="text-slate-600 mb-8 max-w-md mx-auto">
                    Commencez par créer votre premier article de blog
                </p>
                <a href="{{ route('admin.blog.create') }}" 
                   class="inline-flex items-center bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-600 hover:from-blue-700 hover:via-blue-800 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <i data-lucide="plus-circle" class="w-5 h-5 mr-2"></i>
                    Créer un article
                </a>
            </div>
        @endif

        <!-- Pagination -->
        @if($posts->hasPages())
            <div class="mt-8 pt-6 border-t border-slate-200">
                <div class="flex justify-center">
                    {{ $posts->links() }}
                </div>
            </div>
        @endif
    </div>
</div>