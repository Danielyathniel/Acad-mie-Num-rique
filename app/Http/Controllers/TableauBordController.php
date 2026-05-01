<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TableauBordController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match($user->role) {
            'admin'      => redirect('/admin'),
            'professeur' => view('dashboards.professeur', compact('user')),
            default      => view('dashboards.apprenant', compact('user')),
        };
    }

    public function apprenant()
    {
        $user = Auth::user();
        return view('dashboards.apprenant', compact('user'));
    }

    public function professeur()
    {
        $user = Auth::user();
        return view('dashboards.professeur', compact('user'));
    }
}