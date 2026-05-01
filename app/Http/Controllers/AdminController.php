<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Certificate;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistiques globales
        $totalUsers = User::count();
        $pendingUsers = User::where('status', 'pending')->count();
        $totalCourses = Course::count();
        $totalCertificates = Certificate::count();
        
        // Répartition par rôle
        $apprenantsCount = User::where('role', 'apprenant')->count();
        $professeursCount = User::where('role', 'professeur')->count();
        $adminsCount = User::where('role', 'admin')->count();
        
        // Inscriptions des 7 derniers jours
        $registrationsLabels = [];
        $registrationsData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $registrationsLabels[] = $date->format('d/m');
            $registrationsData[] = User::whereDate('created_at', $date->toDateString())->count();
        }
        
        // Derniers utilisateurs
        $recentUsers = User::latest()->take(10)->get();
        
        return view('admin.dashboard.index', compact(
            'totalUsers', 'pendingUsers', 'totalCourses', 'totalCertificates',
            'apprenantsCount', 'professeursCount', 'adminsCount',
            'registrationsLabels', 'registrationsData', 'recentUsers'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query();
        
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }
        
        if ($request->role) {
            $query->where('role', $request->role);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $users = $query->latest()->paginate(15);
        
        return view('admin.dashboard.users', compact('users'));
    }

    public function validateUser(User $user)
    {
        $user->update(['status' => 'approved']);
        return back()->with('success', 'Utilisateur validé avec succès.');
    }

    public function rejectUser(User $user)
    {
        $user->update(['status' => 'rejected']);
        return back()->with('success', 'Utilisateur rejeté.');
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:apprenant,professeur']);
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Rôle mis à jour avec succès.');
    }

    public function courses()
    {
        $courses = Course::with('professor')->latest()->paginate(15);
        return view('admin.dashboard.courses', compact('courses'));
    }

    public function certificates()
    {
        $certificates = Certificate::with('user', 'course')->latest()->paginate(15);
        return view('admin.dashboard.certificates', compact('certificates'));
    }

    public function statistics()
    {
        // Statistiques avancées
        $totalRevenue = DB::table('payments')->where('status', 'completed')->sum('amount');
        $completedCourses = Enrollment::where('completed', true)->count();
        $averageProgress = Enrollment::avg('progress') ?? 0;
        
        return view('admin.dashboard.statistics', compact('totalRevenue', 'completedCourses', 'averageProgress'));
    }

    public function settings()
    {
        return view('admin.dashboard.settings');
    }

    public function updateSettings(Request $request)
    {
        // Logique de mise à jour des paramètres
        return back()->with('success', 'Paramètres mis à jour.');
    }

    public function profile()
{
    return view('admin.profile', ['user' => auth()->user()]);
}
public function validations()
{
    $pendingValidations = User::where('status', 'pending')->count();
    $approvedToday = User::where('status', 'approved')->whereDate('updated_at', today())->count();
    $rejectedToday = User::where('status', 'rejected')->whereDate('updated_at', today())->count();
    $pendingUsers = User::where('status', 'pending')->latest()->get();
    
    return view('admin.dashboard.validations', compact('pendingValidations', 'approvedToday', 'rejectedToday', 'pendingUsers'));
}

public function update(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'nullable|string',
        'poste' => 'nullable|string',
        'direction' => 'nullable|string',
        'role' => 'required|in:agent,evaluateur,directeur,admin',
        'status' => 'required|in:pending,approved,rejected',
    ]);
    
    $user->update($request->all());
    
    return back()->with('success', 'Agent modifié avec succès.');
}
}