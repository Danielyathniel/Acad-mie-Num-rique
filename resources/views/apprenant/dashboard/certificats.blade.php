@extends('apprenant.layouts.apprenant')

@section('title', 'Mes certificats')

@section('content')
<div class="stat-card">
    <h5>🏆 Mes certificats</h5>
    
    @forelse($certificates ?? [] as $certificate)
    <div class="border-bottom pb-3 mb-3">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h6>{{ $certificate->course->title ?? 'Cours' }}</h6>
                <p class="small text-muted">Obtenu le {{ $certificate->created_at->format('d/m/Y') }}</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="#" class="btn btn-sm btn-success">Télécharger PDF</a>
            </div>
        </div>
    </div>
    @empty
    <p class="text-muted text-center">Aucun certificat obtenu pour le moment.</p>
    @endforelse
</div>
@endsection