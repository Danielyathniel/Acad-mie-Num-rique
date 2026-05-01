@extends('apprenant.layouts.apprenant')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <!-- Bienvenue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card" style="background: linear-gradient(135deg, var(--primary-dark), var(--primary-light)); color: white;">
                <h2 class="mb-2">Bonjour, {{ auth()->user()->name ?? 'Apprenant' }} ! 👋</h2>
                <p class="mb-0 opacity-75">Continuez votre apprentissage, vous êtes sur la bonne voie !</p>
            </div>
        </div>
    </div>

    <!-- Statistiques Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card text-center">
                <i class="bi bi-book fs-1 text-primary"></i>
                <h3 class="mt-2 mb-0">{{ $totalCourses ?? 0 }}</h3>
                <p class="text-muted small">Cours inscrits</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card text-center">
                <i class="bi bi-play-circle fs-1 text-success"></i>
                <h3 class="mt-2 mb-0">{{ $completedVideos ?? 0 }}/{{ $totalVideos ?? 0 }}</h3>
                <p class="text-muted small">Vidéos complétées</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card text-center">
                <i class="bi bi-award fs-1 text-warning"></i>
                <h3 class="mt-2 mb-0">{{ $totalCertificates ?? 0 }}</h3>
                <p class="text-muted small">Certificats obtenus</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card text-center">
                <i class="bi bi-clock fs-1 text-info"></i>
                <h3 class="mt-2 mb-0">{{ $totalHours ?? 0 }}h</h3>
                <p class="text-muted small">Temps d'apprentissage</p>
            </div>
        </div>
    </div>

    <!-- Progression globale -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Progression globale</h5>
                    <span class="fw-bold text-primary">{{ $globalProgress ?? 0 }}%</span>
                </div>
                <div class="progress-bar-custom">
                    <div class="progress-fill" style="width: {{ $globalProgress ?? 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique et Dernier certificat -->
    <div class="row mb-4">
        <div class="col-md-7 mb-3">
            <div class="stat-card">
                <h5 class="mb-3">Évolution de votre progression</h5>
                <canvas id="progressChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-5 mb-3">
            <div class="stat-card">
                <h5 class="mb-3">🏆 Dernier certificat obtenu</h5>
                @if($lastCertificate)
                    <div class="text-center py-3">
                        <i class="bi bi-award-fill display-1 text-warning"></i>
                        <h5 class="mt-2">{{ $lastCertificate->course->title ?? 'Cours' }}</h5>
                        <p class="text-muted small">Obtenu le {{ $lastCertificate->created_at->format('d/m/Y') }}</p>
                        <a href="{{ route('apprenant.certificats') }}" class="btn btn-sm btn-primary">Voir tous</a>
                    </div>
                @else
                    <p class="text-muted text-center py-4">Aucun certificat pour le moment</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Cours en cours -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">📚 Vos cours en cours</h5>
                    <a href="{{ route('apprenant.cours') }}" class="btn btn-sm btn-primary">Voir tous</a>
                </div>
                
                @forelse($ongoingCourses ?? [] as $course)
                <div class="chapter-card {{ $course->progress == 100 ? 'completed' : '' }}">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h6 class="mb-1">{{ $course->title }}</h6>
                            <p class="text-muted small mb-0">{{ $course->description ?? 'Aucune description' }}</p>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="small text-muted">Progression:</span>
                                <div class="progress-bar-custom flex-grow-1">
                                    <div class="progress-fill" style="width: {{ $course->progress ?? 0 }}%"></div>
                                </div>
                                <span class="small fw-bold">{{ $course->progress ?? 0 }}%</span>
                            </div>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="{{ route('apprenant.cours.detail', $course) }}" class="btn btn-sm btn-primary">
                                Continuer <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="bi bi-book display-1 text-muted"></i>
                    <p class="mt-2">Vous n'êtes inscrit à aucun cours.</p>
                    <a href="{{ route('cours') }}" class="btn btn-primary">Découvrir les cours</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Graphique de progression
    const ctx = document.getElementById('progressChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($progressLabels ?? ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin']) !!},
            datasets: [{
                label: 'Progression (%)',
                data: {{ json_encode($progressData ?? [0, 10, 25, 40, 60, 75]) }},
                borderColor: '#FFB347',
                backgroundColor: 'rgba(255, 179, 71, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#FFB347',
                pointBorderColor: '#fff',
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Progression (%)'
                    }
                }
            }
        }
    });
</script>
@endpush