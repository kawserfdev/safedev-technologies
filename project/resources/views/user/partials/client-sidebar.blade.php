<div class="sidebar-card">
    <div class="user-profile-box">
        <img src="{{ Auth::user()->photo ? asset_image('assets/images/users/'.Auth::user()->photo) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" class="user-avatar mb-3" alt="User">
        <h6 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h6>
        <span class="badge bg-light text-primary border px-3">Client</span>
    </div>
    <div class="py-3">
        <a href="{{ route('user.dashboard') }}" class="menu-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-table-columns"></i> Dashboard
        </a>
        <a href="{{ route('user.services.index') }}" class="menu-link {{ request()->routeIs('user.services.*') ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group"></i> My Services
        </a>
        @include('user.partials.digital-download-menu')
        <a href="{{ route('user.courses.index') }}" class="menu-link {{ request()->routeIs('user.courses.*') ? 'active' : '' }}">
            <i class="fa-solid fa-graduation-cap"></i> My Courses
        </a>
        <a href="{{ route('user.support') }}" class="menu-link {{ request()->routeIs('user.support') ? 'active' : '' }}">
            <i class="fa-solid fa-headset"></i> Support Tickets
        </a>
        <a href="{{ route('user.profile') }}" class="menu-link {{ request()->routeIs('user.profile') ? 'active' : '' }}">
            <i class="fa-solid fa-user-gear"></i> Profile Settings
        </a>
        <a href="{{ route('user.logout') }}" class="menu-link text-danger mt-4">
            <i class="fa-solid fa-right-from-bracket"></i> Log Out
        </a>
    </div>
</div>
