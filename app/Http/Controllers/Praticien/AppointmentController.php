<?php

namespace App\Http\Controllers\Praticien;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Afficher la liste des rendez-vous du praticien.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Appointment::with('user')
            ->where('praticien_id', Auth::id());
        
        // Filtre par statut
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Filtre par date
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('date', $request->date);
        }
        
        // Filtre par nom du patient
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        // Tri par date/heure
        $query->orderBy('date')->orderBy('time');
        
        $appointments = $query->paginate(10)->withQueryString();
        
        return view('praticien.appointments.index', compact('appointments'));
    }

    /**
     * Afficher les détails d'un rendez-vous.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function show(Appointment $appointment)
    {
        // Vérifier que ce rendez-vous appartient bien au praticien connecté
        if ($appointment->praticien_id !== Auth::id()) {
            abort(403, 'Ce rendez-vous ne vous appartient pas.');
        }
        
        return view('praticien.appointments.show', compact('appointment'));
    }

    /**
     * Afficher le formulaire d'édition d'un rendez-vous.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function edit(Appointment $appointment)
    {
        // Vérifier que ce rendez-vous appartient bien au praticien connecté
        if ($appointment->praticien_id !== Auth::id()) {
            abort(403, 'Ce rendez-vous ne vous appartient pas.');
        }
        
        return view('praticien.appointments.edit', compact('appointment'));
    }

    /**
     * Mettre à jour un rendez-vous.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Appointment $appointment)
    {
        // Vérifier que ce rendez-vous appartient bien au praticien connecté
        if ($appointment->praticien_id !== Auth::id()) {
            abort(403, 'Ce rendez-vous ne vous appartient pas.');
        }
        
        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'required',
            'status' => 'required|in:pending,confirmed,completed,canceled',
            'notes' => 'nullable|string'
        ]);
        
        // Vérifier que le praticien n'a pas déjà un rendez-vous à cette date et heure
        $existingAppointment = Appointment::where('praticien_id', Auth::id())
            ->where('date', $validated['date'])
            ->where('time', $validated['time'])
            ->where('id', '!=', $appointment->id)
            ->where('status', '!=', 'canceled')
            ->first();
        
        if ($existingAppointment) {
            return back()->withInput()->with('error', 'Vous avez déjà un rendez-vous à cette date et heure.');
        }
        
        $appointment->update($validated);
        
        return redirect()->route('praticien.appointments.index')
            ->with('success', 'Rendez-vous mis à jour avec succès.');
    }

    /**
     * Confirmer un rendez-vous.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function confirm(Appointment $appointment)
    {
        // Vérifier que ce rendez-vous appartient bien au praticien connecté
        if ($appointment->praticien_id !== Auth::id()) {
            abort(403, 'Ce rendez-vous ne vous appartient pas.');
        }
        
        $appointment->update(['status' => 'confirmed']);
        
        return redirect()->back()->with('success', 'Rendez-vous confirmé avec succès.');
    }

    /**
     * Marquer un rendez-vous comme terminé.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function complete(Appointment $appointment)
    {
        // Vérifier que ce rendez-vous appartient bien au praticien connecté
        if ($appointment->praticien_id !== Auth::id()) {
            abort(403, 'Ce rendez-vous ne vous appartient pas.');
        }
        
        $appointment->update(['status' => 'completed']);
        
        return redirect()->back()->with('success', 'Rendez-vous marqué comme terminé.');
    }

    /**
     * Annuler un rendez-vous.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function cancel(Appointment $appointment)
    {
        // Vérifier que ce rendez-vous appartient bien au praticien connecté
        if ($appointment->praticien_id !== Auth::id()) {
            abort(403, 'Ce rendez-vous ne vous appartient pas.');
        }
        
        $appointment->update(['status' => 'canceled']);
        
        return redirect()->back()->with('success', 'Rendez-vous annulé avec succès.');
    }
}