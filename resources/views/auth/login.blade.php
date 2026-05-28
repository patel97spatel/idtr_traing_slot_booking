<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IDTR | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { 
            height: 100vh; 
            margin: 0; 
            padding: 0; 
            overflow: hidden;
            background: linear-gradient(-45deg, #1a5490, #2a7fb5, #167ba5, #0d3a63);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            position: relative;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(42, 127, 181, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(22, 123, 165, 0.2) 0%, transparent 50%);
            animation: moveGradient 20s ease-in-out infinite;
            pointer-events: none;
        }
        
        @keyframes moveGradient {
            0%, 100% { transform: translate(0, 0); }
            25% { transform: translate(30px, -30px); }
            50% { transform: translate(0, 30px); }
            75% { transform: translate(-30px, -20px); }
        }
        
        .animated-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }
        
        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .shape-1 {
            width: 150px;
            height: 150px;
            top: 10%;
            left: 10%;
            animation: float1 20s ease-in-out infinite;
        }
        
        .shape-2 {
            width: 100px;
            height: 100px;
            top: 50%;
            right: 15%;
            animation: float2 25s ease-in-out infinite;
        }
        
        .shape-3 {
            width: 120px;
            height: 120px;
            bottom: 10%;
            left: 20%;
            animation: float3 22s ease-in-out infinite;
        }
        
        .shape-4 {
            width: 80px;
            height: 80px;
            top: 30%;
            right: 5%;
            animation: float1 18s ease-in-out infinite;
        }
        
        @keyframes float1 {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            25% { transform: translateY(-30px) translateX(20px); }
            50% { transform: translateY(30px) translateX(-20px); }
            75% { transform: translateY(-20px) translateX(30px); }
        }
        
        @keyframes float2 {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            33% { transform: translateY(40px) translateX(-30px); }
            66% { transform: translateY(-30px) translateX(40px); }
        }
        
        @keyframes float3 {
            0%, 100% { transform: translateX(0px) rotate(0deg); }
            50% { transform: translateX(40px) rotate(180deg); }
        }
        
        .login-container { display: grid; place-items: center; min-height: 100vh; padding: 20px; position: relative; z-index: 10; }
        .login-card { background: white; width: 100%; max-width: 400px; border-radius: 8px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2); padding: 40px; }
        .logo-section { text-align: center; margin-bottom: 10px; }
        .logo-section img { height: 120px; width: auto; margin-bottom: 2px; }
        .logo-section h2 { color: #1a5490; font-size: 22px; font-weight: 600; margin: 0; }
        .logo-section p { color: #666; font-size: 13px; margin: 5px 0 0 0; }
        .form-section { margin: 12px 0; }
        .form-section label { color: #333; font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block; }
        .form-section input { border: 1px solid #ddd; border-radius: 4px; padding: 10px 12px; width: 100%; font-size: 14px; }
        .form-section input:focus { border-color: #1a5490; box-shadow: none; outline: none; }
        .alert { border-radius: 4px; padding: 12px; margin-bottom: 15px; font-size: 13px; }
        .btn-submit { background-color: #1a5490; color: white; border: none; width: 100%; padding: 11px; border-radius: 4px; font-weight: 600; cursor: pointer; margin-top: 20px; }
        .btn-submit:hover { background-color: #0d3a63; color: white; }
        .captcha-row { display: grid; grid-template-columns: 1fr auto auto; gap: 8px; align-items: center; }
        .captcha-row input { margin: 0; }
        .captcha-img { border: 1px solid #ddd; border-radius: 4px; height: 40px; }
        .btn-refresh { background: #f0f0f0; border: 1px solid #ddd; width: 40px; height: 40px; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-refresh:hover { background: #e0e0e0; }
        @media (max-width: 576px) { .login-card { padding: 30px 20px; } .shape { display: none; } }
    </style>
</head>
<body>
    <div class="animated-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <img src="{{ asset('public/theme/dist/img/idtr_Logo.png') }}" alt="IDTR Logo" height="100" width="100">
                <h2>IDTR Portal</h2>
            </div>

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-section">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter username" value="{{ old('username') }}" required>
                </div>

                <div class="form-section">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>

                <div class="form-section">
                    <label>Security Code</label>
                    <div class="captcha-row">
                        <input type="text" name="captcha" placeholder="Enter code" required>
                        <img src="{{ route('captcha') }}" id="captcha-img" class="captcha-img" alt="Captcha">
                        <button type="button" class="btn-refresh" onclick="refreshCaptcha()" title="Refresh">
                            <i class="fa fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Login</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function refreshCaptcha() {
            document.getElementById('captcha-img').src = "{{ route('captcha') }}?" + Date.now();
        }
    </script>
</body>
</html>
