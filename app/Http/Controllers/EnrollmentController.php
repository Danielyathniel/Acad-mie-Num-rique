<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    // S'inscrire à un cours
    public function enroll(Course $course)
    {
        $existing = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'Vous êtes déjà inscrit à ce cours !');
        }

        Enrollment::create([
            'user_id'   => Auth::id(),
            'course_id' => $course->id,
            'status'    => 'active',
        ]);

        return redirect()->route('courses.show', $course->slug)
            ->with('success', 'Inscription réussie ! Bon apprentissage 🎉');
    }

    // Mes cours
    public function myCourses()
    {
        $enrollments = Enrollment::where('user_id', Auth::id())
            ->with('course')
            ->get();

        return view('enrollments.my-courses', compact('enrollments'));
    }
}