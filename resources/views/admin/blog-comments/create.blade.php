<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Créer un Commentaire') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="mb-6">
                    <a href="{{ route('admin.blog-comments.index') }}" class="text-indigo-600 hover:text-indigo-900">
                        &larr; Retour à la liste
                    </a>
                </div>

                <form action="{{ route('admin.blog-comments.store') }}" method="POST" class="bg-gray-50 p-6 rounded-lg mb-6">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="post_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Article de blog
                        </label>
                        <select 
                            name="post_id" 
                            id="post_id" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            required
                        >
                            <option value="">Sélectionnez un article</option>
                            @foreach($posts as $post)
                                <option value="{{ $post->id }}" {{ old('post_id') == $post->id ? 'selected' : '' }}>
                                    {{ $post->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('post_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Contenu du commentaire
                        </label>
                        <textarea
                            name="content"
                            id="content"
                            rows="5"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            required
                        >{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <div class="flex items-center">
                            <input 
                                type="checkbox" 
                                name="is_approved" 
                                id="is_approved" 
                                value="1" 
                                {{ old('is_approved', true) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            >
                            <label for="is_approved" class="ml-2 block text-sm text-gray-700">
                                Approuver immédiatement
                            </label>
                        </div>
                        @error('is_approved')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600">
                            Créer le commentaire
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>