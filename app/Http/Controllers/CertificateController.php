<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    public function generate(Course $course)
    {
        $user = Auth::user();

        // Vérifier que l'étudiant est inscrit et a terminé le cours
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return back()->with('error', 'Vous n\'êtes pas inscrit à ce cours.');
        }

        // Créer ou récupérer le certificat
        $certificate = Certificate::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
        );

        $pdf = Pdf::loadView('certificates.certificate', compact('user', 'course', 'certificate'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('certificat_' . $user->name . '_' . $course->slug . '.pdf');
    }

    public function verify($uuid)
    {
        $certificate = Certificate::where('uuid', $uuid)
            ->with(['user', 'course'])
            ->firstOrFail();

        return view('certificates.verify', compact('certificate'));
    }
}