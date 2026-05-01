@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $exam->title }}</h1>
        <p class="text-gray-600 mb-2">{{ $exam->description }}</p>
        <div class="flex gap-4 mb-6">
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                ⏱ {{ $exam->duration }} minutes
            </span>
            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">
                Note de passage : {{ $exam->pass_score }}/20
            </span>
        </div>

        <form method="POST" action="{{ route('exams.submit', $exam) }}">
            @csrf
            @foreach($questions as $index => $question)
                <div class="mb-6 p-4 border border-gray-200 rounded-lg">
                    <p class="font-semibold text-gray-800 mb-3">
                        {{ $index + 1 }}. {{ $question->question }}
                        <span class="text-sm text-gray-400">({{ $question->points }} pts)</span>
                    </p>

                    @if($question->type == 'qcm')
                        @foreach($question->options as $option)
                            <label class="flex items-center gap-2 mb-2 cursor-pointer">
                                <input type="radio" 
                                       name="answers[{{ $question->question }}]" 
                                       value="{{ $option }}">
                                <span>{{ $option }}</span>
                            </label>
                        @endforeach

                    @elseif($question->type == 'vrai_faux')
                        <label class="flex items-center gap-2 mb-2 cursor-pointer">
                            <input type="radio" name="answers[{{ $question->question }}]" value="Vrai">
                            <span>Vrai</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="answers[{{ $question->question }}]" value="Faux">
                            <span>Faux</span>
                        </label>

                    @else
                        <textarea name="answers[{{ $question->question }}]"
                                  rows="4"
                                  class="w-full border border-gray-300 rounded-lg p-3 mt-2"
                                  placeholder="Votre réponse ici..."></textarea>
                    @endif
                </div>
            @endforeach

            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-semibold">
                Soumettre ma copie 📨
            </button>
        </form>
    </div>
</div>
@endsection