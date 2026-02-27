<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RRVPNL | Log in (v2)</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link href="{{ asset('public/theme/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

  <!--<link rel="stylesheet" href="{{  URL::asset('public/public/theme/plugins/fontawesome-free/css/all.min.css')}}">-->
  <!-- icheck bootstrap -->
  <link href="{{ asset('public/theme/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}" rel="stylesheet">

  <!--<link rel="stylesheet" href="{{  URL::asset('public/public/theme/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">-->
  <!-- public/Theme style -->
  <link href="{{ asset('public/theme/dist/css/adminlte.min.css') }}" rel="stylesheet">
<!--   <link rel="stylesheet" href="{{  URL::asset('public/public/theme/dist/css/adminlte.min.css') }}">
 -->

 </head>
<body class="hold-transition login-page">
<div class="login-box">
      @if(Session::has('msg') && Session::has('code'))
             @if(Session::get('code')==1)
        <div class="alert alert-success">
            {{ Session::get('msg') }}
            @php
                Session::forget('msg');
            @endphp
        </div>
         @else
        <div class="alert alert-danger">
            {{ Session::get('msg') }}
            @php
                Session::forget('msg');
            @endphp
        </div>
         @endif
        @endif
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="#" class="h1"><b>Pragati</b></a>
    </div>
    <div id="Div1" class="card-body">
       
      <p class="login-box-msg">Forgot Password</p>
<span id="success-msg"></span>
       <form action="{{ route('forgotPassword.post') }}" method="POST"  id="frgotpwdform">
          {{csrf_field()}}
        <div class="input-group mb-3">
         <input type="hidden" name="device" id="devices" value="web">
          <input type="password" name="password" id="password1" class="form-control" placeholder="Enter New Password" minlength=6 required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-2">
          <input type="password" name="password_confirmation" id="password2" class="form-control" placeholder="Enter Confirm Password" minlength=6 required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <input type="hidden" name="userId" id="employeeidd" value="<?php print $employeeid; ?>">
        <div class="row">
          <div class="col-12"><a href="/" class="text-right float-right mb-2" value="Click"><small>Login</small></a></div>
          <div class="col-8">
          </div>
          <div class="col-12">
            <button type="submit" name="login" value="login" class="btn btn-primary btn-block">Reset Password</button>
          </div>
        </div>
      </form> 
    </div>

    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

</body>
</html>
