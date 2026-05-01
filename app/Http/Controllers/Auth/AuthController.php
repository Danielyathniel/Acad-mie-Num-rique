<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Traiter la connexion
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // Vérifier si l'utilisateur existe
        if (!$user) {
            return back()->with('error', 'Aucun compte trouvé avec cet email. Veuillez vous inscrire.');
        }

        // Vérifier le statut pour les non-admins
        if ($user->email !== 'admin@academie.com') {
            if ($user->status === 'pending') {
                return back()->with('error', 'Votre compte est en attente de validation par l\'administrateur. Veuillez patienter.');
            }
            
            if ($user->status === 'rejected') {
                return back()->with('error', 'Votre inscription a été refusée. Contactez l\'administrateur.');
            }
        }

        // Tentative de connexion
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Redirection selon le rôle
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'professeur') {
                return redirect()->route('professeur.dashboard');
            } else {
                return redirect()->route('apprenant.dashboard');
            }
        }

        return back()->with('error', 'Email ou mot de passe incorrect.');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}