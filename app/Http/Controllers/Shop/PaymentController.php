<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Traiter le paiement par carte bancaire.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function card(Order $order)
    {
        // Vérifier que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette commande.');
        }
        
        // Ici, vous pourriez intégrer une vraie passerelle de paiement
        // Mais pour le moment, nous allons simplement simuler un paiement réussi
        
        return view('shop.payment.card', compact('order'));
    }
    
    /**
     * Traiter le paiement par PayPal.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function paypal(Order $order)
    {
        // Vérifier que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette commande.');
        }
        
        // Ici, vous pourriez intégrer l'API PayPal
        // Mais pour le moment, nous allons simplement simuler un paiement réussi
        
        return view('shop.payment.paypal', compact('order'));
    }
    
    /**
     * Afficher les instructions pour le virement bancaire.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function bankTransfer(Order $order)
    {
        // Vérifier que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette commande.');
        }
        
        return view('shop.payment.bank_transfer', compact('order'));
    }
    
    /**
     * Traiter le paiement par mobile.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function mobile(Order $order)
    {
        // Vérifier que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette commande.');
        }
        
        // Ici, vous pourriez intégrer un service de paiement mobile comme M-Pesa, Orange Money, etc.
        // Mais pour le moment, nous allons simplement simuler un paiement réussi
        
        return view('shop.payment.mobile', compact('order'));
    }
    
    /**
     * Confirmer un paiement.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function confirm(Request $request, Order $order)
    {
        // Vérifier que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette commande.');
        }
        
        // Mettre à jour le statut de la commande
        $order->update([
            'status' => 'processing',
            'payment_status' => 'paid'
        ]);
        
        return redirect()->route('shop.checkout.confirmation', ['order' => $order->id])
            ->with('success', 'Votre paiement a été confirmé avec succès !');
    }
}