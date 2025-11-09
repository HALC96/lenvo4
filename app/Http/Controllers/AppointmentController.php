<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Affiche la page publique des consultations
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function publicIndex(Request $request)
    {
        // Récupérer tous les praticiens
        $praticiens = User::where('role', 'praticien')->orderBy('name')->get();
        
        // Filtrer par praticien si spécifié
        $selectedPraticienId = $request->input('praticien');
        
        // Si un praticien est sélectionné, récupérer ses créneaux disponibles
        $availableSlots = [];
        if ($selectedPraticienId) {
            $selectedPraticien = User::find($selectedPraticienId);
            
            if ($selectedPraticien && $selectedPraticien->isPraticien()) {
                // Générer les créneaux pour les 14 prochains jours
                $startDate = now()->startOfDay();
                $endDate = now()->addDays(14)->endOfDay();
                
                // Récupérer les rendez-vous existants pour ce praticien
                $existingAppointments = Appointment::where('praticien_id', $selectedPraticienId)
                    ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                    ->where('status', '!=', 'canceled')
                    ->get();
                
                // Générer les créneaux disponibles
                // Horaires: 9h-12h et 14h-18h, par tranches de 1h
                $timeSlots = ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00', '17:00'];
                
                for ($i = 0; $i < 14; $i++) {
                    $date = $startDate->copy()->addDays($i);
                    
                    // Skip weekends (optional)
                    if ($date->isWeekend()) {
                        continue;
                    }
                    
                    foreach ($timeSlots as $time) {
                        // Check if slot is available
                        $isBooked = $existingAppointments->contains(function ($appointment) use ($date, $time) {
                            return $appointment->date == $date->format('Y-m-d') && $appointment->time == $time;
                        });
                        
                        if (!$isBooked) {
                            $availableSlots[] = [
                                'date' => $date->format('Y-m-d'),
                                'date_formatted' => $date->format('d/m/Y'),
                                'day_name' => $date->translatedFormat('l'),
                                'time' => $time,
                                'praticien_id' => $selectedPraticienId,
                            ];
                        }
                    }
                }
            }
        }
        
        return view('consultations', compact('praticiens', 'selectedPraticienId', 'availableSlots'));
    }
    
    /**
     * Réserver un rendez-vous
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'praticien_id' => 'required|exists:users,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);
        
        // Vérifier que le praticien est bien un praticien
        $praticien = User::find($validated['praticien_id']);
        if (!$praticien || !$praticien->isPraticien()) {
            return back()->with('error', 'Praticien invalide.');
        }
        
        // Vérifier que le créneau est disponible
        $existingAppointment = Appointment::where('praticien_id', $validated['praticien_id'])
            ->where('date', $validated['date'])
            ->where('time', $validated['time'])
            ->where('status', '!=', 'canceled')
            ->first();
            
        if ($existingAppointment) {
            return back()->with('error', 'Ce créneau n\'est plus disponible. Veuillez en choisir un autre.');
        }
        
        // Créer le rendez-vous
        $appointment = new Appointment();
        $appointment->user_id = Auth::id();
        $appointment->praticien_id = $validated['praticien_id'];
        $appointment->date = $validated['date'];
        $appointment->time = $validated['time'];
        $appointment->status = 'pending';
        $appointment->notes = $validated['notes'] ?? null;
        $appointment->save();
        
        return redirect()->route('consultations')
            ->with('success', 'Votre rendez-vous a bien été enregistré et est en attente de confirmation.');
    }
}