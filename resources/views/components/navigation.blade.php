{{-- resources/views/components/navigation.blade.php --}}

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg top-navbar">
    <div class="container-fluid">
        <!-- Sidebar Toggle untuk Mobile -->
        <button class="sidebar-toggle mobile-only me-3" id="sidebarToggleMobile" type="button">
            <i class="bi bi-list"></i>
        </button>
        
        <!-- Logo/Brand -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-cloud-fill text-primary"></i>
            <span class="fw-bold desktop-only">Peternakan Domba</span>
            <span class="fw-bold mobile-only">Domba</span>
        </a>
        
        <!-- Right side items -->
        <div class="d-flex align-items-center">
            <!-- Desktop: Current Date -->
            <div class="desktop-only me-3">
                <span class="text-muted">
                    <i class="bi bi-calendar"></i>
                    {{ now()->format('d/m/Y') }}
                </span>
            </div>
            
            <!-- Mobile: Current page title -->
            <div class="mobile-only me-2">
                <span class="navbar-text fw-bold text-truncate" style="max-width: 150px;">
                    @yield('title', 'Dashboard')
                </span>
            </div>
            
            <!-- User dropdown -->
            <div class="dropdown">
                <button class="btn btn-link text-decoration-none dropdown-toggle" 
                        type="button" id="userDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i class="bi bi-person-circle"></i>
                    <span class="desktop-only ms-1">{{ Str::limit(Auth::user()->name, 15) }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                    <li>
                        <div class="dropdown-item-text">
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <i class="bi bi-person-circle fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Login sebagai</small>
                                    <strong>{{ Auth::user()->name }}</strong>
                                    <div class="mt-1">
                                        @if(Auth::user()->isAdmin())
                                            <span class="badge bg-danger">Administrator</span>
                                        @else
                                            <span class="badge bg-success">Owner</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2"></i> My Profile
                        </a>
                    </li>
                    @if(Auth::user()->isAdmin())
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-shield-lock me-2"></i> Admin Panel
                        </a>
                    </li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Overlay untuk mobile sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar untuk Desktop -->
<aside class="sidebar-desktop desktop-only">
    <!-- User Info -->
    <div class="user-info">
        <div class="d-flex align-items-center">
            <div class="me-2">
                <i class="bi bi-person-circle" style="font-size: 2rem;"></i>
            </div>
            <div>
                <div class="fw-bold">{{ Auth::user()->name }}</div>
                <div class="user-role">
                    @if(Auth::user()->isAdmin())
                        <span class="badge bg-danger">Administrator</span>
                    @else
                        <span class="badge bg-success">Peternak</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="nav flex-column mt-3">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
           href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        
        <div class="sidebar-section">
            <small class="sidebar-section-title">MANAJEMEN DOMBA</small>
        </div>
        
        <a class="nav-link {{ request()->routeIs('domba.index') ? 'active' : '' }}" 
           href="{{ route('domba.index') }}">
            <i class="bi bi-list-ul"></i> Daftar Domba
        </a>
        <a class="nav-link {{ request()->routeIs('domba.create') ? 'active' : '' }}" 
           href="{{ route('domba.create') }}">
            <i class="bi bi-plus-circle"></i> Tambah Domba
        </a>
        
        <div class="sidebar-section mt-3">
            <small class="sidebar-section-title">LAPORAN & DATA</small>
        </div>
        
        <a class="nav-link {{ request()->routeIs('domba.laporan') ? 'active' : '' }}" 
           href="{{ route('domba.laporan') }}">
            <i class="bi bi-clipboard-data"></i> Laporan Bobot
        </a>
        
        @if(Auth::check() && Auth::user()->isAdmin())
        <div class="sidebar-section mt-3">
            <small class="sidebar-section-title">ADMINISTRASI</small>
        </div>
        
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
           href="{{ route('admin.dashboard') }}">
            <i class="bi bi-shield-lock"></i> Admin Panel
        </a>
        @endif
        
        <div class="sidebar-section mt-3">
            <small class="sidebar-section-title">AKUN</small>
        </div>
        
        <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" 
           href="{{ route('profile.edit') }}">
            <i class="bi bi-person-circle"></i> My Profile
        </a>
    </nav>
    
    <!-- Quick Stats (Desktop only) -->
    <div class="sidebar-stats">
        <div class="stat-item">
            <small class="text-muted">Total Domba</small>
            <div class="fw-bold">{{ \App\Models\Domba::count() }}</div>
        </div>
        <div class="stat-item">
            <small class="text-muted">Terdokumentasi</small>
            <div class="fw-bold">
                {{ \App\Models\Domba::has('rekamBobots')->count() }}
            </div>
        </div>
    </div>
</aside>

<!-- Sidebar untuk Mobile -->
<aside class="sidebar-mobile" id="sidebarMobile">
    <!-- User Info -->
    <div class="user-info">
        <div class="d-flex align-items-center">
            <div class="me-2">
                <i class="bi bi-person-circle" style="font-size: 2rem;"></i>
            </div>
            <div>
                <div class="fw-bold">{{ Auth::user()->name }}</div>
                <div class="user-role">
                    @if(Auth::user()->isAdmin())
                        <span class="badge bg-danger">Administrator</span>
                    @else
                        <span class="badge bg-success">Peternak</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="nav flex-column mt-3">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
           href="{{ route('dashboard') }}" onclick="closeMobileSidebar()">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        
        <div class="sidebar-section">
            <small class="sidebar-section-title">MANAJEMEN DOMBA</small>
        </div>
        
        <a class="nav-link {{ request()->routeIs('domba.index') ? 'active' : '' }}" 
           href="{{ route('domba.index') }}" onclick="closeMobileSidebar()">
            <i class="bi bi-list-ul"></i> Daftar Domba
        </a>
        <a class="nav-link {{ request()->routeIs('domba.create') ? 'active' : '' }}" 
           href="{{ route('domba.create') }}" onclick="closeMobileSidebar()">
            <i class="bi bi-plus-circle"></i> Tambah Domba
        </a>
        
        <div class="sidebar-section mt-3">
            <small class="sidebar-section-title">LAPORAN & DATA</small>
        </div>
        
        <a class="nav-link {{ request()->routeIs('domba.laporan') ? 'active' : '' }}" 
           href="{{ route('domba.laporan') }}" onclick="closeMobileSidebar()">
            <i class="bi bi-clipboard-data"></i> Laporan Bobot
        </a>
        
        @if(Auth::check() && Auth::user()->isAdmin())
        <div class="sidebar-section mt-3">
            <small class="sidebar-section-title">ADMINISTRASI</small>
        </div>
        
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
           href="{{ route('admin.dashboard') }}" onclick="closeMobileSidebar()">
            <i class="bi bi-shield-lock"></i> Admin Panel
        </a>
        @endif
        
        <div class="sidebar-section mt-3">
            <small class="sidebar-section-title">AKUN</small>
        </div>
        
        <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" 
           href="{{ route('profile.edit') }}" onclick="closeMobileSidebar()">
            <i class="bi bi-person-circle"></i> My Profile
        </a>
        
        <hr class="bg-light my-3">
        
        <form method="POST" action="{{ route('logout') }}" id="logoutFormMobile">
            @csrf
            <button type="submit" class="nav-link text-start w-100 border-0 bg-transparent" 
                    onclick="closeMobileSidebar()">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </nav>
    
    <!-- Quick Stats untuk Mobile -->
    <div class="sidebar-stats-mobile">
        <div class="row g-1">
            <div class="col-6">
                <div class="stat-card">
                    <small>Total Domba</small>
                    <div class="fw-bold">{{ \App\Models\Domba::count() }}</div>
                </div>
            </div>
            <div class="col-6">
                <div class="stat-card">
                    <small>Terdokumentasi</small>
                    <div class="fw-bold">
                        {{ \App\Models\Domba::has('rekamBobots')->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Footer Navigation -->
<nav class="mobile-footer">
    <a href="{{ route('dashboard') }}" 
       class="mobile-footer-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}"
       title="Dashboard">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    
    <a href="{{ route('domba.index') }}" 
       class="mobile-footer-btn {{ request()->routeIs('domba.index') ? 'active' : '' }}"
       title="Daftar Domba">
        <i class="bi bi-list-ul"></i>
        <span>Domba</span>
    </a>
    
    <a href="{{ route('domba.create') }}" 
       class="mobile-footer-btn {{ request()->routeIs('domba.create') ? 'active' : '' }}"
       title="Tambah Domba">
        <i class="bi bi-plus-lg"></i>
        <span>Tambah</span>
    </a>
    
    <a href="{{ route('domba.laporan') }}" 
       class="mobile-footer-btn {{ request()->routeIs('domba.laporan') ? 'active' : '' }}"
       title="Laporan">
        <i class="bi bi-clipboard-data"></i>
        <span>Laporan</span>
    </a>
    
    <button class="mobile-footer-btn" id="mobileMenuToggle" title="Menu">
        <i class="bi bi-three-dots-vertical"></i>
        <span>Menu</span>
    </button>
</nav>

<script>
// Navigation JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Mobile Toggle
    const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');
    const sidebarMobile = document.getElementById('sidebarMobile');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mainContent = document.getElementById('mainContent');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    
    // Toggle sidebar dari hamburger button
    if (sidebarToggleMobile) {
        sidebarToggleMobile.addEventListener('click', function() {
            toggleMobileSidebar();
        });
    }
    
    // Toggle sidebar dari mobile footer menu
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            toggleMobileSidebar();
        });
    }
    
    // Close sidebar saat klik overlay
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            closeMobileSidebar();
        });
    }
    
    // Close sidebar saat resize window ke desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            closeMobileSidebar();
        }
    });
    
    // Close sidebar dengan ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMobileSidebar();
        }
    });
    
    // Active state untuk mobile footer
    updateMobileFooterActive();
    
    // Update footer active state on page load
    function updateMobileFooterActive() {
        const currentPath = window.location.pathname;
        const footerLinks = document.querySelectorAll('.mobile-footer-btn');
        
        footerLinks.forEach(link => {
            link.classList.remove('active');
            const href = link.getAttribute('href');
            
            if (href === currentPath) {
                link.classList.add('active');
            } else if (href !== '/' && currentPath.startsWith(href.replace('/index', ''))) {
                // Untuk halaman detail/edit
                link.classList.add('active');
            }
        });
    }
    
    // Toggle sidebar mobile
    function toggleMobileSidebar() {
        sidebarMobile.classList.toggle('show');
        sidebarOverlay.classList.toggle('show');
        mainContent.classList.toggle('sidebar-mobile-active');
        
        // Prevent body scroll ketika sidebar terbuka
        if (sidebarMobile.classList.contains('show')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }
    
    // Close sidebar mobile
    window.closeMobileSidebar = function() {
        sidebarMobile.classList.remove('show');
        sidebarOverlay.classList.remove('show');
        mainContent.classList.remove('sidebar-mobile-active');
        document.body.style.overflow = '';
    };
    
    // Confirm logout
    const logoutForms = document.querySelectorAll('form[action*="logout"]');
    logoutForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin logout?')) {
                e.preventDefault();
            }
        });
    });
    
    // Highlight active nav link berdasarkan current route
    highlightActiveNav();
    
    function highlightActiveNav() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.sidebar-desktop .nav-link, .sidebar-mobile .nav-link');
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            const href = link.getAttribute('href');
            
            if (href === currentPath) {
                link.classList.add('active');
            } else if (href !== '/' && currentPath.startsWith(href)) {
                // Untuk sub-routes
                link.classList.add('active');
            } else if (currentPath === '/' && href.includes('dashboard')) {
                // Untuk dashboard home
                link.classList.add('active');
            }
        });
    }
});

// Auto-hide alerts setelah 5 detik
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        setTimeout(() => bsAlert.close(), 5000);
    });
}, 5000);
</script>