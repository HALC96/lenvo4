<?php

namespace App\Http\Controllers\Praticien;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    /**
     * Afficher la liste des patients du praticien.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Récupérer tous les utilisateurs ayant eu un rendez-vous avec ce praticien
        $patientIds = Appointment::where('praticien_id', Auth::id())
            ->pluck('user_id')
            ->unique();
        
        $query = User::whereIn('id', $patientIds);
        
        // Recherche
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        // Tri
        if ($request->has('sort')) {
            $direction = $request->has('direction') && $request->direction == 'desc' ? 'desc' : 'asc';
            $query->orderBy($request->sort, $direction);
        } else {
            $query->orderBy('name');
        }
        
        $patients = $query->paginate(10)->withQueryString();
        
        // Pour chaque patient, récupérer le nombre de rendez-vous et la date du dernier rendez-vous
        foreach ($patients as $patient) {
            $patient->appointments_count = Appointment::where('praticien_id', Auth::id())
                ->where('user_id', $patient->id)
                ->count();
                
            $lastAppointment = Appointment::where('praticien_id', Auth::id())
                ->where('user_id', $patient->id)
                ->orderBy('date', 'desc')
                ->orderBy('time', 'desc')
                ->first();
                
            $patient->last_appointment = $lastAppointment;
        }
        
        return view('praticien.patients.index', compact('patients'));
    }

    /**
     * Afficher les détails d'un patient.
     *
     * @param  \App\Models\User  $patient
     * @return \Illuminate\Http\Response
     */
    public function show(User $patient)
    {
        // Vérifier que ce patient a bien eu un rendez-vous avec le praticien connecté
        $hasAppointment = Appointment::where('praticien_id', Auth::id())
            ->where('user_id', $patient->id)
            ->exists();
            
        if (!$hasAppointment) {
            abort(403, 'Ce patient ne fait pas partie de vos patients.');
        }
        
        // Récupérer l'historique des rendez-vous de ce patient avec ce praticien
        $appointments = Appointment::where('praticien_id', Auth::id())
            ->where('user_id', $patient->id)
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();
            
        return view('praticien.patients.show', compact('patient', 'appointments'));
    }

    /**
     * Afficher le formulaire de prise de notes pour un patient.
     *
     * @param  \App\Models\User  $patient
     * @return \Illuminate\Http\Response
     */
    public function notes(User $patient)
    {
        // Vérifier que ce patient a bien eu un rendez-vous avec le praticien connecté
        $hasAppointment = Appointment::where('praticien_id', Auth::id())
            ->where('user_id', $patient->id)
            ->exists();
            
        if (!$hasAppointment) {
            abort(403, 'Ce patient ne fait pas partie de vos patients.');
        }
        
        return view('praticien.patients.notes', compact('patient'));
    }

    /**
     * Enregistrer des notes pour un patient.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $patient
     * @return \Illuminate\Http\Response
     */
    public function saveNotes(Request $request, User $patient)
    {
        // Vérifier que ce patient a bien eu un rendez-vous avec le praticien connecté
        $hasAppointment = Appointment::where('praticien_id', Auth::id())
            ->where('user_id', $patient->id)
            ->exists();
            
        if (!$hasAppointment) {
            abort(403, 'Ce patient ne fait pas partie de vos patients.');
        }
        
        $validated = $request->validate([
            'notes' => 'required|string',
            'appointment_id' => 'nullable|exists:appointments,id'
        ]);
        
        // Si un appointment_id est fourni, mettre à jour les notes de ce rendez-vous
        if (isset($validated['appointment_id'])) {
            $appointment = Appointment::findOrFail($validated['appointment_id']);
            
            // Vérifier que ce rendez-vous appartient bien au praticien connecté et concerne ce patient
            if ($appointment->praticien_id !== Auth::id() || $appointment->user_id !== $patient->id) {
                abort(403, 'Ce rendez-vous ne vous appartient pas ou ne concerne pas ce patient.');
            }
            
            $appointment->update(['notes' => $validated['notes']]);
            
            return redirect()->route('praticien.patients.show', $patient->id)
                ->with('success', 'Notes enregistrées avec succès pour ce rendez-vous.');
        }
        
        // Si aucun appointment_id n'est fourni, créer un nouveau rendez-vous "note" avec le statut "completed"
        Appointment::create([
            'user_id' => $patient->id,
            'praticien_id' => Auth::id(),
            'date' => now()->format('Y-m-d'),
            'time' => now()->format('H:i'),
            'status' => 'completed',
            'notes' => $validated['notes']
        ]);
        
        return redirect()->route('praticien.patients.show', $patient->id)
            ->with('success', 'Notes enregistrées avec succès.');
    }
}