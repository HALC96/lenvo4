<?php

namespace App\Http\Controllers\Praticien;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * Afficher la liste des notes de consultations du praticien.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Récupérer uniquement les rendez-vous avec des notes
        $query = Appointment::with('user')
            ->where('praticien_id', Auth::id())
            ->whereNotNull('notes')
            ->where('notes', '!=', '');
        
        // Filtre par patient
        if ($request->has('patient') && $request->patient != '') {
            $query->where('user_id', $request->patient);
        }
        
        // Filtre par date
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('date', '<=', $request->date_to);
        }
        
        // Recherche dans les notes
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('notes', 'LIKE', "%{$search}%");
        }
        
        // Tri par date (descendant par défaut)
        $query->orderBy('date', 'desc')->orderBy('time', 'desc');
        
        $notes = $query->paginate(10)->withQueryString();
        
        // Récupérer la liste des patients pour le filtre
        $patients = User::whereIn('id', function($query) {
            $query->select('user_id')
                ->from('appointments')
                ->where('praticien_id', Auth::id())
                ->whereNotNull('notes')
                ->where('notes', '!=', '');
        })->orderBy('name')->get();
        
        return view('praticien.notes.index', compact('notes', 'patients'));
    }

    /**
     * Afficher les détails d'une note.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function show(Appointment $note)
    {
        // Vérifier que cette note appartient bien au praticien connecté
        if ($note->praticien_id !== Auth::id() || $note->notes === null || $note->notes === '') {
            abort(403, 'Cette note ne vous appartient pas ou est vide.');
        }
        
        return view('praticien.notes.show', ['note' => $note]);
    }

    /**
     * Afficher le formulaire d'édition d'une note.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function edit(Appointment $note)
    {
        // Vérifier que cette note appartient bien au praticien connecté
        if ($note->praticien_id !== Auth::id() || $note->notes === null || $note->notes === '') {
            abort(403, 'Cette note ne vous appartient pas ou est vide.');
        }
        
        return view('praticien.notes.edit', ['note' => $note]);
    }

    /**
     * Mettre à jour une note.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Appointment $note)
    {
        // Vérifier que cette note appartient bien au praticien connecté
        if ($note->praticien_id !== Auth::id() || $note->notes === null || $note->notes === '') {
            abort(403, 'Cette note ne vous appartient pas ou est vide.');
        }
        
        $validated = $request->validate([
            'notes' => 'required|string'
        ]);
        
        $note->update([
            'notes' => $validated['notes']
        ]);
        
        return redirect()->route('praticien.notes.index')
            ->with('success', 'Note mise à jour avec succès.');
    }

    /**
     * Créer une nouvelle note indépendante (sans rendez-vous préalable).
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Récupérer la liste des patients pour le formulaire
        $patients = User::whereIn('id', function($query) {
            $query->select('user_id')
                ->from('appointments')
                ->where('praticien_id', Auth::id());
        })->orderBy('name')->get();
        
        return view('praticien.notes.create', compact('patients'));
    }

    /**
     * Enregistrer une nouvelle note indépendante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'notes' => 'required|string'
        ]);
        
        // Vérifier que ce patient a déjà eu un rendez-vous avec ce praticien
        $hasAppointment = Appointment::where('praticien_id', Auth::id())
            ->where('user_id', $validated['user_id'])
            ->exists();
            
        if (!$hasAppointment) {
            return back()->withInput()->with('error', 'Vous ne pouvez créer des notes que pour vos patients existants.');
        }
        
        // Créer un nouveau rendez-vous "note" avec le statut "completed"
        Appointment::create([
            'user_id' => $validated['user_id'],
            'praticien_id' => Auth::id(),
            'date' => now()->format('Y-m-d'),
            'time' => now()->format('H:i'),
            'status' => 'completed',
            'notes' => $validated['notes']
        ]);
        
        return redirect()->route('praticien.notes.index')
            ->with('success', 'Note créée avec succès.');
    }
}