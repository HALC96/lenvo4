<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Afficher la liste des commandes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Requête de base pour les commandes
        $query = Order::with('user');
        
        // Recherche par ID ou client
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            // Vérifie si la recherche est un nombre (ID)
            if (is_numeric($search)) {
                $query->where('id', $search);
            } else {
                // Sinon, recherche par nom ou email du client
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            }
        }
        
        // Filtre par statut de commande
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Filtre par statut de paiement
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }
        
        // Filtre par date de début
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        // Filtre par date de fin
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Tri des résultats
        $sortField = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');
        
        // Limiter les champs de tri pour éviter les injections SQL
        if (!in_array($sortField, ['id', 'created_at', 'total_amount', 'status', 'payment_status'])) {
            $sortField = 'created_at';
        }
        
        $query->orderBy($sortField, $sortDirection);
        
        // Récupérer les commandes paginées
        $orders = $query->paginate(15)->withQueryString();
        
        // Statistiques pour le dashboard
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        
        return view('admin.orders.index', compact(
            'orders', 
            'totalOrders', 
            'totalRevenue', 
            'pendingOrders', 
            'todayOrders'
        ));
    }

    /**
     * Afficher le formulaire de création d'une nouvelle commande.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::where('role', 'client')->orderBy('name')->get();
        
        return view('admin.orders.create', compact('users'));
    }

    /**
     * Enregistrer une nouvelle commande.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,processing,shipped,completed,canceled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'shipping_address' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0'
        ]);
        
        // Créer la commande
        $order = Order::create([
            'user_id' => $validated['user_id'],
            'total_amount' => $validated['total_amount'],
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'shipping_address' => $validated['shipping_address']
        ]);
        
        // Créer les éléments de la commande
        foreach ($validated['items'] as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }
        
        return redirect()->route('admin.orders.index')
            ->with('success', 'Commande créée avec succès !');
    }

    /**
     * Afficher les détails d'une commande.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function show(Order $order)
    {
        // Charger les relations nécessaires
        $order->load('user', 'orderItems.product');
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Afficher le formulaire d'édition d'une commande.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function edit(Order $order)
    {
        // Charger les relations nécessaires
        $order->load('user', 'orderItems.product');
        
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Mettre à jour une commande.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,canceled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'shipping_address' => 'required|string',
            'notes' => 'nullable|string'
        ]);
        
        // Mettre à jour la commande
        $order->update($validated);
        
        return redirect()->route('admin.orders.index')
            ->with('success', 'Commande mise à jour avec succès !');
    }

    /**
     * Supprimer une commande.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function destroy(Order $order)
    {
        // Vérifier qu'on peut supprimer la commande
        if ($order->status != 'canceled') {
            return back()->with('error', 'Vous ne pouvez supprimer que des commandes annulées.');
        }
        
        try {
            DB::beginTransaction();
            
            // Supprimer d'abord les éléments de la commande
            $order->orderItems()->delete();
            
            // Puis supprimer la commande
            $order->delete();
            
            DB::commit();
            
            return redirect()->route('admin.orders.index')
                ->with('success', 'Commande supprimée avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Une erreur est survenue lors de la suppression de la commande.');
        }
    }
}