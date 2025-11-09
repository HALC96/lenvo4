<?php

namespace App\Http\Controllers\Praticien;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PlanningController extends Controller
{
    /**
     * Afficher le planning du praticien.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Déterminer le mois à afficher
        $now = Carbon::now();
        $month = $request->input('month', $now->month);
        $year = $request->input('year', $now->year);
        
        $date = Carbon::createFromDate($year, $month, 1);
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();
        
        // Récupérer tous les rendez-vous du praticien pour ce mois
        $appointments = Appointment::where('praticien_id', Auth::id())
            ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->orderBy('date')
            ->orderBy('time')
            ->get();
        
        // Préparer les données pour l'affichage du calendrier
        $calendar = [];
        
        // Récupérer le jour de la semaine du premier jour du mois (0 = dimanche, 1 = lundi, etc.)
        $firstDayOfWeek = $startOfMonth->dayOfWeek;
        
        // Ajuster pour que le premier jour de la semaine soit lundi (1)
        if ($firstDayOfWeek == 0) {
            $firstDayOfWeek = 7;
        }
        
        // Nombre de jours dans le mois
        $daysInMonth = $date->daysInMonth;
        
        // Récupérer les jours du mois précédent à afficher
        $previousMonth = $date->copy()->subMonth();
        $daysInPreviousMonth = $previousMonth->daysInMonth;
        
        // Préparer les données pour le mois précédent (jours visibles en début de calendrier)
        for ($i = $firstDayOfWeek - 1; $i > 0; $i--) {
            $day = $daysInPreviousMonth - $i + 1;
            $calendar[] = [
                'day' => $day,
                'month' => $previousMonth->month,
                'year' => $previousMonth->year,
                'current' => false,
                'appointments' => []
            ];
        }
        
        // Préparer les données pour le mois courant
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = $date->copy()->day($day);
            $appointmentsForDay = $appointments->filter(function ($appointment) use ($currentDate) {
                return $appointment->date == $currentDate->format('Y-m-d');
            });
            
            $calendar[] = [
                'day' => $day,
                'month' => $date->month,
                'year' => $date->year,
                'current' => true,
                'today' => $currentDate->isToday(),
                'appointments' => $appointmentsForDay
            ];
        }
        
        // Récupérer les jours du mois suivant à afficher (pour compléter la dernière semaine)
        $nextMonth = $date->copy()->addMonth();
        $totalDays = count($calendar);
        $remainingDays = 42 - $totalDays; // 6 semaines * 7 jours = 42
        
        for ($day = 1; $day <= $remainingDays; $day++) {
            $calendar[] = [
                'day' => $day,
                'month' => $nextMonth->month,
                'year' => $nextMonth->year,
                'current' => false,
                'appointments' => []
            ];
        }
        
        // Déterminer les mois précédent et suivant pour la navigation
        $previousMonthLink = [
            'month' => $date->copy()->subMonth()->month,
            'year' => $date->copy()->subMonth()->year
        ];
        
        $nextMonthLink = [
            'month' => $date->copy()->addMonth()->month,
            'year' => $date->copy()->addMonth()->year
        ];
        
        return view('praticien.planning.index', compact(
            'calendar',
            'date',
            'previousMonthLink',
            'nextMonthLink'
        ));
    }

    /**
     * Afficher le planning d'une semaine spécifique.
     *
     * @return \Illuminate\Http\Response
     */
    public function week(Request $request)
    {
        // Déterminer la semaine à afficher
        $date = $request->input('date') ? Carbon::parse($request->input('date')) : Carbon::now();
        $startOfWeek = $date->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $date->copy()->endOfWeek(Carbon::SUNDAY);
        
        // Récupérer tous les rendez-vous du praticien pour cette semaine
        $appointments = Appointment::where('praticien_id', Auth::id())
            ->whereBetween('date', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->orderBy('date')
            ->orderBy('time')
            ->get();
        
        // Préparer les données pour l'affichage du planning hebdomadaire
        $week = [];
        
        for ($day = 0; $day < 7; $day++) {
            $currentDate = $startOfWeek->copy()->addDays($day);
            $appointmentsForDay = $appointments->filter(function ($appointment) use ($currentDate) {
                return $appointment->date == $currentDate->format('Y-m-d');
            });
            
            // Regrouper les rendez-vous par heure
            $appointmentsByHour = [];
            foreach ($appointmentsForDay as $appointment) {
                $hour = explode(':', $appointment->time)[0];
                if (!isset($appointmentsByHour[$hour])) {
                    $appointmentsByHour[$hour] = [];
                }
                $appointmentsByHour[$hour][] = $appointment;
            }
            
            $week[] = [
                'date' => $currentDate,
                'is_today' => $currentDate->isToday(),
                'appointments' => $appointmentsForDay,
                'appointments_by_hour' => $appointmentsByHour
            ];
        }
        
        // Déterminer les semaines précédente et suivante pour la navigation
        $previousWeek = $startOfWeek->copy()->subWeek();
        $nextWeek = $startOfWeek->copy()->addWeek();
        
        // Heures de travail (pour l'affichage du planning)
        $workingHours = range(8, 19); // De 8h à 19h
        
        return view('praticien.planning.week', compact(
            'week',
            'startOfWeek',
            'endOfWeek',
            'previousWeek',
            'nextWeek',
            'workingHours'
        ));
    }

    /**
     * Afficher le planning d'une journée spécifique.
     *
     * @return \Illuminate\Http\Response
     */
    public function day(Request $request)
    {
        // Déterminer la journée à afficher
        $date = $request->input('date') ? Carbon::parse($request->input('date')) : Carbon::now();
        
        // Récupérer tous les rendez-vous du praticien pour cette journée
        $appointments = Appointment::where('praticien_id', Auth::id())
            ->whereDate('date', $date->format('Y-m-d'))
            ->orderBy('time')
            ->get();
        
        // Regrouper les rendez-vous par heure
        $appointmentsByHour = [];
        foreach ($appointments as $appointment) {
            $hour = explode(':', $appointment->time)[0];
            if (!isset($appointmentsByHour[$hour])) {
                $appointmentsByHour[$hour] = [];
            }
            $appointmentsByHour[$hour][] = $appointment;
        }
        
        // Déterminer les jours précédent et suivant pour la navigation
        $previousDay = $date->copy()->subDay();
        $nextDay = $date->copy()->addDay();
        
        // Heures de travail (pour l'affichage du planning)
        $workingHours = range(8, 19); // De 8h à 19h
        
        return view('praticien.planning.day', compact(
            'date',
            'appointments',
            'appointmentsByHour',
            'previousDay',
            'nextDay',
            'workingHours'
        ));
    }
}