<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - SUPER AGENT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Dashboard {{ ucfirst(auth()->user()->role) }}</h1>
        <p>Bienvenue {{ auth()->user()->name }} !</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Déconnexion</button>
        </form>
    </div>
</body>
</html>