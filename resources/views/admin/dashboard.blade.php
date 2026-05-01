<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - SUPER AGENT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Dashboard Administrateur</h1>
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">En attente</h5>
                        <p class="card-text display-4">{{ $pendingUsers }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total utilisateurs</h5>
                        <p class="card-text display-4">{{ $totalUsers }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Apprenants</h5>
                        <p class="card-text display-4">{{ $apprenants }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Professeurs</h5>
                        <p class="card-text display-4">{{ $professeurs }}</p>
                    </div>
                </div>
            </div>
        </div>
        <a href="{{ route('admin.users') }}" class="btn btn-primary">Gérer les utilisateurs</a>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger">Déconnexion</button>
        </form>
    </div>
</body>
</html>