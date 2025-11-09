<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Afficher la liste des catégories.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::withCount(['products' => function($query) {
            $query->where('active', true);
        }])->get();
        
        return view('shop.categories.index', compact('categories'));
    }

    /**
     * Afficher les produits d'une catégorie.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $products = $category->products()
            ->where('active', true)
            ->paginate(12);
        
        return view('shop.categories.show', compact('category', 'products'));
    }
}