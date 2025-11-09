<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Afficher la liste des produits.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Product::with('category');
        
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
            $query->where('category_id', $request->category);
        }
        
        // Filtre par statut
        if ($request->has('status') && $request->status != '') {
            if ($request->status === 'active') {
                $query->where('active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('active', false);
            }
        }
        
        // Filtre par stock
        if ($request->has('stock') && $request->stock != '') {
            if ($request->stock === 'in_stock') {
                $query->where('stock', '>', 0);
            } elseif ($request->stock === 'out_of_stock') {
                $query->where('stock', '<=', 0);
            } elseif ($request->stock === 'low_stock') {
                $query->where('stock', '>', 0)->where('stock', '<=', 5);
            }
        }
        
        // Tri
        if ($request->has('sort') && $request->sort != '') {
            $direction = ($request->has('direction') && $request->direction === 'desc') ? 'desc' : 'asc';
            
            switch ($request->sort) {
                case 'name':
                    $query->orderBy('name', $direction);
                    break;
                case 'price':
                    $query->orderBy('price', $direction);
                    break;
                case 'stock':
                    $query->orderBy('stock', $direction);
                    break;
                case 'created_at':
                    $query->orderBy('created_at', $direction);
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }
        
        $products = $query->paginate(10)->withQueryString();
        $categories = Category::all();
        
        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Afficher le formulaire de création d'un produit.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Enregistrer un nouveau produit.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            // Validation des données
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'description' => 'required|string',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'active' => 'sometimes|boolean'
            ]);
            
            // Préparation des données
            $validated['slug'] = Str::slug($validated['name']);
            $validated['active'] = $request->has('active') ? 1 : 0;
            
            // Gestion de l'image
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('products', 'public');
            }
            
            // Création du produit
            $product = Product::create($validated);
            
            // Redirection avec URL absolue (plus fiable)
            return redirect(url('/admin/products'))->with('success', 'Produit créé avec succès.');
        } catch (\Exception $e) {
            // Log de l'erreur
            \Log::error('Erreur création produit: ' . $e->getMessage());
            
            // Redirection en cas d'erreur
            return back()->withInput()->with('error', 'Erreur lors de la création du produit: ' . $e->getMessage());
        }
    }

    /**
     * Afficher les détails d'un produit.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }



    // Ajoutez cette méthode dans votre ProductController.php
/**
 * Activer/désactiver un produit.
 *
 * @param  \App\Models\Product  $product
 * @return \Illuminate\Http\Response
 */
public function toggle(Product $product)
{
    try {
        $product->active = !$product->active;
        $product->save();
        
        $status = $product->active ? 'activé' : 'désactivé';
        return back()->with('success', "Produit {$status} avec succès.");
    } catch (\Exception $e) {
        \Log::error('Erreur lors du changement de statut: ' . $e->getMessage());
        return back()->with('error', 'Une erreur est survenue lors du changement de statut.');
    }
}
    /**
     * Afficher le formulaire d'édition d'un produit.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Mettre à jour un produit.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'boolean'
        ]);
        
        $validated['slug'] = Str::slug($validated['name']);
        $validated['active'] = $request->has('active');
        
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }
        
        $product->update($validated);
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Supprimer un produit.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        // Supprimer l'image associée
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}