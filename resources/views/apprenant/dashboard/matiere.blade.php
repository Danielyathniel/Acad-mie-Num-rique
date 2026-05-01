@extends('apprenant.layouts.apprenant')

@section('title', $matiere . ' - Cours')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('apprenant.cours') }}">Mes cours</a></li>
<li class="breadcrumb-item active">{{ ucfirst($matiere) }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- Vidéos -->
        <div class="card-stat mb-4">
            <h5><i class="bi bi-play-circle"></i> Cours vidéos</h5>
            @forelse($videos ?? [] as $video)
            <div class="border-bottom pb-3 mb-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h6>{{ $video['title'] }}</h6>
                        <p class="text-muted small">{{ $video['description'] ?? '' }}</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#videoModal{{ $loop->index }}">
                            <i class="bi bi-play-fill"></i> Regarder
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Modal Vidéo -->
            <div class="modal fade" id="videoModal{{ $loop->index }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $video['title'] }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <video class="w-100" controls>
                                <source src="{{ asset($video['path']) }}" type="video/mp4">
                                Votre navigateur ne supporte pas la vidéo.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-muted">Aucune vidéo disponible pour le moment.</p>
            @endforelse
        </div>
        
        <!-- Documents texte -->
        <div class="card-stat">
            <h5><i class="bi bi-file-text"></i> Documents texte</h5>
            @forelse($documents ?? [] as $doc)
            <div class="border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-file-pdf text-danger"></i> {{ $doc['title'] }}
                        <p class="small text-muted mb-0">{{ $doc['description'] ?? '' }}</p>
                    </div>
                    <a href="{{ asset($doc['path']) }}" class="btn btn-sm btn-outline-primary" download>
                        <i class="bi bi-download"></i> Télécharger
                    </a>
                </div>
            </div>
            @empty
            <p class="text-muted">Aucun document disponible.</p>
            @endforelse
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Progression -->
        <div class="card-stat mb-4">
            <h5><i class="bi bi-graph-up"></i> Ma progression</h5>
            <h2 class="text-primary text-center">{{ $progress ?? 0 }}%</h2>
            <div class="progress-bar-custom">
                <div class="progress-fill" style="width: {{ $progress ?? 0 }}%"></div>
            </div>
        </div>
        
        <!-- Lien cours en direct -->
        <div class="card-stat">
            <h5><i class="bi bi-camera-video"></i> Cours en direct</h5>
            <div class="text-center">
                <button class="btn btn-info w-100 mb-2" onclick="window.open('https://zoom.us/join', '_blank')">
                    <i class="bi bi-zoom"></i> Rejoindre Zoom
                </button>
                <button class="btn btn-success w-100" onclick="window.open('https://chat.whatsapp.com/', '_blank')">
                    <i class="bi bi-whatsapp"></i> Groupe WhatsApp
                </button>
            </div>
        </div>
    </div>
</div>
@endsection