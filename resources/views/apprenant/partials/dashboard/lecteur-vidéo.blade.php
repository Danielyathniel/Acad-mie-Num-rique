@extends('apprenant.layouts.apprenant')

@section('title', 'Lecture vidéo')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="stat-card">
                <!-- Lecteur vidéo -->
                <div class="position-relative">
                    <video id="videoPlayer" class="w-100" controls 
                           {{ $course->level == 'college' || $course->level == 'lycee' ? 'autoplay' : '' }}
                           style="border-radius: 12px;">
                        <source src="{{ asset($currentVideo->path ?? 'videos/sample.mp4') }}" type="video/mp4">
                        Votre navigateur ne supporte pas la vidéo.
                    </video>
                </div>
                
                <div class="mt-3">
                    <h4>{{ $currentVideo->title ?? 'Titre de la vidéo' }}</h4>
                    <p class="text-muted">{{ $currentVideo->description ?? 'Description de la vidéo' }}</p>
                </div>
                
                <!-- Navigation entre vidéos -->
                <div class="d-flex justify-content-between mt-4">
                    @if($prevVideo)
                    <a href="{{ route('apprenant.lecteur', ['course' => $course, 'video' => $prevVideo]) }}" class="btn btn-outline-primary">
                        <i class="bi bi-chevron-left"></i> Vidéo précédente
                    </a>
                    @else
                    <div></div>
                    @endif
                    
                    @if($nextVideo)
                    <a href="{{ route('apprenant.lecteur', ['course' => $course, 'video' => $nextVideo]) }}" class="btn btn-primary" id="nextVideoBtn">
                        Vidéo suivante <i class="bi bi-chevron-right"></i>
                    </a>
                    @else
                    <a href="{{ route('apprenant.cours.detail', $course) }}" class="btn btn-success">
                        <i class="bi bi-trophy"></i> Terminer le cours
                    </a>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="stat-card">
                <h5 class="mb-3">📋 Chapitres du cours</h5>
                <div class="list-group">
                    @foreach($videos as $index => $video)
                    <a href="{{ route('apprenant.lecteur', ['course' => $course, 'video' => $video]) }}" 
                       class="list-group-item list-group-item-action {{ $currentVideo->id == $video->id ? 'active' : '' }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-{{ $video->watched ? 'check-circle-fill text-success' : 'play-circle' }} me-2"></i>
                                {{ $index + 1 }}. {{ $video->title }}
                            </div>
                            <span class="badge bg-secondary">{{ $video->duration ?? 'N/A' }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            
            <div class="stat-card mt-3">
                <h5 class="mb-3">📊 Progression du cours</h5>
                <div class="text-center">
                    <h2 class="display-4 text-primary">{{ $courseProgress ?? 0 }}%</h2>
                    <div class="progress-bar-custom mt-2">
                        <div class="progress-fill" style="width: {{ $courseProgress ?? 0 }}%"></div>
                    </div>
                    <p class="small text-muted mt-2">
                        {{ $completedVideos ?? 0 }}/{{ $totalVideos ?? 0 }} vidéos complétées
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const video = document.getElementById('videoPlayer');
    const nextBtn = document.getElementById('nextVideoBtn');
    
    // Auto-enchaînement pour Collège et Lycée
    @if($course->level == 'college' || $course->level == 'lycee')
        video.addEventListener('ended', function() {
            if(nextBtn) {
                window.location.href = nextBtn.href;
            }
        });
    @endif
    
    // Marquer la vidéo comme vue après 80% de visionnage
    let markedAsWatched = false;
    video.addEventListener('timeupdate', function() {
        if(!markedAsWatched && (video.currentTime / video.duration) >= 0.8) {
            markedAsWatched = true;
            // Appel AJAX pour marquer la vidéo comme vue
            fetch('{{ route("apprenant.video.watched", $currentVideo) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ watched: true })
            });
        }
    });
</script>
@endpush