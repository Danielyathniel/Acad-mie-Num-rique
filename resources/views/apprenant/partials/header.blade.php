<div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm mb-4">
    <h5 class="mb-0">Bonjour, {{ auth()->user()->name ?? 'Apprenant' }} ! 👋</h5>
    
    <div class="dropdown">
        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
             style="width: 40px; height: 40px; cursor: pointer;" data-bs-toggle="dropdown">
            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </div>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('apprenant.profil') }}"><i class="bi bi-person"></i> Mon profil</a></li>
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