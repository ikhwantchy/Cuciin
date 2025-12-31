{{-- Admin Topbar Component --}}
<div class="admin-topbar">
    {{-- Left Section: Mobile Toggle Only (Title hidden - using page headers instead) --}}
    <div class="topbar-left">
        <button type="button" class="mobile-sidebar-toggle" id="mobileSidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        {{-- Title hidden to prevent double headers - each page has its own header card --}}
    </div>

    {{-- Center Section: Search Bar (hidden on mobile) --}}
    <div class="topbar-center">
        <div class="topbar-search">
            <i class="topbar-search-icon fas fa-search"></i>
            <input 
                type="text" 
                class="topbar-search-input" 
                id="topbarSearch"
                placeholder="Cari pesanan, pelanggan, atau layanan..."
            >
        </div>
    </div>

    {{-- Right Section: Actions + User --}}
    <div class="topbar-right">
        {{-- Time Filter Dropdown --}}
        <div class="dropdown">
            <button class="topbar-filter-btn" type="button" id="timeFilterDropdown" 
                    data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-calendar-day"></i>
                <span class="filter-text">Hari ini</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end topbar-dropdown" aria-labelledby="timeFilterDropdown">
                <li><a class="dropdown-item" href="#" data-time-filter="today">Hari ini</a></li>
                <li><a class="dropdown-item" href="#" data-time-filter="week">Minggu ini</a></li>
                <li><a class="dropdown-item" href="#" data-time-filter="month">Bulan ini</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" data-time-filter="custom">Pilih tanggal...</a></li>
            </ul>
        </div>

        {{-- User Dropdown --}}
        <div class="dropdown">
            <button class="topbar-user-btn" type="button" id="userDropdown" 
                    data-bs-toggle="dropdown" aria-expanded="false">
                <span class="user-name">{{ Auth::user()->name }}</span>
                <div class="user-avatar" style="border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    @if(Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
            </button>
            <div class="dropdown-menu dropdown-menu-end topbar-dropdown topbar-user-dropdown" aria-labelledby="userDropdown">
                <div class="user-dropdown-header">
                    <div class="user-dropdown-name">{{ Auth::user()->name }}</div>
                    <div class="user-dropdown-email">{{ Auth::user()->email }}</div>
                </div>
                <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                    <i class="fas fa-user fa-sm"></i>
                    Profil Saya
                </a>
                <a class="dropdown-item" href="#">
                    <i class="fas fa-cog fa-sm"></i>
                    Pengaturan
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
