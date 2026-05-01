<!DOCTYPE html>
<html>
<head>
    <title>Gestion utilisateurs - SUPER AGENT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Gestion des utilisateurs</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">Retour</a>
        
        <table class="table table-bordered">
            <thead>
                <table>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>
                            @if($user->email !== 'admin@academie.com')
                                <form method="POST" action="{{ route('admin.users.role', $user) }}" style="display:inline;">
                                    @csrf
                                    <select name="role" onchange="this.form.submit()" class="form-select form-select-sm">
                                        <option value="apprenant" {{ $user->role == 'apprenant' ? 'selected' : '' }}>Apprenant</option>
                                        <option value="professeur" {{ $user->role == 'professeur' ? 'selected' : '' }}>Professeur</option>
                                    </select>
                                </form>
                            @else
                                Admin
                            @endif
                        </td>
                        <td>
                            @if($user->status == 'pending')
                                <span class="badge bg-warning">En attente</span>
                            @elseif($user->status == 'approved')
                                <span class="badge bg-success">Validé</span>
                            @else
                                <span class="badge bg-danger">Rejeté</span>
                            @endif
                        </td>
                        <td>
                            @if($user->email !== 'admin@academie.com' && $user->status == 'pending')
                                <form method="POST" action="{{ route('admin.users.validate', $user) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Valider</button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.reject', $user) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Rejeter</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-danger">Déconnexion</button>
        </form>
    </div>
</body>
</html>