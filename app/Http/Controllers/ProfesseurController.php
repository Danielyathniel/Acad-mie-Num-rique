<?php

namespace App\Http\Controllers;

class ProfesseurController extends Controller
{
    public function dashboard()
    {
        return view('professeur.dashboard');
    }
}