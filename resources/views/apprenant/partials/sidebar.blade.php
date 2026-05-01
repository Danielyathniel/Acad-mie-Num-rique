<div class="sidebar p-3">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="max-height: 50px;">
        <h5 class="mt-2">Académie Numérique</h5>
    </div>
    
    <nav class="nav flex-column">
        <a href="{{ route('apprenant.dashboard') }}" class="nav-link text-white {{ request()->routeIs('apprenant.dashboard') ? 'bg-warning text-dark' : '' }}">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>
        <a href="{{ route('apprenant.cours') }}" class="nav-link text-white {{ request()->routeIs('apprenant.cours*') ? 'bg-warning text-dark' : '' }}">
            <i class="bi bi-book"></i> Mes cours
        </a>
        <a href="https://academie-composition.onrender.com/accueil/" class="nav-link text-white" target="_blank">
            <i class="bi bi-file-text"></i> Mes Examens
            <i class="bi bi-box-arrow-up-right ms-1 small"></i>
        </a>
        <a href="{{ route('apprenant.certificats') }}" class="nav-link text-white {{ request()->routeIs('apprenant.certificats*') ? 'bg-warning text-dark' : '' }}">
            <i class="bi bi-award"></i> Certificats
        </a>
        <a href="{{ route('apprenant.profil') }}" class="nav-link text-white {{ request()->routeIs('apprenant.profil*') ? 'bg-warning text-dark' : '' }}">
            <i class="bi bi-person"></i> Mon profil
        </a>
        <hr class="bg-light">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-white text-start w-100">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </button>
        </form>
    </nav>
</div>