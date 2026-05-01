<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Progress;
use App\Models\Enrollment;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    public function markComplete(Lesson $lesson)
    {
        $user = Auth::user();

        Progress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['completed' => true, 'completed_at' => now()]
        );

        // Vérifier si le cours est terminé
        $course = $lesson->section->course;
        $totalLessons = $course->sections->flatMap->lessons->count();
        $completedLessons = Progress::where('user_id', $user->id)
            ->whereIn('lesson_id', $course->sections->flatMap->lessons->pluck('id'))
            ->where('completed', true)
            ->count();

        if ($totalLessons > 0 && $completedLessons >= $totalLessons) {
            Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->update(['status' => 'completed', 'completed_at' => now()]);
        }

        return back()->with('success', 'Leçon marquée comme terminée ✅');
    }

    public function getCourseProgress($courseId)
    {
        $user = Auth::user();
        $course = \App\Models\Course::with('sections.lessons')->findOrFail($courseId);

        $totalLessons = $course->sections->flatMap->lessons->count();
        $completedLessons = Progress::where('user_id', $user->id)
            ->whereIn('lesson_id', $course->sections->flatMap->lessons->pluck('id'))
            ->where('completed', true)
            ->count();

        $percentage = $totalLessons > 0
            ? round(($completedLessons / $totalLessons) * 100)
            : 0;

        return response()->json([
            'total'      => $totalLessons,
            'completed'  => $completedLessons,
            'percentage' => $percentage,
        ]);
    }
}