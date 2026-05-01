@extends('admin.layouts.admin')

@section('title', 'Gestion des cours')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Gestion des cours</h1>
                    <p class="text-muted">Gérez tous les cours de la plateforme</p>
                </div>
                <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Nouveau cours
                </a>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="stat-card">
                <form method="GET" action="{{ route('admin.courses') }}" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Rechercher un cours..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Publiés</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillons</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="level" class="form-select">
                            <option value="">Tous les niveaux</option>
                            <option value="debutant" {{ request('level') == 'debutant' ? 'selected' : '' }}>Débutant</option>
                            <option value="intermediaire" {{ request('level') == 'intermediaire' ? 'selected' : '' }}>Intermédiaire</option>
                            <option value="avance" {{ request('level') == 'avance' ? 'selected' : '' }}>Avancé</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Liste des cours -->
    <div class="row">
        @forelse($courses as $course)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="stat-card h-100">
                <div class="position-relative">
                    @if($course->thumbnail)
                        <img src="{{ asset('storage/' . $course->thumbnail) }}" class="card-img-top" alt="{{ $course->title }}" style="height: 180px; width: 100%; object-fit: cover; border-radius: 10px;">
                    @else
                        <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 180px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="bi bi-book display-1 text-white"></i>
                        </div>
                    @endif
                    
                    <div class="position-absolute top-0 end-0 m-2">
                        @if($course->status == 'published')
                            <span class="badge bg-success">Publié</span>
                        @else
                            <span class="badge bg-warning">Brouillon</span>
                        @endif
                    </div>
                </div>
                
                <div class="mt-3">
                    <h5 class="mb-1">{{ $course->title }}</h5>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-person"></i> {{ $course->professor->name ?? 'Non assigné' }}
                    </p>
                    <p class="small text-muted">{{ Str::limit($course->description ?? 'Aucune description', 80) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-info">{{ ucfirst($course->level) }}</span>
                        <span class="small text-muted">
                            <i class="bi bi-clock"></i> {{ $course->duration ?? 'N/A' }} min
                        </span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="small text-muted">
                                <i class="bi bi-people"></i> {{ $course->enrollments->count() ?? 0 }} inscrits
                            </span>
                        </div>
                        <div>
                            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCourseModal{{ $course->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Suppression -->
        <div class="modal fade" id="deleteCourseModal{{ $course->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Êtes-vous sûr de vouloir supprimer le cours <strong>"{{ $course->title }}"</strong> ?
                        <p class="text-danger mt-2 small">Cette action est irréversible.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <form method="POST" action="{{ route('admin.courses.delete', $course) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="stat-card text-center py-5">
                <i class="bi bi-book display-1 text-muted"></i>
                <p class="mt-3 mb-0">Aucun cours trouvé</p>
                <a href="{{ route('admin.courses.create') }}" class="btn btn-primary mt-3">Créer un cours</a>
            </div>
        </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12">
            {{ $courses->links() }}
        </div>
    </div>
</div>
@endsection