@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-12 px-4">
    <div class="bg-white rounded-xl shadow p-8 text-center">
        <div class="text-6xl mb-4">✅</div>
        <h1 class="text-2xl font-bold text-green-600 mb-4">Certificat Valide !</h1>
        <p class="text-gray-600 mb-6">Ce certificat est authentique et a été délivré par Académie Numérique.</p>

        <div class="bg-gray-50 rounded-lg p-4 text-left">
            <div class="flex justify-between py-2 border-b">
                <span class="font-semibold text-gray-600">Étudiant :</span>
                <span>{{ $certificate->user->name }}</span>
            </div>
            <div class="flex justify-between py-2 border-b">
                <span class="font-semibold text-gray-600">Cours :</span>
                <span>{{ $certificate->course->title }}</span>
            </div>
            <div class="flex justify-between py-2">
                <span class="font-semibold text-gray-600">Date :</span>
                <span>{{ $certificate->issued_at->format('d/m/Y') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection