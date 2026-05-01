<div class="top-bar">
    <button class="toggle-sidebar" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>
    
    <div class="user-menu">
        <div class="dropdown">
            <button class="btn btn-link text-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <div class="user-avatar d-inline-block me-2">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <span>{{ auth()->user()->name ?? 'Administrateur' }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="#" onclick="return false;">
                        <i class="bi bi-person"></i> {{ auth()->user()->name }}
                        <br><small class="text-muted">{{ auth()->user()->email }}</small>
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>