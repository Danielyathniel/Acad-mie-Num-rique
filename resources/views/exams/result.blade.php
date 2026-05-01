@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    <div class="bg-white rounded-xl shadow p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Résultat — {{ $exam->title }}
        </h1>

        {{-- Note --}}
        <div class="text-center p-8 rounded-xl mb-6
            {{ $submission->score >= $exam->pass_score ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
            <div class="text-6xl font-bold
                {{ $submission->score >= $exam->pass_score ? 'text-green-600' : 'text-red-600' }}">
                {{ $submission->score }}/20
            </div>
            <p class="mt-2 text-lg font-semibold
                {{ $submission->score >= $exam->pass_score ? 'text-green-700' : 'text-red-700' }}">
                {{ $submission->score >= $exam->pass_score ? '🎉 Félicitations, vous avez réussi !' : '😔 Vous n\'avez pas atteint la note de passage.' }}
            </p>
        </div>

        {{-- Feedback de l'IA --}}
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <h2 class="font-bold text-blue-800 mb-2">💬 Commentaires de l'IA :</h2>
            <p class="text-blue-700">{{ $submission->feedback }}</p>
        </div>

        <a href="{{ route('my-courses') }}"
           class="block text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
            Retour à mes cours
        </a>
    </div>
</div>
@endsection