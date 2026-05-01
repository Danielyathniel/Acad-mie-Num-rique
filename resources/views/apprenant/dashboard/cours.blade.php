@extends('apprenant.layouts.apprenant')

@section('title', 'Mes cours')

@section('breadcrumb')
<li class="breadcrumb-item active">Mes cours</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card-stat">
            <h4><i class="bi bi-book"></i> Mes matières</h4>
            <p class="text-muted">Choisissez une matière pour commencer à apprendre</p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Matière SVT -->
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-success rounded-circle p-3 me-3">
                    <i class="bi bi-tree text-white fs-4"></i>
                </div>
                <h5 class="mb-0">SVT</h5>
            </div>
            <p class="text-muted small">Sciences de la Vie et de la Terre</p>
            <div class="mt-3">
                <a href="{{ route('apprenant.matiere', 'svt') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-play-circle"></i> Suivre cours
                </a>
                <a href="#" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-camera-video"></i> Cours en direct
                </a>
            </div>
        </div>
    </div>
    
    <!-- Matière PCT -->
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-info rounded-circle p-3 me-3">
                    <i class="bi bi-flask text-white fs-4"></i>
                </div>
                <h5 class="mb-0">PCT</h5>
            </div>
            <p class="text-muted small">Physique-Chimie-Technologie</p>
            <div class="mt-3">
                <a href="{{ route('apprenant.matiere', 'pct') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-play-circle"></i> Suivre cours
                </a>
                <a href="#" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-camera-video"></i> Cours en direct
                </a>
            </div>
        </div>
    </div>
    
    <!-- Matière Mathématiques -->
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-danger rounded-circle p-3 me-3">
                    <i class="bi bi-calculator text-white fs-4"></i>
                </div>
                <h5 class="mb-0">Mathématiques</h5>
            </div>
            <p class="text-muted small">Calcul, Algèbre, Géométrie</p>
            <div class="mt-3">
                <a href="{{ route('apprenant.matiere', 'maths') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-play-circle"></i> Suivre cours
                </a>
                <a href="#" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-camera-video"></i> Cours en direct
                </a>
            </div>
        </div>
    </div>
    
    <!-- Matière Philosophie -->
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-secondary rounded-circle p-3 me-3">
                    <i class="bi bi-brain text-white fs-4"></i>
                </div>
                <h5 class="mb-0">Philosophie</h5>
            </div>
            <p class="text-muted small">Réflexion, Argumentation</p>
            <div class="mt-3">
                <a href="{{ route('apprenant.matiere', 'philo') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-play-circle"></i> Suivre cours
                </a>
                <a href="#" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-camera-video"></i> Cours en direct
                </a>
            </div>
        </div>
    </div>
    
    <!-- Matière Histoire-Géographie -->
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-warning rounded-circle p-3 me-3">
                    <i class="bi bi-globe text-dark fs-4"></i>
                </div>
                <h5 class="mb-0">Histoire-Géographie</h5>
            </div>
            <p class="text-muted small">Civilisations, Cartographie</p>
            <div class="mt-3">
                <a href="{{ route('apprenant.matiere', 'hg') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-play-circle"></i> Suivre cours
                </a>
                <a href="#" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-camera-video"></i> Cours en direct
                </a>
            </div>
        </div>
    </div>
    
    <!-- Matière Anglais -->
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary rounded-circle p-3 me-3">
                    <i class="bi bi-chat-dots text-white fs-4"></i>
                </div>
                <h5 class="mb-0">Anglais</h5>
            </div>
            <p class="text-muted small">Langue anglaise</p>
            <div class="mt-3">
                <a href="{{ route('apprenant.matiere', 'anglais') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-play-circle"></i> Suivre cours
                </a>
                <a href="#" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-camera-video"></i> Cours en direct
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Section Cours en ligne (Zoom/WhatsApp) -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-stat">
            <h5><i class="bi bi-camera-video-fill"></i> Cours en ligne</h5>
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="alert alert-info">
                        <i class="bi bi-zoom"></i> <strong>Cours Zoom</strong><br>
                        <small>Rejoignez les cours en direct via Zoom</small>
                        <div class="mt-2">
                            <button class="btn btn-sm btn-info" onclick="window.open('https://zoom.us/join', '_blank')">
                                <i class="bi bi-box-arrow-up-right"></i> Rejoindre Zoom
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-success">
                        <i class="bi bi-whatsapp"></i> <strong>Cours WhatsApp</strong><br>
                        <small>Suivez les cours sur nos groupes WhatsApp</small>
                        <div class="mt-2">
                            <button class="btn btn-sm btn-success" onclick="window.open('https://chat.whatsapp.com/', '_blank')">
                                <i class="bi bi-whatsapp"></i> Rejoindre WhatsApp
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection