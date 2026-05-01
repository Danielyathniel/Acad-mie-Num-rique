<?php

namespace App\Http\Controllers;

use App\Models\ExamSubmission;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class BulletinController extends Controller
{
    public function generate($userId = null)
    {
        $user = $userId ? User::findOrFail($userId) : Auth::user();

        // Récupérer toutes les soumissions corrigées de l'étudiant
        $submissions = ExamSubmission::where('user_id', $user->id)
            ->where('status', 'corrige')
            ->with('exam.course')
            ->get();

        // Calculer la moyenne
        $moyenne = $submissions->count() > 0
            ? round($submissions->avg('score'), 2)
            : 0;

        // Mention
        $mention = match(true) {
            $moyenne >= 18 => 'Très Bien',
            $moyenne >= 15 => 'Bien',
            $moyenne >= 12 => 'Assez Bien',
            $moyenne >= 10 => 'Passable',
            default        => 'Insuffisant',
        };

        $pdf = Pdf::loadView('bulletins.bulletin', compact(
            'user', 'submissions', 'moyenne', 'mention'
        ))->setPaper('A4', 'portrait');

        return $pdf->download('bulletin_' . $user->name . '.pdf');
    }
}