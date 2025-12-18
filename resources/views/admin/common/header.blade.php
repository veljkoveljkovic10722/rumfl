<header class="admin-header">
    <button class="toggle-btn d-md-none">
        <i class="bi bi-list"></i>
    </button>

    <div class="d-none d-md-block"></div>

    <div class="dropdown">
        <a href="#" class="admin-user-dropdown dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">

            <span>{{ session('user_name', 'Admin') }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
            <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-house me-2"></i>Pocetna</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Odjavi se</a></li>
        </ul>
    </div>
</header>
