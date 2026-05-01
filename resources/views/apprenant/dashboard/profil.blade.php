@extends('apprenant.layouts.apprenant')

@section('title', 'Gérer mon profil')

@section('breadcrumb')
<li class="breadcrumb-item active">Détail de l'Agent</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Upload Photo -->
        <div class="photo-upload">
            <div class="photo-preview">
                <i class="bi bi-person-circle"></i>
            </div>
            <h6>Choisir un fichier</h6>
            <div class="alert alert-light text-center py-2">
                <i class="bi bi-upload"></i> Aucun fichier n'a été sélectionné
            </div>
            <button class="btn btn-outline-primary btn-sm w-100" onclick="document.getElementById('photoInput').click()">
                <i class="bi bi-camera"></i> Mettre à jour la photo
            </button>
            <input type="file" id="photoInput" style="display: none;" accept="image/*">
        </div>
        
        <!-- Modifier Button -->
        <div class="info-grid text-center">
            <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="bi bi-pencil"></i> Modifier
            </button>
        </div>
    </div>
    
    <div class="col-md-8">
        <!-- Informations Générales -->
        <div class="info-grid">
            <h5 class="mb-3"><i class="bi bi-person-badge"></i> Informations Générales</h5>
            <div class="info-row">
                <div class="info-label">Matricule :</div>
                <div class="info-value">{{ str_pad(auth()->user()->id, 8, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Nom & Prénoms :</div>
                <div class="info-value">{{ auth()->user()->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Date de Naissance :</div>
                <div class="info-value">{{ auth()->user()->birth_date ?? 'Non renseigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Lieu de Naissance :</div>
                <div class="info-value">{{ auth()->user()->birth_place ?? 'Non renseigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Sexe :</div>
                <div class="info-value">{{ auth()->user()->gender ?? 'Non renseigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Téléphone :</div>
                <div class="info-value">{{ auth()->user()->phone ?? 'Non renseigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Adresse :</div>
                <div class="info-value">{{ auth()->user()->address ?? 'Non renseigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email :</div>
                <div class="info-value">{{ auth()->user()->email }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Statut :</div>
                <div class="info-value">
                    @if(auth()->user()->status == 'approved')
                        <span class="badge bg-success">Actif</span>
                    @else
                        <span class="badge bg-warning">En attente</span>
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Rôle :</div>
                <div class="info-value">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        
        <!-- Informations Professionnelles -->
        <div class="info-grid">
            <h5 class="mb-3"><i class="bi bi-briefcase"></i> Informations Scolaires</h5>
            <div class="info-row">
                <div class="info-label">Niveau :</div>
                <div class="info-value">{{ auth()->user()->level ?? 'Non renseigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Classe :</div>
                <div class="info-value">{{ auth()->user()->class ?? 'Non renseigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Série :</div>
                <div class="info-value">{{ auth()->user()->series ?? 'Non renseigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Établissement :</div>
                <div class="info-value">{{ auth()->user()->school ?? 'Non renseigné' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Modifier -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Modifier mon profil</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('apprenant.profil.update') }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nom complet</label>
                                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Adresse</label>
                                <input type="text" name="address" class="form-control" value="{{ auth()->user()->address }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Date de naissance</label>
                                <input type="date" name="birth_date" class="form-control" value="{{ auth()->user()->birth_date }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Lieu de naissance</label>
                                <input type="text" name="birth_place" class="form-control" value="{{ auth()->user()->birth_place }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Sexe</label>
                                <select name="gender" class="form-select">
                                    <option value="Masculin" {{ auth()->user()->gender == 'Masculin' ? 'selected' : '' }}>Masculin</option>
                                    <option value="Féminin" {{ auth()->user()->gender == 'Féminin' ? 'selected' : '' }}>Féminin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Niveau</label>
                                <select name="level" class="form-select">
                                    <option value="6ème" {{ auth()->user()->level == '6ème' ? 'selected' : '' }}>6ème</option>
                                    <option value="5ème" {{ auth()->user()->level == '5ème' ? 'selected' : '' }}>5ème</option>
                                    <option value="4ème" {{ auth()->user()->level == '4ème' ? 'selected' : '' }}>4ème</option>
                                    <option value="3ème" {{ auth()->user()->level == '3ème' ? 'selected' : '' }}>3ème</option>
                                    <option value="2nde" {{ auth()->user()->level == '2nde' ? 'selected' : '' }}>2nde</option>
                                    <option value="1ère" {{ auth()->user()->level == '1ère' ? 'selected' : '' }}>1ère</option>
                                    <option value="Tle" {{ auth()->user()->level == 'Tle' ? 'selected' : '' }}>Tle</option>
                                </select>
                            </div>
                        </div>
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
    document.getElementById('photoInput')?.addEventListener('change', function(e) {
        if(e.target.files.length > 0) {
            alert('Photo sélectionnée: ' + e.target.files[0].name);
        }
    });
</script>
@endpush