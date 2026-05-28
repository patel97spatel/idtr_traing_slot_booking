<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>OSMC | @yield('title')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- AdminLTE CSS --}}
    <link rel="stylesheet" href="{{ asset('/public/css/adminlte.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> 
             	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
{{-- AdminLTE JS --}}
<script src="{{ asset('/public/js/adminlte.js') }}"></script>

{{-- Custom JS --}}
@stack('scripts')

<script>
toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "4000"
};

@if(session('success'))
    toastr.success("{{ session('success') }}");
@endif

@if(session('error'))
    toastr.error("{{ session('error') }}");
@endif

@if(session('warning'))
    toastr.warning("{{ session('warning') }}");
@endif

@if(session('info'))
    toastr.info("{{ session('info') }}");
@endif

@if($errors->any())
    @foreach($errors->all() as $error)
        toastr.error("{{ $error }}");
    @endforeach
@endif
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    let searchInput = document.getElementById("sidebarSearch");

    if(searchInput){

        searchInput.addEventListener("keyup", function () {

            let filter = this.value.toLowerCase();
            let menuItems = document.querySelectorAll(".menu-item");

            menuItems.forEach(function(item){

                let text = item.innerText.toLowerCase();

                if(text.includes(filter)){
                    item.style.display = "";
                }else{
                    item.style.display = "none";
                }

            });

        });

    }

});
</script>

</body>
</html>
