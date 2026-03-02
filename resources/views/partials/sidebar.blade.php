<aside class="app-sidebar bg-dark shadow-lg" data-bs-theme="dark">

    <!-- Brand -->
    <div class="sidebar-brand d-flex align-items-center justify-content-center py-3 border-bottom">
        <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center text-decoration-none">

            <!-- Logo -->
            <img src="{{ asset('public/assets/img/osmc_logo.png') }}" 
                 alt="OSMC Logo" 
                 class="brand-image me-2"
                 style="height:40px; width:auto;">

            <!-- Text -->
            <span class="brand-text fw-bold fs-5 text-white">OSMC</span>

        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-3">

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
            @if(Auth::check() && Auth::user()->role == 'super_admin')
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-primary text-white' : 'text-light' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p class="ms-2 mb-0">Dashboard</p>
                    </a>
                </li>
            
               
                <!-- Section Title -->
               
               

                <!-- Meeting Master -->
                <li class="nav-item {{ request()->routeIs('meetings.*') || request()->routeIs('mom.*') ? 'menu-open' : '' }}">
                    
                    <a href="#" 
                       class="nav-link {{ request()->routeIs('meetings.*') || request()->routeIs('mom.*') ? 'active bg-primary text-white' : 'text-light' }}">
                        <i class="nav-icon bi bi-calendar-event"></i>
                        <p class="ms-2 mb-0">
                            Meeting Master
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview ps-3">

                        <li class="nav-item">
                            <a href="{{ route('meetings.index') }}"
                               class="nav-link {{ request()->routeIs('meetings.*') ? 'active bg-info text-white' : 'text-light' }}">
                                <i class="bi bi-circle nav-icon"></i>
                                <p class="ms-2 mb-0">Schedule Meeting</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('mom.index') }}"
                               class="nav-link {{ request()->routeIs('mom.*') ? 'active bg-info text-white' : 'text-light' }}">
                                <i class="bi bi-circle nav-icon"></i>
                                <p class="ms-2 mb-0">MOM</p>
                            </a>
                        </li>

                    </ul>
                </li>
            @endif

            @if(Auth::check() && Auth::user()->role == 'attendee')
                    <li class="nav-item">
                            <a href="{{ route('meetings.index') }}"
                               class="nav-link {{ request()->routeIs('meetings.*') ? 'active bg-info text-white' : 'text-light' }}">
                                <i class="bi bi-circle nav-icon"></i>
                                <p class="ms-2 mb-0">Meetings</p>
                            </a>
                        </li>
            @endif
            </ul>

        </nav>
    </div>
</aside>