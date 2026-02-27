<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link" style="background:#fff; text-align:center; padding:0;">
      <img src="{{  URL::asset('theme/dist/img/pragati-logo.png')}}" alt="Pragati"  style=" width:153px; height:77px">
      <!--<span class="brand-text font-weight-light">Pragati</span>-->
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{  URL::asset('theme/dist/img/avatar3.png')}}" class="img-circle elevation-2" alt="User Image">
        </div>
 <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->userName }}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

 <li class="nav-item">
                <a href="{{route('dashboard')}}" class="nav-link">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>Dashboard</p>
                </a>
              </li>
           @if (auth()->check())
           @php
           $menu= fetchMenu();
          $role_id=Auth::user()->role;
           
             
             foreach($menu as $key=>$val)
             {
           if($key=='Masters')
           {
           if($role_id=="Super Admin" || $role_id=="Admin" || $role_id=="General Manager (F & A)")
           {
           @endphp
          <li class="nav-header" {{$key}}>{{Str::upper($key)}}</li>
          
          <li class="nav-item">
                @if($key!="Dashboard")
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-copy"></i>
              <p>
               {{$key}} Pages
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                 @foreach($val as $kk=>$valu)
               
              <li class="nav-item">
                <a href="{{route($valu)}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{$kk}}</p>
                </a>
              </li>
             
              @endforeach
            </ul>
            @else
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
               {{$key}}
              </p>
            </a>
            @endif
          </li>
          @php
          }
          }
          else
          {
          @endphp
           <li class="nav-header" {{$key}}>{{Str::upper($key)}}</li>
          
          <li class="nav-item">
                @if($key!="Dashboard")
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-copy"></i>
              <p>
               {{$key}} Pages
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                 @foreach($val as $kk=>$valu)
               
              <li class="nav-item">
                <a href="{{route($valu)}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{$kk}}</p>
                </a>
              </li>
             
              @endforeach
            </ul>
            @else
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
               {{$key}}
              </p>
            </a>
            @endif
          </li>
          @php
          }
          }
@endphp
    @endif
<li class="nav-item">
                <a href="{{route('logout')}}" class="nav-link">
                  <i class="fa fa-power-off nav-icon"></i>
                  <p>Logout</p>
                </a>
              </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
