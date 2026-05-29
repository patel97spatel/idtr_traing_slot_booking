<style>
.app-sidebar:after {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    content: '';
    background: linear-gradient(45deg, #c5c8a9 0%, #000 100%);
    opacity: .8;
    z-index: -1;
}

.btn-sidebar,
[class*=sidebar-dark] .form-control-sidebar {
    background-color: #aeba56;
    border: 1px solid #56606a;
    color: #fff;
}

.btn-sidebar:hover {
    background-color: #e9f1a8;
    color: #000;
}

.input-group-append {
    margin-left: -1px;
    display: flex;
}
</style>

<aside class="app-sidebar shadow-lg"
       data-bs-theme="dark"
       style="background-image:url({{ asset('public/theme/dist/img/idrt_Logo.png') }});
       background-size: cover;
       background-repeat: no-repeat;">

    <!-- BRAND -->
    <div style="background:#fff"
         class="sidebar-brand d-flex align-items-center justify-content-center py-3 border-bottom">

        <a href="{{ route('admin.dashboard') }}"
           class="brand-link d-flex align-items-center text-decoration-none">

            <img src="{{ asset('public/theme/dist/img/idrt_Logo.png') }}"
                 alt="Logo"
                 class="brand-image me-2"
                 style="height:40px; width:auto;">

            <span class="fw-bold fs-5" style="color:#afba5a">
                IDTR Portal
            </span>

        </a>
    </div>

    <div class="sidebar-wrapper">

        <!-- SEARCH -->
        <div class="form-inline mt-2">
            <div class="input-group" data-widget="sidebar-search">

                <input id="sidebarSearch"
                       class="form-control form-control-sidebar"
                       style="background:#8a8a8a; color:#000"
                       type="search"
                       placeholder="Search">

                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="nav-icon bi bi-search"></i>
                    </button>
                </div>

            </div>
        </div>

        <!-- MENU -->
        <nav class="mt-3">

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu">

                {{-- ADMIN MENU --}}
                @if(Auth::user()->role == 'admin')

                <!-- Dashboard -->
                <li class="nav-item menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active bg-primary text-white' : 'text-light' }}">

                        <i class="nav-icon bi bi-speedometer2"></i>

                        <p class="ms-2 mb-0">
                            Dashboard
                        </p>
                    </a>
                </li>

                <!-- Institute Management -->
                <li class="nav-item menu-item">
                    <a href="{{ route('institutes.index') }}"
                       class="nav-link {{ request()->routeIs('institutes.*') ? 'active bg-primary text-white' : 'text-light' }}">

                        <i class="nav-icon bi bi-building"></i>

                        <p class="ms-2 mb-0">
                            Institutes
                        </p>
                    </a>
                </li>

                <!-- Training Programs -->
                <li class="nav-item menu-item">
                    <a href="{{ route('training-programs.index') }}"
                       class="nav-link {{ request()->routeIs('training-programs.*') ? 'active bg-primary text-white' : 'text-light' }}">

                        <i class="nav-icon bi bi-book"></i>

                        <p class="ms-2 mb-0">
                            Training Programs
                        </p>
                    </a>
                </li>

                <!-- Batch Management -->
                <li class="nav-item menu-item">
                    <a href="{{ route('batches.index') }}"
                       class="nav-link text-light">

                        <i class="nav-icon bi bi-calendar-event"></i>

                        <p class="ms-2 mb-0">
                            Batches
                        </p>
                    </a>
                </li>

                @endif


                {{-- INSTITUTE USER --}}
                @if(Auth::user()->role == 'institute')

                <li class="nav-item menu-item">
                    <a href="{{ route('institute.dashboard') }}"
                       class="nav-link {{ request()->routeIs('institute.dashboard') ? 'active bg-primary text-white' : 'text-light' }}">

                        <i class="nav-icon bi bi-speedometer"></i>

                        <p class="ms-2 mb-0">
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-item menu-item">
                    <a href="#"
                       class="nav-link text-light">

                        <i class="nav-icon bi bi-people"></i>

                        <p class="ms-2 mb-0">
                            Applicants
                        </p>
                    </a>
                </li>

                @endif

            </ul>

        </nav>

    </div>

</aside>