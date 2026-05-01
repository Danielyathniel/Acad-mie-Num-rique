@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        @if($course->thumbnail)
            <img src="{{ asset('storage/' . $course->thumbnail) }}" 
                 class="w-full h-64 object-cover rounded-lg mb-4">
        @endif

        <h1 class="text-3xl font-bold text-gray-800">{{ $course->title }}</h1>
        <p class="text-gray-600 mt-2">{{ $course->description }}</p>

        <div class="flex gap-4 mt-4">
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                {{ ucfirst($course->level) }}
            </span>
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                {{ $course->price == 0 ? 'Gratuit' : $course->price . ' FCFA' }}
            </span>
        </div>

        @auth
            @php
                $enrolled = \App\Models\Enrollment::where('user_id', auth()->id())
                    ->where('course_id', $course->id)->exists();
            @endphp

       @if(!$enrolled)
    <a href="{{ route('payments.checkout', $course) }}"
       class="mt-6 block text-center bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
        S'inscrire à ce cours —
        {{ $course->price == 0 ? 'Gratuit' : number_format($course->price, 0, ',', ' ') . ' FCFA' }}
    </a>
@endif
        @endauth

       @if($enrolled)
    <div class="mt-4">
        <a href="{{ route('courses.exam', $course->slug) }}"
           class="block text-center bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 font-semibold">
            📝 Passer l'examen
        </a>
    </div>
@endif 
    </div>

    <div class="mt-4">
    <a href="{{ route('certificates.generate', $course) }}"
       class="block text-center bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold">
        🏆 Télécharger mon certificat
    </a>
</div>

    {{-- Sections et leçons --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-bold mb-4">Contenu du cours</h2>
        @foreach($course->sections as $section)
            <div class="mb-4">
                <h3 class="font-semibold text-gray-700 bg-gray-50 p-3 rounded-lg">
                    {{ $section->title }}
                </h3>
                <ul class="mt-2 space-y-2">
                    @foreach($section->lessons as $lesson)
                        <li class="flex items-center gap-3 p-2 pl-6">
                            @if($lesson->type == 'video')
                                🎥
                            @elseif($lesson->type == 'pdf')
                                📄
                            @else
                                📝
                            @endif
                            <span>{{ $lesson->title }}</span>
                            <span class="text-sm text-gray-400">{{ $lesson->duration }} min</span>
                            @if($lesson->is_free)
                                <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded">Gratuit</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

</div>
@endsection