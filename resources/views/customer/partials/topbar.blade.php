{{-- Customer Topbar Component --}}
<div class="customer-topbar">
    {{-- Left Section: Mobile Toggle + Page Title --}}
    <div class="customer-topbar-left">
        <button type="button" class="mobile-sidebar-toggle" id="mobileSidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h1 class="customer-topbar-title">
            @yield('page-title', 'Dashboard')
        </h1>
    </div>

    {{-- Right Section: User --}}
    <div class="customer-topbar-right">
        {{-- User Dropdown --}}
        <div class="dropdown">
            <button class="customer-topbar-user-btn" type="button" id="userDropdown" 
                    data-bs-toggle="dropdown" aria-expanded="false">
                <span class="user-name">{{ Auth::user()->name }}</span>
                <div class="customer-user-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </button>
            <div class="dropdown-menu dropdown-menu-end topbar-dropdown" aria-labelledby="userDropdown">
                <div class="user-dropdown-header">
                    <div class="user-dropdown-name">{{ Auth::user()->name }}</div>
                    <div class="user-dropdown-email">{{ Auth::user()->email }}</div>
                </div>
                <a class="dropdown-item" href="{{ route('customer.profile.edit') }}">
                    <i class="fas fa-user fa-sm"></i>
                    Profil Saya
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt fa-sm"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
