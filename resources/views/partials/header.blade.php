<nav class="app-header navbar navbar-expand bg-body">
<div class="container-fluid">

    <!-- LEFT SIDE -->
    <ul class="navbar-nav">

        <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#">
                <i class="bi bi-list"></i>
            </a>
        </li>

    </ul>


    <!-- RIGHT SIDE -->
    <ul class="navbar-nav ms-auto">
         
        <!-- Fullscreen 
        <li class="nav-item">
            <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display:none"></i>
            </a>
        </li>-->


        <!-- User Dropdown -->
        <li class="nav-item dropdown">

            <a class="nav-link d-flex align-items-center"
               data-bs-toggle="dropdown"
               href="#">
               @php
                    $user = auth()->user();
                @endphp

                <img src="{{ asset('public/theme/dist/img/avatar3.png') }}"
                     class="rounded-circle me-2"
                     width="30"
                     height="30">

                <span class="d-none d-md-inline">
                     {{ auth()->user()->name }}
                </span>

            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow">

                <li class="px-3 py-2 text-center">

                    <img src="{{ asset('public/theme/dist/img/avatar3.png') }}"
                         class="rounded-circle mb-2"
                         width="70"
                         height="70">

                    <h6 class="mb-0">{{ auth()->user()->name }}</h6>

                    <!-- <small class="text-muted">
                        {{ session('DESIGNATION') ?? 'User' }}
                    </small> -->

                </li>

                <li><hr class="dropdown-divider"></li>

                <li class="px-3 pb-2">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Sign out
                        </button>
                    </form>

                </li>

            </ul>

        </li>

    </ul>

</div>
</nav>