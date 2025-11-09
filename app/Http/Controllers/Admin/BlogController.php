<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        // Démarrer avec la requête de base
        $query = BlogPost::with(['category', 'user']);
        
        // Ajouter le comptage des commentaires
        $query->withCount('comments');
        
        // Recherche par titre ou contenu
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%");
            });
        }
        
        // Filtre par catégorie
        if ($request->has('category') && $request->category != '') {
            $query->where('blog_category_id', $request->category);
        }
        
        // Filtre par statut
        if ($request->has('status') && $request->status != '') {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }
        
        // Filtre par présence de commentaires
        if ($request->has('has_comments') && $request->has_comments != '') {
            if ($request->has_comments == '1') {
                $query->has('comments');
            } elseif ($request->has_comments == '0') {
                $query->doesntHave('comments');
            }
        }
        
        // Tri
        if ($request->has('sort') && $request->sort != '') {
            switch ($request->sort) {
                case 'title':
                    $query->orderBy('title');
                    break;
                case 'title_desc':
                    $query->orderByDesc('title');
                    break;
                case 'created_at':
                    $query->orderBy('created_at');
                    break;
                case 'created_at_desc':
                    $query->orderByDesc('created_at');
                    break;
                case 'published_at':
                    $query->orderBy('published_at');
                    break;
                case 'published_at_desc':
                    $query->orderByDesc('published_at');
                    break;
                case 'comments_count':
                    $query->orderBy('comments_count');
                    break;
                case 'comments_count_desc':
                    $query->orderByDesc('comments_count');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }
        
        $posts = $query->paginate(10)->withQueryString();
        $categories = BlogCategory::all();
        
        // Statistiques pour les articles
        $publishedCount = BlogPost::where('is_published', true)->count();
        $draftCount = BlogPost::where('is_published', false)->count();
        
        // Statistiques pour les commentaires
        $totalComments = BlogComment::count();
        
        return view('admin.blog.index', compact(
            'posts',
            'categories',
            'publishedCount',
            'draftCount',
            'totalComments'
        ));
    }

    public function create()
    {
        $categories = BlogCategory::all();
        return view('admin.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'blog_category_id' => 'required|exists:blog_categories,id',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['title']);
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('blog', 'public');
        }

        // Toujours définir ces valeurs
        $validated['is_published'] = true;
        $validated['published_at'] = now();

        BlogPost::create($validated);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Article créé et publié avec succès.');
    }

    public function edit(BlogPost $blog)  // CORRECTION ICI : parameter binding
    {
        $post = $blog;  // Pour maintenir la compatibilité avec la vue
        $categories = BlogCategory::all();
        return view('admin.blog.edit', compact('post', 'categories'));
    }

    public function update(Request $request, BlogPost $blog)  // CORRECTION ICI : parameter binding
    {
        $post = $blog;  // Pour faciliter le code
        
        $validated = $request->validate([
            'title' => 'required|max:255',
            'blog_category_id' => 'required|exists:blog_categories,id',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('blog', 'public');
        }

        // S'assurer que l'article reste publié
        $validated['is_published'] = true;
        
        // Ajouter la date de publication si elle n'existe pas déjà
        if (!$post->published_at) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Article mis à jour avec succès.');
    }

    public function destroy(BlogPost $blog)  // CORRECTION ICI : parameter binding
    {
        $post = $blog;
        
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('admin.blog.index')
            ->with('success', 'Article supprimé avec succès.');
    }
}