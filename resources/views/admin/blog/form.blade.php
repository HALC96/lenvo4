<x-app-layout>
    <!-- Hero Section avec Header intégré -->
    <div class="relative py-16 md:py-24 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0">
            <div class="absolute top-0 -left-4 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>
        
        <div class="relative container mx-auto px-6 md:px-12">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-flex items-center px-6 py-3 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium text-purple-200 mb-6">
                    <i data-lucide="{{ isset($post) ? 'edit' : 'plus-circle' }}" class="w-4 h-4 mr-2"></i>
                    {{ isset($post) ? 'Mode édition' : 'Création d\'article' }}
                </div>
                <h1 class="text-4xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                    {{ isset($post) ? 'Modifier l\'article' : 'Nouvel article' }}
                </h1>
                <p class="text-xl md:text-2xl text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    {{ isset($post) ? 'Apportez vos modifications et republiez votre contenu' : 'Créez un nouveau contenu pour votre blog' }}
                </p>
            </div>
        </div>
    </div>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <div class="container mx-auto px-6 md:px-12 py-16">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl overflow-hidden border border-white/20">
                    <div class="p-8 md:p-12">
                        <form action="{{ isset($post) ? route('admin.blog.update', $post->id) : route('admin.blog.store') }}" 
                              method="POST" 
                              enctype="multipart/form-data"
                              class="space-y-8">
                            @csrf
                            @if(isset($post))
                                @method('PUT')
                            @endif

                            <!-- Titre -->
                            <div class="space-y-3">
                                <label for="title" class="block text-lg font-bold text-slate-900">
                                    <i data-lucide="type" class="w-5 h-5 inline mr-2 text-blue-500"></i>
                                    Titre de l'article
                                </label>
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       class="w-full rounded-2xl border-0 bg-slate-50 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent py-4 px-6 text-slate-900 placeholder-slate-400 text-lg transition-all duration-300 hover:shadow-xl"
                                       placeholder="Saisissez un titre accrocheur..."
                                       value="{{ old('title', $post->title ?? '') }}" 
                                       required>
                                @error('title')
                                    <div class="flex items-center mt-2 text-red-600">
                                        <i data-lucide="alert-circle" class="w-4 h-4 mr-1"></i>
                                        <p class="text-sm">{{ $message }}</p>
                                    </div>
                                @enderror
                            </div>

                            <!-- Catégorie -->
                            <div class="space-y-3">
                                <label for="blog_category_id" class="block text-lg font-bold text-slate-900">
                                    <i data-lucide="folder" class="w-5 h-5 inline mr-2 text-emerald-500"></i>
                                    Catégorie
                                </label>
                                <div class="relative">
                                    <select name="blog_category_id" 
                                            id="blog_category_id" 
                                            class="w-full rounded-2xl border-0 bg-slate-50 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent py-4 px-6 text-slate-900 text-lg transition-all duration-300 hover:shadow-xl appearance-none cursor-pointer"
                                            required>
                                        <option value="">Sélectionner une catégorie...</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" 
                                                    @selected(old('blog_category_id', $post->blog_category_id ?? '') == $category->id)>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6 pointer-events-none">
                                        <i data-lucide="chevron-down" class="w-5 h-5 text-slate-400"></i>
                                    </div>
                                </div>
                                @error('blog_category_id')
                                    <div class="flex items-center mt-2 text-red-600">
                                        <i data-lucide="alert-circle" class="w-4 h-4 mr-1"></i>
                                        <p class="text-sm">{{ $message }}</p>
                                    </div>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div class="space-y-3">
                                <label for="image" class="block text-lg font-bold text-slate-900">
                                    <i data-lucide="image" class="w-5 h-5 inline mr-2 text-purple-500"></i>
                                    Image de l'article
                                </label>
                                
                                <div class="relative">
                                    <input type="file" 
                                           name="image" 
                                           id="image" 
                                           class="hidden"
                                           accept="image/*"
                                           onchange="previewImage(this)">
                                    
                                    <div onclick="document.getElementById('image').click()" 
                                         class="group cursor-pointer border-2 border-dashed border-slate-300 hover:border-purple-400 rounded-2xl p-8 text-center transition-all duration-300 hover:bg-purple-50">
                                        <div id="image-preview" class="space-y-4">
                                            @if(isset($post) && $post->image)
                                                <div class="flex justify-center">
                                                    <img src="{{ Storage::url($post->image) }}" 
                                                         alt="Image actuelle" 
                                                         class="max-w-xs h-48 object-cover rounded-xl shadow-lg">
                                                </div>
                                                <p class="text-slate-600 text-sm">Cliquez pour changer l'image</p>
                                            @else
                                                <div class="w-16 h-16 bg-gradient-to-r from-purple-100 to-pink-100 rounded-xl flex items-center justify-center mx-auto">
                                                    <i data-lucide="upload" class="w-8 h-8 text-purple-500"></i>
                                                </div>
                                                <div>
                                                    <p class="text-slate-900 font-semibold">Cliquez pour télécharger une image</p>
                                                    <p class="text-slate-500 text-sm">PNG, JPG, GIF jusqu'à 10MB</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                @error('image')
                                    <div class="flex items-center mt-2 text-red-600">
                                        <i data-lucide="alert-circle" class="w-4 h-4 mr-1"></i>
                                        <p class="text-sm">{{ $message }}</p>
                                    </div>
                                @enderror
                            </div>

                            <!-- Contenu -->
                            <div class="space-y-3">
                                <label for="content" class="block text-lg font-bold text-slate-900">
                                    <i data-lucide="file-text" class="w-5 h-5 inline mr-2 text-indigo-500"></i>
                                    Contenu de l'article
                                </label>
                                <div class="relative">
                                    <textarea name="content" 
                                              id="content" 
                                              rows="12" 
                                              class="w-full rounded-2xl border-0 bg-slate-50 shadow-lg ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-4 px-6 text-slate-900 placeholder-slate-400 text-lg transition-all duration-300 hover:shadow-xl resize-none"
                                              placeholder="Rédigez votre contenu ici... Vous pouvez utiliser du HTML pour la mise en forme."
                                              required>{{ old('content', $post->content ?? '') }}</textarea>
                                    <div class="absolute bottom-4 right-4 text-xs text-slate-400 bg-white px-2 py-1 rounded-lg">
                                        <i data-lucide="code" class="w-3 h-3 inline mr-1"></i>
                                        HTML supporté
                                    </div>
                                </div>
                                @error('content')
                                    <div class="flex items-center mt-2 text-red-600">
                                        <i data-lucide="alert-circle" class="w-4 h-4 mr-1"></i>
                                        <p class="text-sm">{{ $message }}</p>
                                    </div>
                                @enderror
                            </div>

                            <!-- Aperçu en temps réel (optionnel) -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <label class="block text-lg font-bold text-slate-900">
                                        <i data-lucide="eye" class="w-5 h-5 inline mr-2 text-teal-500"></i>
                                        Aperçu en temps réel
                                    </label>
                                    <button type="button" onclick="togglePreview()" class="text-sm text-teal-600 hover:text-teal-700 font-medium">
                                        <span id="preview-toggle">Afficher l'aperçu</span>
                                    </button>
                                </div>
                                <div id="content-preview" class="hidden bg-gradient-to-br from-slate-50 to-white rounded-2xl p-6 border border-slate-200 shadow-inner">
                                    <div class="prose prose-slate max-w-none">
                                        <p class="text-slate-500 italic">L'aperçu s'affichera ici...</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Boutons d'action -->
                            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-slate-200">
                                <a href="{{ route('admin.blog.index') }}" 
                                   class="group flex-1 bg-gradient-to-r from-slate-500 to-slate-600 hover:from-slate-600 hover:to-slate-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 text-center">
                                    <span class="flex items-center justify-center">
                                        <i data-lucide="arrow-left" class="w-5 h-5 mr-2"></i>
                                        Annuler
                                    </span>
                                </a>
                                <button type="submit" 
                                        class="group flex-1 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-600 hover:from-blue-700 hover:via-blue-800 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 relative overflow-hidden">
                                    <span class="relative z-10 flex items-center justify-center text-lg">
                                        <i data-lucide="{{ isset($post) ? 'save' : 'plus-circle' }}" class="w-5 h-5 mr-2"></i>
                                        {{ isset($post) ? 'Mettre à jour' : 'Créer l\'article' }}
                                    </span>
                                    <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Conseils d'écriture -->
                <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-200">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i data-lucide="lightbulb" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">Conseils pour un article réussi</h3>
                            <ul class="text-slate-700 space-y-1 text-sm">
                                <li>• Utilisez un titre accrocheur et descriptif</li>
                                <li>• Choisissez une image de qualité en rapport avec le contenu</li>
                                <li>• Structurez votre texte avec des paragraphes courts</li>
                                <li>• Vous pouvez utiliser des balises HTML pour la mise en forme</li>
                            </ul>
                        </div>
                    </div>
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
        .prose {
            max-width: none;
        }
        .prose p {
            margin-bottom: 1em;
        }
        .prose h1, .prose h2, .prose h3 {
            margin-top: 1.5em;
            margin-bottom: 0.5em;
        }
    </style>

    <!-- JavaScript -->
    <script>
        // Initialiser les icônes Lucide
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });

        // Prévisualisation d'image
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = `
                        <div class="flex justify-center">
                            <img src="${e.target.result}" 
                                 alt="Aperçu" 
                                 class="max-w-xs h-48 object-cover rounded-xl shadow-lg">
                        </div>
                        <p class="text-slate-600 text-sm">Cliquez pour changer l'image</p>
                    `;
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Aperçu en temps réel du contenu
        function togglePreview() {
            const preview = document.getElementById('content-preview');
            const toggle = document.getElementById('preview-toggle');
            const content = document.getElementById('content').value;
            
            if (preview.classList.contains('hidden')) {
                preview.classList.remove('hidden');
                toggle.textContent = 'Masquer l\'aperçu';
                updatePreview();
            } else {
                preview.classList.add('hidden');
                toggle.textContent = 'Afficher l\'aperçu';
            }
        }

        function updatePreview() {
            const content = document.getElementById('content').value;
            const preview = document.getElementById('content-preview');
            
            if (!preview.classList.contains('hidden')) {
                const previewContent = preview.querySelector('.prose');
                if (content.trim()) {
                    previewContent.innerHTML = content.replace(/\n/g, '<br>');
                } else {
                    previewContent.innerHTML = '<p class="text-slate-500 italic">L\'aperçu s\'affichera ici...</p>';
                }
            }
        }

        // Mise à jour de l'aperçu en temps réel
        document.getElementById('content').addEventListener('input', updatePreview);

        // Auto-resize du textarea
        function autoResize(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = Math.min(textarea.scrollHeight, 400) + 'px';
        }

        document.getElementById('content').addEventListener('input', function() {
            autoResize(this);
        });
    </script>
</x-app-layout>