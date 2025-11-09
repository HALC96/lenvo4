<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Traiter la commande.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function process(Request $request)
    {
        // Valider les entrées
        $validated = $request->validate([
            'shipping_address' => 'required|string|min:10',
            'payment_method' => 'required|in:card,paypal,bank_transfer,mobile',
            'mobile_number' => 'required_if:payment_method,mobile|nullable|string',
        ]);
        
        // Récupérer le panier
        $cartItems = session('cart', []);
        
        // Vérifier que le panier n'est pas vide
        if (empty($cartItems)) {
            return redirect()->route('shop.cart.index')->with('error', 'Votre panier est vide.');
        }
        
        // Calculer le montant total
        $subtotal = 0;
        foreach ($cartItems as $id => $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        // Calcul des frais de livraison
        $shipping = $subtotal > 50 ? 0 : 5.90; // Gratuit si plus de 50€
        
        // Appliquer une réduction si nécessaire
        $discount = 0;
        if (session('discount_code')) {
            $discount = $subtotal * 0.10; // 10% de réduction
        }
        
        // Total final
        $total = $subtotal + $shipping - $discount;
        
        try {
            DB::beginTransaction();
            
            // Créer une nouvelle commande
            $orderData = [
                'user_id' => Auth::id(),
                'total_amount' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_address' => $validated['shipping_address'],
                'payment_method' => $validated['payment_method']
            ];
            
            // Ajouter le numéro mobile si le paiement est par mobile
            if ($validated['payment_method'] === 'mobile' && isset($validated['mobile_number'])) {
                $orderData['mobile_number'] = $validated['mobile_number'];
            }
            
            $order = Order::create($orderData);
            
            // Créer les éléments de la commande
            foreach ($cartItems as $id => $item) {
                // Récupérer le produit pour vérifier le stock
                $product = Product::findOrFail($id);
                
                // Vérifier le stock disponible une dernière fois
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit {$product->name}.");
                }
                
                // Créer l'élément de commande
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
                
                // Décrémenter le stock
                $product->stock -= $item['quantity'];
                $product->save();
            }
            
            // Rediriger vers la passerelle de paiement selon la méthode choisie
            switch ($validated['payment_method']) {
                case 'card':
                    // Redirection vers la passerelle de paiement par carte
                    $paymentUrl = route('shop.payment.card', ['order' => $order->id]);
                    break;
                    
                case 'paypal':
                    // Redirection vers PayPal
                    $paymentUrl = route('shop.payment.paypal', ['order' => $order->id]);
                    break;
                    
                case 'bank_transfer':
                    // Redirection vers les instructions de virement
                    $paymentUrl = route('shop.payment.bank_transfer', ['order' => $order->id]);
                    break;
                    
                case 'mobile':
                    // Redirection vers le paiement mobile
                    $paymentUrl = route('shop.payment.mobile', ['order' => $order->id]);
                    break;
                    
                default:
                    throw new \Exception("Méthode de paiement non supportée.");
            }
            
            // Vider le panier après la commande
            session()->forget('cart');
            session()->forget('discount_code');
            
            DB::commit();
            
            // Simuler la confirmation immédiate pour le moment
            // Idéalement, vous implémenteriez ici une vraie passerelle de paiement
            $order->update([
                'status' => 'processing',
                'payment_status' => 'paid'
            ]);
            
            // Retourner à la page de confirmation de commande
            return redirect()->route('shop.checkout.confirmation', ['order' => $order->id])
                ->with('success', 'Votre commande a été passée avec succès !');
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('shop.cart.index')
                ->with('error', 'Une erreur est survenue lors du traitement de votre commande : ' . $e->getMessage());
        }
    }
    
    /**
     * Afficher la page de confirmation de commande.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function confirmation(Order $order)
    {
        // Vérifier que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à voir cette commande.');
        }
        
        // Charger les relations nécessaires
        $order->load('orderItems.product');
        
        return view('shop.checkout.confirmation', compact('order'));
    }
}