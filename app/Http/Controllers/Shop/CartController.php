<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Afficher le contenu du panier.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Récupérer le panier depuis la session
        $cartItems = session('cart', []);
        
        // Calcul des totaux
        $subtotal = 0;
        $shipping = 0;
        $discount = 0;
        
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        // Calcul des frais de livraison
        if ($subtotal > 0) {
            $shipping = $subtotal > 50 ? 0 : 5.90; // Gratuit si plus de 50€
        }
        
        // Appliquer une réduction si nécessaire (exemple : code promo)
        if (session('discount_code')) {
            $discount = $subtotal * 0.10; // 10% de réduction avec un code
        }
        
        // Total final
        $total = $subtotal + $shipping - $discount;
        
        return view('shop.cart.index', compact('cartItems', 'subtotal', 'shipping', 'discount', 'total'));
    }
    
    /**
     * Ajouter un produit au panier.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1|max:100',
        ]);
        
        // Vérifier que le produit est disponible et a du stock
        if (!$product->active || $product->stock <= 0) {
            return redirect()->back()->with('error', 'Ce produit n\'est pas disponible actuellement.');
        }
        
        // Récupérer le panier actuel ou initialiser un nouveau
        $cart = session()->get('cart', []);
        
        // Préparer l'item du panier
        $quantity = $request->input('quantity', 1);
        
        // Vérifier la disponibilité du stock
        if ($product->stock < $quantity) {
            return redirect()->back()->with('error', 'Stock insuffisant. Veuillez réduire la quantité.');
        }
        
        // Si le produit est déjà dans le panier, augmenter la quantité
        if (isset($cart[$product->id])) {
            $newQuantity = $cart[$product->id]['quantity'] + $quantity;
            
            // Vérifier de nouveau le stock
            if ($product->stock < $newQuantity) {
                return redirect()->back()->with('error', 'Stock insuffisant pour cette quantité supplémentaire.');
            }
            
            $cart[$product->id]['quantity'] = $newQuantity;
        } else {
            // Sinon, ajouter le nouveau produit au panier
            $cart[$product->id] = [
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => $quantity
            ];
        }
        
        // Mettre à jour la session
        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', 'Produit ajouté au panier !');
    }
    
    /**
     * Mettre à jour les quantités du panier.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1|max:100',
        ]);
        
        $cart = session()->get('cart', []);
        $quantities = $request->input('quantities');
        
        foreach ($quantities as $id => $quantity) {
            if (isset($cart[$id])) {
                // Vérifier le stock disponible
                $product = Product::find($id);
                
                if ($product && $product->stock >= $quantity) {
                    $cart[$id]['quantity'] = $quantity;
                } else {
                    return redirect()->back()->with('error', 'Stock insuffisant pour le produit ' . ($product->name ?? 'inconnu') . '.');
                }
            }
        }
        
        session()->put('cart', $cart);
        
        return redirect()->route('shop.cart.index')->with('success', 'Panier mis à jour avec succès !');
    }
    
    /**
     * Supprimer un produit du panier.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function remove(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
        ]);
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }
        
        return redirect()->route('shop.cart.index')->with('success', 'Produit retiré du panier.');
    }
    
    /**
     * Vider complètement le panier.
     *
     * @return \Illuminate\Http\Response
     */
    public function clear()
    {
        session()->forget('cart');
        
        return redirect()->route('shop.cart.index')->with('success', 'Panier vidé avec succès.');
    }
}