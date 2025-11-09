<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord Administrateur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Statistiques Utilisateurs -->
                    <div class="bg-emerald-100 p-6 rounded-lg">
                        <h3 class="text-xl font-bold mb-4">Utilisateurs</h3>
                        <p class="text-3xl font-bold text-emerald-600">{{ \App\Models\User::count() }}</p>
                        <div class="mt-2 text-sm text-emerald-800">
                            <p>Praticiens: {{ \App\Models\User::where('role', 'praticien')->count() }}</p>
                            <p>Clients: {{ \App\Models\User::where('role', 'client')->count() }}</p>
                        </div>
                    </div>

                    <!-- Statistiques Boutique -->
                    <div class="bg-blue-100 p-6 rounded-lg">
                        <h3 class="text-xl font-bold mb-4">Boutique</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Product::count() }}</p>
                        <div class="mt-2 text-sm text-blue-800">
                            <p>Catégories: {{ \App\Models\Category::count() }}</p>
                            <p>Produits actifs: {{ \App\Models\Product::where('active', true)->count() }}</p>
                        </div>
                    </div>

                    <!-- Statistiques Commandes -->
                    <div class="bg-purple-100 p-6 rounded-lg">
                        <h3 class="text-xl font-bold mb-4">Commandes</h3>
                        <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Order::count() }}</p>
                        <div class="mt-2 text-sm text-purple-800">
                            <p>En attente: {{ \App\Models\Order::where('status', 'pending')->count() }}</p>
                            <p>Complétées: {{ \App\Models\Order::where('status', 'completed')->count() }}</p>
                        </div>
                    </div>

                    <!-- Statistiques Blog -->
                    <div class="bg-yellow-100 p-6 rounded-lg">
                        <h3 class="text-xl font-bold mb-4">Blog</h3>
                        <p class="text-3xl font-bold text-yellow-600">{{ \App\Models\BlogPost::count() }}</p>
                        <div class="mt-2 text-sm text-yellow-800">
                            <p>Articles publiés: {{ \App\Models\BlogPost::where('is_published', true)->count() }}</p>
                            <p>Commentaires: {{ \App\Models\BlogComment::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="mt-8">
                    <h3 class="text-lg font-bold mb-4">Actions rapides</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="{{ route('admin.users.index') }}" class="bg-emerald-500 text-white p-4 rounded-lg text-center hover:bg-emerald-600">
                            Gérer les utilisateurs
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="bg-blue-500 text-white p-4 rounded-lg text-center hover:bg-blue-600">
                            Gérer les produits
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="bg-yellow-500 text-white p-4 rounded-lg text-center hover:bg-yellow-600">
                            Gérer les catégories
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="bg-purple-500 text-white p-4 rounded-lg text-center hover:bg-purple-600">
                            Voir les commandes
                        </a>
                        <a href="{{ route('admin.blog.index') }}" class="bg-amber-500 text-white p-4 rounded-lg text-center hover:bg-amber-600">
                            Gérer le blog
                        </a>
                    </div>
                </div>

                <!-- Produits en rupture de stock -->
                <div class="mt-8">
                    <h3 class="text-lg font-bold mb-4">Alertes Stock</h3>
                    <div class="bg-red-50 rounded-lg p-4">
                        @php
                            $lowStockProducts = \App\Models\Product::where('stock', '<', 5)->where('active', true)->get();
                        @endphp
                        @if($lowStockProducts->count() > 0)
                            <div class="text-red-700">
                                <p class="font-bold">Produits en stock faible :</p>
                                <ul class="mt-2 list-disc list-inside">
                                    @foreach($lowStockProducts as $product)
                                        <li>{{ $product->name }} ({{ $product->stock }} restants)</li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <p class="text-green-700">Aucun produit en rupture de stock.</p>
                        @endif
                    </div>
                </div>

                <!-- Alertes Blog -->
                <div class="mt-8">
                    <h3 class="text-lg font-bold mb-4">Alertes Blog</h3>
                    <div class="bg-yellow-50 rounded-lg p-4">
                        @php
                            $pendingComments = \App\Models\BlogComment::where('is_approved', false)->count();
                            $draftPosts = \App\Models\BlogPost::where('is_published', false)->count();
                        @endphp
                        @if($pendingComments > 0 || $draftPosts > 0)
                            <div class="text-yellow-700">
                                @if($pendingComments > 0)
                                    <p>{{ $pendingComments }} commentaire(s) en attente d'approbation</p>
                                @endif
                                @if($draftPosts > 0)
                                    <p>{{ $draftPosts }} article(s) en brouillon</p>
                                @endif
                            </div>
                        @else
                            <p class="text-green-700">Aucune alerte pour le blog.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>