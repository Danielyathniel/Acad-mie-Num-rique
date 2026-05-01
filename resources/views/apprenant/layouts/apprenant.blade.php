<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Académie Numérique | @yield('title')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-dark: #0B2B44;
            --accent-orange: #FFB347;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            margin: 0;
        }
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1a4a6f 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-header img {
            max-height: 60px;
            margin-bottom: 10px;
        }
        .sidebar-header h3 {
            font-size: 18px;
            margin: 5px 0 0;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .sidebar .nav-link.active {
            background: var(--accent-orange);
            color: var(--primary-dark);
            border-left: 3px solid white;
        }
        .sidebar .nav-link i {
            font-size: 1.2rem;
            width: 25px;
        }
        /* Main Content */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
        }
        /* Top Bar */
        .top-bar {
            background: white;
            padding: 12px 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--accent-orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--primary-dark);
            cursor: pointer;
        }
        /* Cards */
        .card-stat {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .card-stat:hover {
            transform: translateY(-3px);
        }
        /* Breadcrumb */
        .breadcrumb-custom {
            background: transparent;
            padding: 15px 0;
            margin: 0;
        }
        .breadcrumb-custom a {
            text-decoration: none;
            color: var(--primary-dark);
        }
        /* Info Grid */
        .info-grid {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #eef2f6;
        }
        .info-label {
            width: 200px;
            font-weight: 600;
            color: #4a5568;
        }
        .info-value {
            flex: 1;
            color: #2d3748;
        }
        /* Upload Photo */
        .photo-upload {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .photo-preview {
            width: 120px;
            height: 120px;
            background: var(--primary-dark);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .info-label {
                width: 130px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
        <h3>Académie Numérique</h3>
        <small>Espace Apprenant</small>
    </div>
    
    <nav>
        <a href="{{ route('apprenant.dashboard') }}" class="nav-link {{ request()->routeIs('apprenant.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('apprenant.notifications') }}" class="nav-link">
            <i class="bi bi-bell"></i> Mes Notifications
        </a>
        <a href="{{ route('apprenant.profil') }}" class="nav-link {{ request()->routeIs('apprenant.profil*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Gérer Mon Profil
        </a>
        <a href="{{ route('apprenant.statistiques') }}" class="nav-link">
            <i class="bi bi-graph-up"></i> Mes statistiques
        </a>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 15px 20px;">
        <a href="{{ route('apprenant.cours') }}" class="nav-link {{ request()->routeIs('apprenant.cours*') ? 'active' : '' }}">
            <i class="bi bi-book"></i> Mes Cours
        </a>
        <a href="{{ route('apprenant.examens') }}" class="nav-link {{ request()->routeIs('apprenant.examens*') ? 'active' : '' }}">
            <i class="bi bi-file-text"></i> Mes Examens
        </a>
        <a href="{{ route('apprenant.certificats') }}" class="nav-link">
            <i class="bi bi-award"></i> Certificats
        </a>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 15px 20px;">
        <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#profileModal">
            <i class="bi bi-person-circle"></i> Profile
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="nav-link" style="background: none; border: none; width: 100%; text-align: left;">
                <i class="bi bi-box-arrow-right"></i> Se Déconnecter
            </button>
        </form>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <!-- Top Bar -->
    <div class="top-bar">
        <button class="btn btn-link text-dark d-md-none" id="toggleSidebarBtn">
            <i class="bi bi-list fs-3"></i>
        </button>
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('apprenant.dashboard') }}">Accueil</a></li>
                @yield('breadcrumb')
            </ol>
        </nav>
        
        <div class="dropdown">
            <div class="user-avatar" data-bs-toggle="dropdown">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('apprenant.profil') }}"><i class="bi bi-person"></i> Mon profil</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-bell"></i> Notifications</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">Déconnexion</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Content -->
    <div class="container-fluid p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle sidebar on mobile
    document.getElementById('toggleSidebarBtn')?.addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('show');
    });
</script>
@stack('scripts')
</body>
</html>