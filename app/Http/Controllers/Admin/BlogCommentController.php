<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogCommentController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogComment::with(['user', 'post']);
        
        // Filtre par article
        if ($request->has('post') && $request->post != '') {
            $query->where('blog_post_id', $request->post);
        }
        
        // Recherche par contenu
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('content', 'LIKE', "%{$search}%");
        }
        
        // Filtre par statut
        if ($request->has('status') && $request->status != '') {
            if ($request->status === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_approved', false);
            }
        }
        
        // Tri par date (plus récent d'abord)
        $query->latest();
        
        $comments = $query->paginate(15)->withQueryString();
        
        // Si un post_id est spécifié, récupérer les informations de l'article
        $post = null;
        if ($request->has('post') && $request->post != '') {
            $post = BlogPost::find($request->post);
        }
        
        return view('admin.blog-comments.index', compact('comments', 'post'));
    }

    public function create()
    {
        $posts = BlogPost::all();
        return view('admin.blog-comments.create', compact('posts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:blog_posts,id',
            'content' => 'required|string|min:3',
            'is_approved' => 'boolean',
        ]);
        
        // Si l'admin crée le commentaire, on l'approuve par défaut
        $validated['is_approved'] = $request->has('is_approved') ? $request->is_approved : true;
        
        // Utiliser l'ID de l'utilisateur connecté
        $validated['user_id'] = auth()->id();
        
        // Modifier cette ligne pour utiliser blog_post_id au lieu de post_id
        $validated['blog_post_id'] = $validated['post_id'];
        unset($validated['post_id']); // Supprimer post_id car il n'existe pas dans la table
        
        BlogComment::create($validated);
        
        return redirect()->route('admin.blog-comments.index')
            ->with('success', 'Commentaire créé avec succès.');
    }
    
    public function show(BlogComment $comment)
    {
        return view('admin.blog-comments.show', compact('comment'));
    }

    public function approve(BlogComment $comment)
    {
        $comment->update(['is_approved' => true]);
        
        return redirect()->back()
            ->with('success', 'Commentaire approuvé avec succès.');
    }

    public function destroy(BlogComment $comment)
    {
        $comment->delete();
        
        return redirect()->route('admin.blog-comments.index')
            ->with('success', 'Commentaire supprimé avec succès.');
    }
}