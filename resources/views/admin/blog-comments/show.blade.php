<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détail du Commentaire') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-6">
                    <a href="{{ route('admin.blog-comments.index') }}" class="text-indigo-600 hover:text-indigo-900">
                        &larr; Retour à la liste
                    </a>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold">{{ $comment->user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $comment->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            @if($comment->is_approved)
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Approuvé
                                </span>
                            @else
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    En attente
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-lg border mb-4">
                        {{ $comment->content }}
                    </div>

                    <div class="mb-4">
                        <h4 class="text-sm font-semibold text-gray-500">Article concerné :</h4>
                        <a href="{{ route('admin.blog.edit', $comment->post) }}" class="text-blue-600 hover:underline">
                            {{ $comment->post->title }}
                        </a>
                    </div>

                    <div class="flex justify-end space-x-2">
                        @if(!$comment->is_approved)
                            <form action="{{ route('admin.blog-comments.approve', $comment) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                                    Approuver
                                </button>
                            </form>
                        @endif
                        
                        <form action="{{ route('admin.blog-comments.destroy', $comment) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>