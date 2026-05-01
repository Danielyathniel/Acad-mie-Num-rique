@extends('apprenant.layouts.apprenant')

@section('title', 'Mes cours')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">📚 Mes cours</h1>
            <p class="text-muted">Continuez votre apprentissage où vous vous êtes arrêté</p>
        </div>
    </div>

    <!-- Filtres par niveau -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card">
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-sm btn-outline-primary filter-btn active" data-level="all">Tous</button>
                    <button class="btn btn-sm btn-outline-primary filter-btn" data-level="maternelle">Maternelle</button>
                    <button class="btn btn-sm btn-outline-primary filter-btn" data-level="primaire">Primaire</button>
                    <button class="btn btn-sm btn-outline-primary filter-btn" data-level="college">Collège</button>
                    <button class="btn btn-sm btn-outline-primary filter-btn" data-level="lycee">Lycée</button>
                    <button class="btn btn-sm btn-outline-primary filter-btn" data-level="universite">Université</button>
                    <button class="btn btn-sm btn-outline-primary filter-btn" data-level="formation">Formation pro</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des cours -->
    <div class="row" id="coursesList">
        @forelse($courses as $course)
        <div class="col-md-6 col-lg-4 mb-4 course-item" data-level="{{ $course->level }}">
            <div class="stat-card h-100">
                <div class="position-relative">
                    @if($course->thumbnail)
                        <img src="{{ asset('storage/' . $course->thumbnail) }}" class="card-img-top" alt="{{ $course->title }}" style="height: 180px; width: 100%; object-fit: cover; border-radius: 12px;">
                    @else
                        <div class="bg-primary d-flex align-items-center justify-content-center" style="height: 180px; border-radius: 12px;">
                            <i class="bi bi-book display-1 text-white opacity-50"></i>
                        </div>
                    @endif
                    <span class="position-absolute top-0 end-0 m-2 badge bg-{{ $course->level == 'college' || $course->level == 'lycee' ? 'warning' : 'secondary' }}">
                        {{ ucfirst($course->level) }}
                    </span>
                </div>
                
                <div class="mt-3">
                    <h5 class="mb-2">{{ $course->title }}</h5>
                    <p class="small text-muted">{{ Str::limit($course->description ?? 'Aucune description', 80) }}</p>
                    
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Progression</span>
                            <span class="fw-bold">{{ $course->progress ?? 0 }}%</span>
                        </div>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width: {{ $course->progress ?? 0 }}%"></div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="small text-muted">
                            <i class="bi bi-clock"></i> {{ $course->duration ?? 'N/A' }} min
                        </span>
                        <a href="{{ route('apprenant.cours.detail', $course) }}" class="btn btn-sm btn-primary">
                            {{ ($course->progress ?? 0) > 0 ? 'Continuer' : 'Commencer' }}
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="stat-card text-center py-5">
                <i class="bi bi-book display-1 text-muted"></i>
                <h5 class="mt-3">Aucun cours pour le moment</h5>
                <p class="text-muted">Explorez notre catalogue et commencez à apprendre !</p>
                <a href="{{ route('cours') }}" class="btn btn-primary">Découvrir les cours</a>
            </div>
        </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    // Filtrage par niveau
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const level = this.dataset.level;
            
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            document.querySelectorAll('.course-item').forEach(item => {
                if(level === 'all' || item.dataset.level === level) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush