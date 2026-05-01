@extends('admin.layouts.admin')

@section('title', 'Gestion des certificats')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Gestion des certificats</h1>
            <p class="text-muted">Gérez tous les certificats délivrés</p>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total certificats</p>
                        <h3 class="mb-0">{{ $totalCertificates ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-award"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Ce mois</p>
                        <h3 class="mb-0">{{ $monthlyCertificates ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Taux d'obtention</p>
                        <h3 class="mb-0">{{ $completionRate ?? 0 }}%</h3>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-graph-up"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Paramètres</p>
                        <h3 class="mb-0">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#settingsModal">
                                <i class="bi bi-gear"></i> Configurer
                            </button>
                        </h3>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-sliders"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des certificats -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Étudiant</th>
                                <th>Cours</th>
                                <th>Date d'obtention</th>
                                <th>Score</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($certificates as $certificate)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $certificate->user->name }}</strong><br>
                                    <small class="text-muted">{{ $certificate->user->email }}</small>
                                </td>
                                <td>{{ $certificate->course->title }}</td>
                                <td>{{ $certificate->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($certificate->score)
                                        <span class="badge bg-success">{{ $certificate->score }}%</span>
                                    @else
                                        <span class="badge bg-secondary">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($certificate->status == 'active')
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-danger">Révoqué</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('certificates.download', $certificate) }}" class="btn btn-sm btn-info" target="_blank">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger" onclick="revokeCertificate({{ $certificate->id }})">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-award display-4 text-muted"></i>
                                    <p class="mt-2">Aucun certificat délivré pour le moment</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $certificates->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Paramètres -->
<div class="modal fade" id="settingsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Paramètres des certificats</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.certificates.settings') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Conditions d'obtention</label>
                        <select name="condition_type" class="form-select">
                            <option value="100">100% des vidéos vues</option>
                            <option value="80">80% de progression</option>
                            <option value="exam">Réussite examen (≥ 60%)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Signature numérique</label>
                        <input type="text" name="signature" class="form-control" placeholder="Nom du signataire">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function revokeCertificate(id) {
    if(confirm('Êtes-vous sûr de vouloir révoquer ce certificat ?')) {
        fetch(`/admin/certificates/${id}/revoke`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(() => location.reload());
    }
}
</script>
@endpush