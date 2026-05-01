@extends('admin.layouts.admin')

@section('title', 'Validation des inscriptions')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Validation</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0">Validation des inscriptions</h1>
            <p class="text-muted">Validez ou rejetez les demandes d'inscription des agents</p>
        </div>
    </div>

    <!-- Nombre de demandes en attente -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card text-center bg-warning bg-opacity-10 border border-warning">
                <h1 class="display-4 text-warning mb-0">{{ $pendingValidations ?? 0 }}</h1>
                <p class="text-muted mb-0">Demandes en attente</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center bg-success bg-opacity-10 border border-success">
                <h1 class="display-4 text-success mb-0">{{ $approvedToday ?? 0 }}</h1>
                <p class="text-muted mb-0">Validées aujourd'hui</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center bg-danger bg-opacity-10 border border-danger">
                <h1 class="display-4 text-danger mb-0">{{ $rejectedToday ?? 0 }}</h1>
                <p class="text-muted mb-0">Rejetées aujourd'hui</p>
            </div>
        </div>
    </div>

    <!-- Liste des demandes en attente -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                @if(($pendingValidations ?? 0) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Matricule</th>
                                    <th>Photo</th>
                                    <th>Nom & Prénoms</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Poste demandé</th>
                                    <th>Date d'inscription</th>
                                    <th colspan="2">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingUsers as $user)
                                <tr>
                                    <td><code>{{ str_pad($user->id, 7, '0', STR_PAD_LEFT) }}</code></td>
                                    <td>
                                        <div class="avatar-sm" style="width: 40px; height: 40px; background: #6c757d; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    </td>
                                    <td><strong>{{ $user->name }}</strong></td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>{{ $user->poste ?? 'Non spécifié' }}</td>
                                    <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success" onclick="validateUser({{ $user->id }})" title="Valider">
                                            <i class="bi bi-check-lg"></i> Valider
                                        </button>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $user->id }}" title="Rejeter">
                                            <i class="bi bi-x-lg"></i> Rejeter
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Rejet -->
                                <div class="modal fade" id="rejectModal{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Rejeter l'inscription</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="{{ route('admin.users.reject', $user) }}">
                                                @csrf
                                                <div class="modal-body">
                                                    <p>Êtes-vous sûr de vouloir rejeter l'inscription de <strong>{{ $user->name }}</strong> ?</p>
                                                    <div class="mb-3">
                                                        <label class="form-label">Motif du rejet (optionnel)</label>
                                                        <textarea name="reason" class="form-control" rows="3" placeholder="Expliquez la raison du rejet..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-danger">Confirmer le rejet</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="bi bi-check-circle display-1 text-success"></i>
                                        <h5 class="mt-3">Aucune demande en attente</h5>
                                        <p class="text-muted">Toutes les inscriptions ont été traitées.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle-fill display-1 text-success"></i>
                        <h4 class="mt-3">Vous n'avez aucune demande d'inscription en attente.</h4>
                        <p class="text-muted">Toutes les inscriptions ont été traitées.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Script pour validation AJAX -->
@push('scripts')
<script>
function validateUser(userId) {
    if(confirm('Êtes-vous sûr de vouloir valider cette inscription ?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/users/${userId}/validate`;
        form.style.display = 'none';
        
        const csrf = document.createElement('input');
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush

<style>
    .breadcrumb {
        background: transparent;
        padding: 0;
    }
    .breadcrumb-item a {
        text-decoration: none;
        color: #00467F;
    }
</style>
@endsection