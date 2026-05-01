<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamSubmission;
use App\Services\AIGradingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function show(Exam $exam)
    {
        $questions = $exam->questions()->orderBy('order')->get();
        return view('exams.show', compact('exam', 'questions'));
    }

   public function submit(Request $request, Exam $exam)
{
    $answers = $request->input('answers', []);

    $submission = ExamSubmission::create([
        'exam_id'  => $exam->id,
        'user_id'  => Auth::id(),
        'answers'  => $answers,
        'status'   => 'en_attente',
    ]);

    $ai = new AIGradingService();
    $result = $ai->gradeExam(
        $answers,
        $exam->correction ?? '',
        $exam->title,
        $exam->correction_pdf,
        $exam->bareme
    );

    $submission->update([
        'score'    => $result['score'],
        'feedback' => $result['feedback'],
        'status'   => 'corrige',
    ]);

    return redirect()->route('exams.result', $submission->id)
        ->with('success', 'Votre copie a été corrigée par l\'IA !');
}

    public function result(ExamSubmission $submission)
    {
        $exam = $submission->exam;
        return view('exams.result', compact('submission', 'exam'));
    }
}