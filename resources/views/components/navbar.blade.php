@props(['username' => 'Guest'])

<div class="sidebar d-flex flex-column flex-shrink-0 p-3 text-white bg-dark-custom">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <div class="logo-box me-2 d-flex align-items-center justify-content-center">
            <i class="bi bi-hdd-network-fill text-success fs-4"></i>
        </div>
        <span class="fs-5 fw-bold">NetManage</span>
    </a>
    <hr class="border-secondary">
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-2">
            <a href="{{ route('dashboard', ['username' => $username]) }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active-link' : 'text-white-50' }}">
                <i class="bi bi-grid-1x2-fill me-2"></i>
                Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="nav-link {{ request()->routeIs('pengelolaan') ? 'active-link' : 'text-white-50' }}">
                <i class="bi bi-box-seam-fill me-2"></i>
                All Devices
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('profile', ['username' => $username]) }}" class="nav-link {{ request()->routeIs('profile') ? 'active-link' : 'text-white-50' }}">
                <i class="bi bi-person-fill me-2"></i>
                Profile
            </a>
        </li>
    </ul>
    <hr class="border-secondary">
    <div class="dropup">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ asset('images/avatar.png') }}" alt="" width="32" height="32" class="rounded-circle me-2 bg-secondary">
            <strong>{{ $username }}</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow mb-2" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="{{ route('profile', ['username' => $username]) }}">Settings</a></li>
            <li><a class="dropdown-item" href="{{ route('profile', ['username' => $username]) }}">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item bg-danger text-white fw-bold" href="{{ route('login') }}"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
        </ul>
    </div>
</div>
