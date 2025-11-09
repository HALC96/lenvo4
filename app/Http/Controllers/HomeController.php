<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\BlogPost;
use App\Models\User;
use App\Models\Appointment;

class HomeController extends Controller
{
    /**
     * Afficher la page d'accueil
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Récupérer les produits mis en avant (les 4 plus récents actifs)
        $featuredProducts = Product::where('active', true)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
        
        // Récupérer les catégories de produits avec le nombre de produits
        $categories = Category::withCount(['products' => function($query) {
            $query->where('active', true);
        }])->orderBy('products_count', 'desc')
        ->take(5)
        ->get();
        
        // Récupérer les articles de blog récents
        $recentPosts = BlogPost::where('is_published', true)
            ->with(['category', 'user'])
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        
        // Récupérer les praticiens (utilisateurs avec le rôle "praticien")
        $praticiens = User::where('role', 'praticien')
            ->withCount('appointments')
            ->orderBy('appointments_count', 'desc')
            ->take(3)
            ->get();
        
        // Récupérer quelques statistiques
        $stats = [
            'products_count' => Product::where('active', true)->count(),
            'praticiens_count' => User::where('role', 'praticien')->count(),
            'appointments_count' => Appointment::count(),
            'blog_posts_count' => BlogPost::where('is_published', true)->count(),
        ];
        
        return view('home', compact(
            'featuredProducts',
            'categories',
            'recentPosts',
            'praticiens',
            'stats'
        ));
    }
}