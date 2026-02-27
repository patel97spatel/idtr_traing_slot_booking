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
  <title>Gemini</title>
    <meta charset="UTF-8">
    <title>OSMC | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            background: #fff;
            padding: 30px;
        }

        .login-title {
            font-weight: 600;
            text-align: center;
            margin-bottom: 25px;
            color: #2a5298;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #2a5298;
        }

        .btn-login {
            background-color: #2a5298;
            border: none;
        }

        .btn-login:hover {
            background-color: #1e3c72;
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
        <i class="fa-solid fa-user-lock"></i> OSMC Login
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
            <label class="form-label">Username</label>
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
            <label class="form-label">Enter CAPTCHA</label>
            <div class="d-flex align-items-center">
                <img src="{{ route('captcha') }}" id="captcha-img" class="me-2" style="border:1px solid #ccc;">

                <button type="button" class="btn btn-sm btn-secondary"
                        onclick="refreshCaptcha()">
                    <i class="fa fa-refresh"></i>
                </button>
            </div>

            <input type="text"
                name="captcha"
                class="form-control mt-2"
                placeholder="Enter captcha"
                required>
        </div>

        <!-- Login Button -->
        <div class="d-grid">
            <button type="submit" class="btn btn-login btn-lg text-white">
                <i class="fa fa-sign-in-alt"></i> Login
            </button>
        </div>
    </form>

    <div class="footer-text">
        © {{ date('Y') }} OSMC | All Rights Reserved
    </div>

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
