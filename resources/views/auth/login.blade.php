<!DOCTYPE html>
<html lang="en">
<head>
    
<?php 
 /*  define('ADMIN_LOGIN','pragati'); 
  define('ADMIN_PASSWORD','Pragati@5723'); // Could be hashed too.
  if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW']) 
      || ($_SERVER['PHP_AUTH_USER'] != ADMIN_LOGIN) 
      || ($_SERVER['PHP_AUTH_PW'] != ADMIN_PASSWORD)) { 
    header('HTTP/1.1 401 Unauthorized'); 
    header('WWW-Authenticate: Basic realm="Password For Application"'); 
    exit("Access Denied: Username and password required."); 
  }  */
?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
    <meta charset="UTF-8">
    <title>IDTR | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color:#bec499;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-repeat:no-repeat;
            background-size:cover;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            background: #fff;
            padding: 30px;

            background: #f9f9f9;
	background: -moz-linear-gradient(top,  rgba(248,248,248,1) 0%, rgba(249,249,249,1) 100%);
	background: -webkit-linear-gradient(top,  rgba(248,248,248,1) 0%,rgba(249,249,249,1) 100%);
	background: -o-linear-gradient(top,  rgba(248,248,248,1) 0%,rgba(249,249,249,1) 100%);
	background: -ms-linear-gradient(top,  rgba(248,248,248,1) 0%,rgba(249,249,249,1) 100%);
	background: linear-gradient(top,  rgba(248,248,248,1) 0%,rgba(249,249,249,1) 100%);
	filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#f8f8f8', endColorstr='#f9f9f9',GradientType=0 );
	-webkit-box-shadow: 0 1px 0 #fff inset;
	-moz-box-shadow: 0 1px 0 #fff inset;
	-ms-box-shadow: 0 1px 0 #fff inset;
	-o-box-shadow: 0 1px 0 #fff inset;
	box-shadow: 0 1px 0 #fff inset;
	border: 1px solid #c4c6ca;
    position: relative;
	text-shadow: 0 1px 0 #fff;
        }

.login-card:after,
.login-card:before {
	background: #f9f9f9;
	background: -moz-linear-gradient(top,  rgba(248,248,248,1) 0%, rgba(249,249,249,1) 100%);
	background: -webkit-linear-gradient(top,  rgba(248,248,248,1) 0%,rgba(249,249,249,1) 100%);
	background: -o-linear-gradient(top,  rgba(248,248,248,1) 0%,rgba(249,249,249,1) 100%);
	background: -ms-linear-gradient(top,  rgba(248,248,248,1) 0%,rgba(249,249,249,1) 100%);
	background: linear-gradient(top,  rgba(248,248,248,1) 0%,rgba(249,249,249,1) 100%);
	filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#f8f8f8', endColorstr='#f9f9f9',GradientType=0 );
	border: 1px solid #c4c6ca;
	content: "";
	display: block;
	height: 100%;
	left: -1px;
	position: absolute;
	width: 100%;
}
.login-card:after {
	-webkit-transform: rotate(2deg);
	-moz-transform: rotate(2deg);
	-ms-transform: rotate(2deg);
	-o-transform: rotate(2deg);
	transform: rotate(2deg);
	top: 0;
	z-index: -1;
}
.login-card:before {
	-webkit-transform: rotate(-3deg);
	-moz-transform: rotate(-3deg);
	-ms-transform: rotate(-3deg);
	-o-transform: rotate(-3deg);
	transform: rotate(-3deg);
	top: 0;
	z-index: -2;
}

        .login-title {
            font-weight: 600;
            text-align: center;
            margin-bottom: 5px;
            color: #2a5298;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #2a5298;
        }

        .btn-login {
            background-color: #afba5a;
            border: none;
        }

        .btn-login:hover {
            background-color: #8d9642;
        }

        .footer-text {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="login-card">
    
    
        <h3 class="login-title">
        <img src="{{ asset('public/theme/dist/img/idrt_Logo.png') }}" 
                 alt="IDTR Logo" 
                 class="brand-image me-2"
                 style="height:60px; width:auto;">
        </h3>

        {{-- Error Message --}}
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <!-- Username -->
        <div class="mb-3">
            <label class="form-label">User Name</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa fa-user"></i>
                </span>
                <input type="text" 
                       name="username" 
                       class="form-control" 
                       placeholder="Enter username"
                       value="{{ old('username') }}"
                       required>
            </div>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa fa-lock"></i>
                </span>
                <input type="password" 
                       name="password" 
                       class="form-control" 
                       placeholder="Enter password"
                       required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Captcha</label>
            <div class="d-flex align-items-center">
                <input type="text" name="captcha" style="margin-right:5px" class="form-control "  placeholder="Enter captcha" required>
                <img src="{{ route('captcha') }}" id="captcha-img" class="me-2" style="border:1px solid #ccc; border-radius: 6px; height: 38px;">

                <button type="button" class="btn btn-sm btn-secondary"
                        onclick="refreshCaptcha()">
                    <i class="fa fa-refresh"></i>
                </button>
                
            </div>

            
        </div>

        <!-- Login Button -->
        <div class="d-grid">
            <button type="submit" class="btn btn-login btn-lg text-white">
                <i class="fa fa-sign-in-alt"></i> Login
            </button>
        </div>
        </form>

    
    
    

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>

    function refreshCaptcha() {
    document.getElementById('captcha-img').src = "{{ route('captcha') }}?" + Date.now();
}
</script>

</body>
</html>
