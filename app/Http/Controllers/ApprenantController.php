<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprenantController extends Controller
{
    public function dashboard()
    {
        return view('apprenant.dashboard.index');
    }
    
    public function profil()
    {
        return view('apprenant.dashboard.profil');
    }
    
    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string',
            'gender' => 'nullable|string',
            'level' => 'nullable|string',
        ]);
        
        $user->update($request->all());
        
        return back()->with('success', 'Profil mis à jour avec succès.');
    }
    
    public function cours()
    {
        return view('apprenant.dashboard.cours');
    }
    
    public function matiere($matiere)
    {
        // Données fictives pour l'exemple
        $videos = [
            ['title' => 'Introduction au cours', 'description' => 'Présentation générale', 'path' => 'videos/sample.mp4'],
            ['title' => 'Leçon 1', 'description' => 'Première partie du cours', 'path' => 'videos/sample.mp4'],
        ];
        
        $documents = [
            ['title' => 'Cours PDF', 'description' => 'Résumé du cours', 'path' => 'documents/cours.pdf'],
        ];
        
        $progress = 65;
        
        return view('apprenant.dashboard.matiere', compact('matiere', 'videos', 'documents', 'progress'));
    }
    
    public function examen($matiere)
    {
        // Questions fictives pour l'exemple
        $questions = [
            [
                'id' => 1,
                'text' => 'Quelle est la capitale du Bénin ?',
                'options' => ['Cotonou', 'Porto-Novo', 'Parakou', 'Abomey']
            ],
            [
                'id' => 2,
                'text' => '2 + 2 = ?',
                'options' => ['3', '4', '5', '6']
            ],
        ];
        
        $matiereSlug = $matiere;
        
        return view('apprenant.dashboard.examen', compact('matiere', 'matiereSlug', 'questions'));
    }
    
    public function soumettreExamen(Request $request, $matiere)
    {
        // Traitement des réponses
        // Sauvegarde en base de données
        
        return redirect()->route('apprenant.examen', $matiere)->with('exam_submitted', true);
    }
    
    public function notifications()
    {
        return view('apprenant.dashboard.notifications');
    }
    
    public function statistiques()
    {
        return view('apprenant.dashboard.statistiques');
    }
    
    public function certificats()
    {
        return view('apprenant.dashboard.certificats');
    }

    public function examens()
{
    // Rediriger vers la plateforme externe
    return redirect('https://academie-composition.onrender.com/accueil/');
}
}