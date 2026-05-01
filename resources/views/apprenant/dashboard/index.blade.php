@extends('apprenant.layouts.apprenant')

@section('title', 'Tableau de bord')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <h2 class="text-primary">{{ $totalCourses ?? 0 }}</h2>
            <p class="text-muted">Cours inscrits</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <h2 class="text-success">{{ $completedVideos ?? 0 }}/{{ $totalVideos ?? 0 }}</h2>
            <p class="text-muted">Vidéos vues</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <h2 class="text-warning">{{ $totalCertificates ?? 0 }}</h2>
            <p class="text-muted">Certificats</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <h2 class="text-info">{{ $totalHours ?? 0 }}h</h2>
            <p class="text-muted">Temps d'apprentissage</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="stat-card">
            <h5>📊 Progression globale</h5>
            <div class="d-flex justify-content-between mb-1">
                <span>{{ $globalProgress ?? 0 }}% complété</span>
            </div>
            <div class="progress-bar-custom">
                <div class="progress-fill" style="width: {{ $globalProgress ?? 0 }}%"></div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="stat-card">
            <h5>📚 Mes cours en cours</h5>
            @forelse($ongoingCourses ?? [] as $item)
            <div class="border-bottom pb-2 mb-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $item->course->title ?? 'Cours' }}</strong>
                        <p class="small text-muted mb-0">Progression: {{ $item->progress ?? 0 }}%</p>
                    </div>
                    <a href="#" class="btn btn-sm btn-primary">Continuer</a>
                </div>
                <div class="progress-bar-custom mt-1">
                    <div class="progress-fill" style="width: {{ $item->progress ?? 0 }}%"></div>
                </div>
            </div>
            @empty
            <p class="text-muted text-center">Aucun cours en cours. Commencez à apprendre !</p>
            @endforelse
        </div>
    </div>
</div>
@endsection