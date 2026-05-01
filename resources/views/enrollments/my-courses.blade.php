@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Mes cours 📚</h1>

    @if($enrollments->isEmpty())
        <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
            Vous n'êtes inscrit à aucun cours pour le moment.
            <br>
            <a href="/" class="text-blue-600 hover:underline mt-2 inline-block">
                Découvrir les cours
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($enrollments as $enrollment)
                <div class="bg-white rounded-xl shadow p-6">
                    @if($enrollment->course->thumbnail)
                        <img src="{{ asset('storage/' . $enrollment->course->thumbnail) }}"
                             class="w-full h-40 object-cover rounded-lg mb-4">
                    @endif
                    <h2 class="font-bold text-gray-800">{{ $enrollment->course->title }}</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Inscrit le {{ $enrollment->enrolled_at->format('d/m/Y') }}
                    </p>
                    <a href="{{ route('courses.show', $enrollment->course->slug) }}"
                       class="mt-4 block text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                        Continuer le cours →
                    </a>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
    <a href="{{ route('bulletin') }}"
       class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-semibold">
        📄 Télécharger mon bulletin PDF
    </a>
</div>
    @endif
</div>
@endsection