@extends('admin.layouts.admin')

@section('title', 'Liste des Apprenants')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Liste des Apprenants</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0">Liste des Apprenants</h1>
            <p class="text-muted">Gérez tous les apprenants de la plateforme</p>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="stat-card">
                <form method="GET" action="{{ route('admin.users') }}" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small">Nom / Email</label>
                        <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Statut</label>
                        <select name="status" class="form-select">
                            <option value="">Tous</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Actif</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Rôle</label>
                        <select name="role" class="form-select">
                            <option value="">Tous</option>
                            <option value="apprenant" {{ request('role') == 'apprenant' ? 'selected' : '' }}>Apprenants</option>
                            <option value="professeur" {{ request('role') == 'professeur' ? 'selected' : '' }}>Professeurs</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateurs</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filtrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card text-center">
                <h2 class="text-primary mb-0">{{ $totalUsers ?? 0 }}</h2>
                <p class="text-muted small">Total Apprenants</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center">
                <h2 class="text-success mb-0">{{ $activeUsers ?? 0 }}</h2>
                <p class="text-muted small">Actifs</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center">
                <h2 class="text-warning mb-0">{{ $pendingUsers ?? 0 }}</h2>
                <p class="text-muted small">En attente</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center">
                <h2 class="text-danger mb-0">{{ $inactiveUsers ?? 0 }}</h2>
                <p class="text-muted small">Inactifs</p>
            </div>
        </div>
    </div>

    <!-- Tableau des apprenants -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Photo</th>
                                <th>Nom & Prénoms</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Statut</th>
                                <th>Rôle</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="avatar-sm" style="width: 40px; height: 40px; background: {{ $user->role == 'admin' ? '#dc3545' : ($user->role == 'professeur' ? '#17a2b8' : '#28a745') }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                </td>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td>
                                    @if($user->status == 'pending')
                                        <span class="badge bg-warning">En attente</span>
                                    @elseif($user->status == 'approved')
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-danger">Inactif</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'professeur' ? 'info' : 'primary') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal Modifier (le modal pour modifier, sans détails) -->
                            <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title">Modifier l'apprenant</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('admin.users.update', $user) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Nom complet</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Téléphone</label>
                                                    <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Rôle</label>
                                                    <select name="role" class="form-select">
                                                        <option value="apprenant" {{ $user->role == 'apprenant' ? 'selected' : '' }}>Apprenant</option>
                                                        <option value="professeur" {{ $user->role == 'professeur' ? 'selected' : '' }}>Professeur</option>
                                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Statut</label>
                                                    <select name="status" class="form-select">
                                                        <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                                        <option value="approved" {{ $user->status == 'approved' ? 'selected' : '' }}>Actif</option>
                                                        <option value="rejected" {{ $user->status == 'rejected' ? 'selected' : '' }}>Inactif</option>
                                                    </select>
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
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-people display-1 text-muted"></i>
                                    <p class="mt-2">Aucun apprenant trouvé</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3 d-flex justify-content-end">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .breadcrumb {
        background: transparent;
        padding: 0;
    }
    .breadcrumb-item a {
        text-decoration: none;
        color: #00467F;
    }
    .table th {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table td {
        font-size: 13px;
        vertical-align: middle;
    }
</style>
@endsection