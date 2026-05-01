@extends('admin.layouts.admin')

@section('title', 'Statistiques')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Statistiques</h1>
            <p class="text-muted">Analyse des performances de la plateforme</p>
        </div>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Chiffre d'affaires</p>
                        <h3 class="mb-0">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }} FCFA</h3>
                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i> +12% vs mois dernier
                        </small>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Taux de complétion</p>
                        <h3 class="mb-0">{{ number_format($completionRate ?? 0, 1) }}%</h3>
                        <small class="text-success">Objectif: 75%</small>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Temps moyen / cours</p>
                        <h3 class="mb-0">{{ number_format($avgTimePerCourse ?? 0, 1) }}h</h3>
                        <small class="text-muted">2.5h objectif</small>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-clock"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Taux de satisfaction</p>
                        <h3 class="mb-0">{{ number_format($satisfactionRate ?? 0, 1) }}%</h3>
                        <small class="text-success">⭐⭐⭐⭐⭐</small>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-heart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="stat-card">
                <h5 class="mb-3">Évolution des inscriptions (12 mois)</h5>
                <canvas id="yearlyRegistrations" height="250"></canvas>
            </div>
        </div>
        
        <div class="col-md-6 mb-3">
            <div class="stat-card">
                <h5 class="mb-3">Top 5 des cours les plus suivis</h5>
                <canvas id="topCourses" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="stat-card">
                <h5 class="mb-3">Répartition des niveaux</h5>
                <canvas id="levelsDistribution" height="250"></canvas>
            </div>
        </div>
        
        <div class="col-md-6 mb-3">
            <div class="stat-card">
                <h5 class="mb-3">Progression mensuelle</h5>
                <canvas id="monthlyProgress" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Export -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card text-center">
                <a href="{{ route('admin.statistics.export') }}" class="btn btn-primary">
                    <i class="bi bi-download"></i> Exporter les statistiques (PDF)
                </a>
                <a href="{{ route('admin.statistics.export.excel') }}" class="btn btn-success">
                    <i class="bi bi-file-excel"></i> Exporter (Excel)
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Graphique inscriptions annuelles
    const ctx1 = document.getElementById('yearlyRegistrations').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: {!! json_encode($months ?? []) !!},
            datasets: [{
                label: 'Inscriptions',
                data: {{ json_encode($monthlyRegistrations ?? []) }},
                backgroundColor: '#00467F',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    // Top cours
    const ctx2 = document.getElementById('topCourses').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: {!! json_encode($topCoursesLabels ?? []) !!},
            datasets: [{
                label: 'Nombre d\'inscriptions',
                data: {{ json_encode($topCoursesData ?? []) }},
                backgroundColor: '#28a745',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y'
        }
    });

    // Niveaux
    const ctx3 = document.getElementById('levelsDistribution').getContext('2d');
    new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: ['Débutant', 'Intermédiaire', 'Avancé'],
            datasets: [{
                data: {{ json_encode($levelsData ?? [0, 0, 0]) }},
                backgroundColor: ['#28a745', '#ffc107', '#dc3545']
            }]
        }
    });

    // Progression mensuelle
    const ctx4 = document.getElementById('monthlyProgress').getContext('2d');
    new Chart(ctx4, {
        type: 'line',
        data: {
            labels: {!! json_encode($months ?? []) !!},
            datasets: [{
                label: 'Taux de complétion (%)',
                data: {{ json_encode($completionData ?? []) }},
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                tension: 0.3,
                fill: true
            }]
        }
    });
</script>
@endpush