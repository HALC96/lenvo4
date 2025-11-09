<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col space-y-4">
            <a href="{{ route('admin.dashboard') }}" class="text-emerald-600 hover:text-emerald-800">
                ← Retour au tableau de bord
            </a>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Catégories du Blog') }}
                </h2>
                <a href="{{ route('admin.blog-categories.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                    Nouvelle Catégorie
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Barre de recherche et filtres -->
            <div class="mb-6 bg-white p-6 rounded-lg shadow-md">
                <form action="{{ route('admin.blog-categories.index') }}" method="GET" class="space-y-4">
                    <div class="flex flex-col md:flex-row md:items-end gap-4">
                        <!-- Barre de recherche -->
                        <div class="flex-grow">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Rechercher par nom ou description..." class="pl-10 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            </div>
                        </div>

                        <!-- Filtre par nombre d'articles -->
                        <div class="sm:w-1/4">
                            <label for="posts_count" class="block text-sm font-medium text-gray-700 mb-1">Nombre d'articles</label>
                            <select name="posts_count" id="posts_count" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">Tous</option>
                                <option value="0" {{ request('posts_count') === '0' ? 'selected' : '' }}>Sans articles</option>
                                <option value="1-5" {{ request('posts_count') === '1-5' ? 'selected' : '' }}>1 à 5 articles</option>
                                <option value="6-10" {{ request('posts_count') === '6-10' ? 'selected' : '' }}>6 à 10 articles</option>
                                <option value="10+" {{ request('posts_count') === '10+' ? 'selected' : '' }}>Plus de 10 articles</option>
                            </select>
                        </div>

                        <!-- Tri -->
                        <div class="sm:w-1/4">
                            <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Trier par</label>
                            <select name="sort" id="sort" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Nom (A-Z)</option>
                                <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Nom (Z-A)</option>
                                <option value="posts_count" {{ request('sort') === 'posts_count' ? 'selected' : '' }}>Nombre d'articles (croissant)</option>
                                <option value="posts_count_desc" {{ request('sort') === 'posts_count_desc' ? 'selected' : '' }}>Nombre d'articles (décroissant)</option>
                                <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>Date de création (ancienne)</option>
                                <option value="created_at_desc" {{ request('sort') === 'created_at_desc' ? 'selected' : '' }}>Date de création (récente)</option>
                            </select>
                        </div>

                        <!-- Boutons -->
                        <div class="flex gap-2">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md transition">
                                Filtrer
                            </button>
                            <a href="{{ route('admin.blog-categories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition">
                                Réinitialiser
                            </a>
                        </div>
                    </div>

                    <!-- Affichage des filtres actifs -->
                    @if(request('search') || request('posts_count') || request('sort'))
                        <div class="flex items-center mt-2 text-sm text-gray-600">
                            <span class="mr-2">Filtres actifs:</span>
                            <div class="flex flex-wrap gap-2">
                                @if(request('search'))
                                    <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full">
                                        Recherche: "{{ request('search') }}"
                                    </span>
                                @endif
                                
                                @if(request('posts_count'))
                                    <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full">
                                        Articles: 
                                        @if(request('posts_count') === '0')
                                            Sans articles
                                        @elseif(request('posts_count') === '1-5')
                                            1 à 5 articles
                                        @elseif(request('posts_count') === '6-10')
                                            6 à 10 articles
                                        @elseif(request('posts_count') === '10+')
                                            Plus de 10 articles
                                        @endif
                                    </span>
                                @endif
                                
                                @if(request('sort'))
                                    <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full">
                                        Tri: 
                                        @if(request('sort') === 'name')
                                            Nom (A-Z)
                                        @elseif(request('sort') === 'name_desc')
                                            Nom (Z-A)
                                        @elseif(request('sort') === 'posts_count')
                                            Nombre d'articles (croissant)
                                        @elseif(request('sort') === 'posts_count_desc')
                                            Nombre d'articles (décroissant)
                                        @elseif(request('sort') === 'created_at')
                                            Date de création (ancienne)
                                        @elseif(request('sort') === 'created_at_desc')
                                            Date de création (récente)
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </form>
            </div>
            
            <!-- Section des statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Total des catégories -->
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total des catégories</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $categories->total() }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Catégorie avec le plus d'articles -->
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Catégorie la plus utilisée</p>
                            @php
                                $mostUsedCategory = $categories->sortByDesc('posts_count')->first();
                            @endphp
                            @if($mostUsedCategory)
                                <p class="text-xl font-bold text-gray-800">{{ $mostUsedCategory->name }} ({{ $mostUsedCategory->posts_count }})</p>
                            @else
                                <p class="text-xl font-bold text-gray-800">Aucune</p>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Total des articles -->
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total des articles</p>
                            @php
                                $totalPosts = $categories->sum('posts_count');
                            @endphp
                            <p class="text-2xl font-bold text-gray-800">{{ $totalPosts }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des catégories -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nom
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Slug
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Description
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Articles
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($categories as $category)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $category->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $category->slug }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ Str::limit($category->description, 50) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $category->posts_count }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('admin.blog-categories.edit', $category) }}" class="text-indigo-600 hover:text-indigo-900">
                                                Éditer
                                            </a>
                                            <form action="{{ route('admin.blog-categories.destroy', $category) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>