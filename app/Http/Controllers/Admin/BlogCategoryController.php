<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogCategory::withCount('posts');
        
        // Recherche par nom ou description
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        
        // Filtre par nombre d'articles
        if ($request->has('posts_count') && $request->posts_count != '') {
            if ($request->posts_count === '0') {
                $query->having('posts_count', 0);
            } elseif ($request->posts_count === '1-5') {
                $query->having('posts_count', '>=', 1)
                      ->having('posts_count', '<=', 5);
            } elseif ($request->posts_count === '6-10') {
                $query->having('posts_count', '>=', 6)
                      ->having('posts_count', '<=', 10);
            } elseif ($request->posts_count === '10+') {
                $query->having('posts_count', '>', 10);
            }
        }
        
        // Tri
        if ($request->has('sort') && $request->sort != '') {
            switch ($request->sort) {
                case 'name':
                    $query->orderBy('name');
                    break;
                case 'name_desc':
                    $query->orderByDesc('name');
                    break;
                case 'posts_count':
                    $query->orderBy('posts_count');
                    break;
                case 'posts_count_desc':
                    $query->orderByDesc('posts_count');
                    break;
                case 'created_at':
                    $query->orderBy('created_at');
                    break;
                case 'created_at_desc':
                    $query->orderByDesc('created_at');
                    break;
                default:
                    $query->orderBy('name');
            }
        } else {
            $query->orderBy('name');
        }
        
        $categories = $query->paginate(10)->withQueryString();
        
        return view('admin.blog-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.blog-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:blog_categories',
            'description' => 'nullable|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        BlogCategory::create($validated);

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function edit(BlogCategory $blogCategory)
    {
        return view('admin.blog-categories.edit', ['category' => $blogCategory]);
    }

    public function update(Request $request, BlogCategory $blogCategory)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:blog_categories,name,' . $blogCategory->id,
            'description' => 'nullable|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $blogCategory->update($validated);

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy(BlogCategory $blogCategory)
    {
        // Vérifier si la catégorie contient des articles
        if ($blogCategory->posts()->count() > 0) {
            return redirect()->route('admin.blog-categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des articles.');
        }

        $blogCategory->delete();

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}