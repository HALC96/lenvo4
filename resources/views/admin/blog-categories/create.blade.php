<x-app-layout>
   <x-slot name="header">
       <div class="flex flex-col space-y-4">
           <a href="{{ route('admin.dashboard') }}" class="text-emerald-600 hover:text-emerald-800">
               ← Retour au tableau de bord
           </a>
           <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               {{ __('Nouvelle Catégorie') }}
           </h2>
       </div>
   </x-slot>

   <div class="py-12">
       <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
           <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
               <form action="{{ route('admin.blog-categories.store') }}" method="POST">
                   @csrf

                   <!-- Nom -->
                   <div class="mb-4">
                       <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                       <input type="text" name="name" id="name" 
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                              value="{{ old('name') }}" required>
                       @error('name')
                           <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                       @enderror
                   </div>

                   <!-- Description -->
                   <div class="mb-4">
                       <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                       <textarea name="description" id="description" rows="3" 
                                 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                       @error('description')
                           <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                       @enderror
                   </div>

                   <!-- Boutons -->
                   <div class="flex justify-end space-x-2">
                       <a href="{{ route('admin.blog-categories.index') }}" 
                          class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                           Annuler
                       </a>
                       <button type="submit" 
                               class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                           Créer
                       </button>
                   </div>
               </form>
           </div>
       </div>
   </div>
</x-app-layout>