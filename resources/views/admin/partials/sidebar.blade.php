<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('assets/img/logoSA.png') }}" alt="Logo">
        <h3>Académie Numérique</h3>
        <span class="small">Administration</span>
    </div>
    
    <nav class="nav flex-column mt-4">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Tableau de bord</span>
        </a>
        <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Utilisateurs</span>
        </a>
        <a href="{{ route('admin.validations') }}" class="nav-link {{ request()->routeIs('admin.validations*') ? 'active' : '' }}">
    <i class="bi bi-check2-circle"></i>
    <span>Validation des inscriptions</span>
    @if($pendingCount ?? 0 > 0)
        <span class="badge bg-danger rounded-pill ms-auto">{{ $pendingCount }}</span>
    @endif
</a>
        <a href="{{ route('admin.courses') }}" class="nav-link {{ request()->routeIs('admin.courses*') ? 'active' : '' }}">
            <i class="bi bi-book"></i>
            <span>Cours</span>
        </a>
        <a href="{{ route('admin.exams') }}" class="nav-link {{ request()->routeIs('admin.exams*') ? 'active' : '' }}">
            <i class="bi bi-file-text"></i>
            <span>Examens</span>
        </a>
        <a href="{{ route('admin.certificates') }}" class="nav-link {{ request()->routeIs('admin.certificates*') ? 'active' : '' }}">
            <i class="bi bi-award"></i>
            <span>Certificats</span>
        </a>
        <a href="{{ route('admin.statistics') }}" class="nav-link {{ request()->routeIs('admin.statistics*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i>
            <span>Statistiques</span>
        </a>
        <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Paramètres</span>
        </a>
        <hr class="bg-light">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link text-danger" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </nav>
</div>