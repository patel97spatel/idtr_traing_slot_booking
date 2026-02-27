<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>OSMC | @yield('title')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- AdminLTE CSS --}}
    <link rel="stylesheet" href="{{ asset('/public/css/adminlte.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    {{-- Custom CSS (optional future use) --}}
    @stack('styles')
    
</head>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    {{-- Header --}}
    @include('partials.header')

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- Main Content --}}
    <main class="app-main">
        <div class="container-fluid py-3">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    @include('partials.footer')

</div>

{{-- AdminLTE JS --}}
<script src="{{ asset('/public/js/adminlte.js') }}"></script>

{{-- Custom JS --}}
@stack('scripts')

</body>
</html>
