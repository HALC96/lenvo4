<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with(['category', 'user'])
            ->withCount('comments')
            ->where('is_published', true)
            ->whereNotNull('published_at');
        
        // Filtre par catégorie
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function($q) use($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Recherche
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%");
            });
        }
        
        // Tri (par défaut: les plus récents d'abord)
        $query->latest('published_at');
        
        $posts = $query->paginate(9)->withQueryString();
        $categories = BlogCategory::withCount(['posts' => function($query) {
            $query->where('is_published', true)->whereNotNull('published_at');
        }])->get();
        
        return view('blog.index', compact('posts', 'categories'));
    }
    
    public function show($slug)
    {
        $post = BlogPost::with(['category', 'user', 'comments' => function($query) {
                $query->where('is_approved', true)
                      ->latest();
            }, 'comments.user'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->firstOrFail();
        
        // Récupérer les articles similaires (même catégorie)
        $relatedPosts = BlogPost::with(['category'])
            ->withCount('comments')
            ->where('blog_category_id', $post->blog_category_id)
            ->where('id', '!=', $post->id)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('blog.show', compact('post', 'relatedPosts'));
    }
    
    public function storeComment(Request $request, BlogPost $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:3|max:1000',
        ]);
        
        // Si l'utilisateur est connecté, utiliser son ID
        if (auth()->check()) {
            $validated['user_id'] = auth()->id();
            // L'administrateur peut approuver automatiquement le commentaire
            $validated['is_approved'] = auth()->user()->hasRole('admin') ? true : false;
        } else {
            $validated['is_approved'] = false; // Par défaut, les commentaires anonymes doivent être approuvés
        }
        
        $validated['blog_post_id'] = $post->id;
        
        BlogComment::create($validated);
        
        return redirect()->back()->with('success', 'Votre commentaire a été soumis et sera publié après modération.');
    }
}