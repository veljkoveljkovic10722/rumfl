<nav class="navbar navbar-expand-lg navbar-dark bg-dark-custom">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('storage/logo/istockphoto-1142611918-612x612.jpg') }}" alt="Rumfl Logo" height="40" class="me-2">
            <span class="fw-bold">Rumfl</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') || request()->routeIs('home.alias') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>Pocetna
                    </a>
                </li>
                @if(session('user'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <i class="bi bi-cpu me-1"></i>Proizvodi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        <i class="bi bi-envelope me-1"></i>Kontakt
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('autor') ? 'active' : '' }}" href="{{ route('autor') }}">
                        <i class="bi bi-person me-1"></i>Autor
                    </a>
                </li>
                @if(!session('user'))
                <li class="nav-item ms-lg-3">
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Prijava
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">
                        <i class="bi bi-person-plus me-1"></i>Registracija
                    </a>
                </li>
                @else
                <li class="nav-item dropdown ms-lg-3">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-check me-1"></i>{{ session('user')->ime ?? session('user')->email }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}">
                                <i class="bi bi-box-arrow-right me-2"></i>Odjavi se
                            </a>
                        </li>
                        @if(session("user")->isAdmin)
                            <li>
                                <a class="dropdown-item" href="{{ route('admin') }}">
                                    <i class="bi bi-gear-fill"></i>Admin panel
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                @endif
            </ul>
        </div>
    </div>
</nav>
