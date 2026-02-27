<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">

        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
    <a class="nav-link d-flex align-items-center"
       data-bs-toggle="dropdown"
       href="#"
       role="button"
       aria-expanded="false">

        <img src="{{ asset('/public/assets/img/user2-160x160.jpg') }}"
             class="rounded-circle me-2"
             width="30"
             height="30"
             alt="User Image">

        <span class="d-none d-md-inline">
            {{ session('USER_NAME') }}
        </span>
    </a>

    <ul class="dropdown-menu dropdown-menu-end shadow">

        <li class="px-3 py-2 text-center">
            <img src="{{ asset('/public/assets/img/user2-160x160.jpg') }}"
                 class="rounded-circle mb-2"
                 width="70"
                 height="70"
                 alt="User Image">

            <h6 class="mb-0">{{ session('USER_NAME') }}</h6>
            <small class="text-muted">
                {{ session('DESIGNATION') ?? 'User' }}
            </small>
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
