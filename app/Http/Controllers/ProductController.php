<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Afficher la liste des produits.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->where('active', true);
        
        // Recherche
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        
        // Filtre par catégorie
        if ($request->has('category') && $request->category != '') {
            $categorySlug = $request->category;
            $category = Category::where('slug', $categorySlug)->first();
            
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }
        
        // Tri par prix
        if ($request->has('sort_price') && $request->sort_price != '') {
            $direction = $request->sort_price === 'desc' ? 'desc' : 'asc';
            $query->orderBy('price', $direction);
        } else {
            // Par défaut, trier par date de création (plus récent d'abord)
            $query->latest();
        }
        
        // Filtre par prix
        if ($request->has('min_price') && $request->min_price != '') {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('price', '<=', $request->max_price);
        }
        
        // N'afficher que les produits en stock
        if ($request->has('in_stock') && $request->in_stock === '1') {
            $query->where('stock', '>', 0);
        }
        
        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount(['products' => function($query) {
            $query->where('active', true);
        }])->get();
        
        return view('shop.products.index', compact('products', 'categories'));
    }

    /**
     * Afficher les détails d'un produit.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('active', true)
            ->firstOrFail();
        
        // Produits similaires (même catégorie)
        $similarProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('active', true)
            ->take(4)
            ->get();
        
        return view('shop.products.show', compact('product', 'similarProducts'));
    }
}