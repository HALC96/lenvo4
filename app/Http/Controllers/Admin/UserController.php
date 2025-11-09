<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->when(request('search'), function($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->when(request('role'), function($query, $role) {
                $query->where('role', $role);
            })
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'praticien', 'client'])]
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user)
    {
        // Charger les données selon le rôle
        $data = compact('user');
        
        if ($user->role === 'praticien') {
            $data['appointments'] = Appointment::where('praticien_id', $user->id)
                ->with('user')
                ->orderBy('date', 'desc')
                ->orderBy('time', 'desc')
                ->paginate(10);
                
            $data['stats'] = [
                'total_appointments' => Appointment::where('praticien_id', $user->id)->count(),
                'pending_appointments' => Appointment::where('praticien_id', $user->id)->where('status', 'pending')->count(),
                'completed_appointments' => Appointment::where('praticien_id', $user->id)->where('status', 'completed')->count(),
                'patients_count' => Appointment::where('praticien_id', $user->id)->distinct('user_id')->count(),
                'notes_count' => Appointment::where('praticien_id', $user->id)->whereNotNull('notes')->where('notes', '!=', '')->count()
            ];
        } elseif ($user->role === 'client') {
            $data['appointments'] = Appointment::where('user_id', $user->id)
                ->with('praticien')
                ->orderBy('date', 'desc')
                ->orderBy('time', 'desc')
                ->paginate(10);
        }
        
        return view('admin.users.show', $data);
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => ['required', Rule::in(['admin', 'praticien', 'client'])],
            'profile_photo' => 'nullable|image|max:1024',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->hasFile('profile_photo')) {
            $user->updateProfilePhoto($request->file('profile_photo'));
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour avec succès !');
    }

    public function destroy(User $user)
    {
        if($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Afficher les rendez-vous d'un praticien
     */
    public function appointments(User $user, Request $request)
    {
        if ($user->role !== 'praticien') {
            abort(403, 'Cet utilisateur n\'est pas un praticien.');
        }

        $query = Appointment::with('user')
            ->where('praticien_id', $user->id);
        
        // Filtres
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('date', $request->date);
        }
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        $query->orderBy('date', 'desc')->orderBy('time', 'desc');
        
        $appointments = $query->paginate(15)->withQueryString();
        
        return view('admin.users.appointments', compact('user', 'appointments'));
    }

    /**
     * Afficher les patients d'un praticien
     */
    public function patients(User $user, Request $request)
    {
        if ($user->role !== 'praticien') {
            abort(403, 'Cet utilisateur n\'est pas un praticien.');
        }

        $patientIds = Appointment::where('praticien_id', $user->id)
            ->pluck('user_id')
            ->unique();
        
        $query = User::whereIn('id', $patientIds);
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        $query->orderBy('name');
        
        $patients = $query->paginate(15)->withQueryString();
        
        // Ajouter les stats pour chaque patient
        foreach ($patients as $patient) {
            $patient->appointments_count = Appointment::where('praticien_id', $user->id)
                ->where('user_id', $patient->id)
                ->count();
                
            $patient->last_appointment = Appointment::where('praticien_id', $user->id)
                ->where('user_id', $patient->id)
                ->orderBy('date', 'desc')
                ->orderBy('time', 'desc')
                ->first();
        }
        
        return view('admin.users.patients', compact('user', 'patients'));
    }

    /**
     * Afficher les notes d'un praticien
     */
    public function notes(User $user, Request $request)
    {
        if ($user->role !== 'praticien') {
            abort(403, 'Cet utilisateur n\'est pas un praticien.');
        }

        $query = Appointment::with('user')
            ->where('praticien_id', $user->id)
            ->whereNotNull('notes')
            ->where('notes', '!=', '');
        
        // Filtres
        if ($request->has('patient') && $request->patient != '') {
            $query->where('user_id', $request->patient);
        }
        
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('date', '<=', $request->date_to);
        }
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('notes', 'LIKE', "%{$search}%");
        }
        
        $query->orderBy('date', 'desc')->orderBy('time', 'desc');
        
        $notes = $query->paginate(15)->withQueryString();
        
        // Patients pour le filtre
        $patients = User::whereIn('id', function($query) use ($user) {
            $query->select('user_id')
                ->from('appointments')
                ->where('praticien_id', $user->id)
                ->whereNotNull('notes')
                ->where('notes', '!=', '');
        })->orderBy('name')->get();
        
        return view('admin.users.notes', compact('user', 'notes', 'patients'));
    }

    /**
     * Afficher le planning d'un praticien
     */
    public function planning(User $user, Request $request)
    {
        if ($user->role !== 'praticien') {
            abort(403, 'Cet utilisateur n\'est pas un praticien.');
        }

        $now = Carbon::now();
        $month = $request->input('month', $now->month);
        $year = $request->input('year', $now->year);
        
        $date = Carbon::createFromDate($year, $month, 1);
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();
        
        $appointments = Appointment::where('praticien_id', $user->id)
            ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->orderBy('date')
            ->orderBy('time')
            ->get();
        
        // Préparer le calendrier (logique similaire au PlanningController)
        $calendar = [];
        $firstDayOfWeek = $startOfMonth->dayOfWeek;
        if ($firstDayOfWeek == 0) $firstDayOfWeek = 7;
        
        $previousMonth = $date->copy()->subMonth();
        $daysInPreviousMonth = $previousMonth->daysInMonth;
        $daysInMonth = $date->daysInMonth;
        
        // Jours du mois précédent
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
        
        // Jours du mois courant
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
        
        // Jours du mois suivant
        $nextMonth = $date->copy()->addMonth();
        $totalDays = count($calendar);
        $remainingDays = 42 - $totalDays;
        
        for ($day = 1; $day <= $remainingDays; $day++) {
            $calendar[] = [
                'day' => $day,
                'month' => $nextMonth->month,
                'year' => $nextMonth->year,
                'current' => false,
                'appointments' => []
            ];
        }
        
        $previousMonthLink = [
            'month' => $date->copy()->subMonth()->month,
            'year' => $date->copy()->subMonth()->year
        ];
        
        $nextMonthLink = [
            'month' => $date->copy()->addMonth()->month,
            'year' => $date->copy()->addMonth()->year
        ];
        
        return view('admin.users.planning', compact(
            'user',
            'calendar',
            'date',
            'previousMonthLink',
            'nextMonthLink'
        ));
    }
}