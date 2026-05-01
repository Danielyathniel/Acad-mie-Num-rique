<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout(Course $course)
    {
        if ($course->price == 0) {
            $this->enrollStudent($course);
            return redirect()->route('courses.show', $course->slug)
                ->with('success', 'Inscription réussie ! Bon apprentissage 🎉');
        }
        return view('payments.checkout', compact('course'));
    }

    public function process(Request $request, Course $course)
    {
        $request->validate([
            'phone' => 'required|string|min:8',
        ]);

        // Simulation du paiement en mode développement
        Payment::create([
            'user_id'        => Auth::id(),
            'course_id'      => $course->id,
            'transaction_id' => 'DEV_' . uniqid(),
            'amount'         => $course->price,
            'phone'          => $request->phone,
            'status'         => 'approved',
        ]);

        $this->enrollStudent($course);

        return redirect()->route('my-courses')
            ->with('success', 'Paiement réussi ! Vous êtes maintenant inscrit 🎉');
    }

    public function callback(Request $request)
    {
        return redirect('/')->with('success', 'Paiement traité !');
    }

    private function enrollStudent(Course $course)
    {
        Enrollment::firstOrCreate([
            'user_id'   => Auth::id(),
            'course_id' => $course->id,
        ], [
            'status' => 'active',
        ]);
    }
}