<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="#" class="brand-link" style="background:#fff; text-align:center; padding:0;">
    <img src="{{  URL::asset('public/theme/dist/img/logo1.png')}}" class="" alt="Pragati" style="width:44%;">
  </a>
  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{  URL::asset('public/theme/dist/img/avatar3.png')}}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">{{ Auth::user()->userName }}</a>
      </div>
    </div> 
    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar sidebarsearch" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar sidebarsearch"><i class="fas fa-search fa-fw"></i></button>
        </div>
      </div>
    </div>
    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column nav-flat text-sm" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
        <li class="nav-item">
          <a href="{{route('dashboard')}}" class="nav-link">
            <i class="nav-icon {{getIcon('Dashboard')}}"></i>
            <p>Dashboard</p>
          </a>
        </li>
		
		        <li class="nav-item">
               
                  <a href="#" class="nav-link">
                    <i class="nav-icon fas  fa-table"></i>
                    <p>Master <i class="fas fa-angle-left right"></i></p>
                  </a>
                  <ul class="nav nav-treeview">
                  
               
					  <li class="nav-item">
                        <a href="{{route('plantMaster')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Plant</p>
                        </a>
                      </li>
					  <li class="nav-item">
                        <a href="{{route('vehicleMaster')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Vehicle</p>
                        </a>
                      </li>
					  <li class="nav-item">
                        <a href="{{route('vehiclechamberMaster')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Vehicle Chamber Mapping</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="{{route('MaterialTypeMaster')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Material</p>
                        </a>
                      </li>
					  <li class="nav-item">
                        <a href="{{route('storageMaster')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Sending Storage Location</p>
                        </a>
                      </li>
					  <li class="nav-item">
                        <a href="{{route('receivestorageMaster')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Receiving Storage Location</p>
                        </a>
                      </li>
					  <li class="nav-item">
                        <a href="{{route('roleMaster')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Role</p>
                        </a>
                      </li>
					  
					  <li class="nav-item">
                        <a href="{{route('createUser')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Create User</p>
                        </a>
                      </li>
                    
                  </ul>
               
              </li>
           

			  <li class="nav-item">
               
                  <a href="#" class="nav-link">
                    <i class="nav-icon fas  fa-table"></i>
                    <p>STO <i class="fas fa-angle-left right"></i></p>
                  </a>
                  <ul class="nav nav-treeview">
                  
                      <li class="nav-item">
                        <a href="{{route('createSto')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>STO Milk</p>
                        </a>
                      </li>
					  <li class="nav-item">
                        <a href="{{route('singlePO')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>STO Other Than Milk</p>
                        </a>
                      </li>
					  <li class="nav-item">
                        <a href="{{route('addMigo')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>MIGO</p>
                        </a>
                      </li>
					  <li class="nav-item">
                        <a href="{{route('addFeedSupplementOrder')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Feed Supplement Order</p>
                        </a>
                      </li>
					   <li class="nav-item">
                        <a href="{{route('addPriceGrn')}}" class="nav-link">
                          <i class="nav-icon far fa-circle"></i>
                          <p>Price GRN</p>
                        </a>
                      </li>
                    
                  </ul>
               
              </li>
			  
			  
        <!-- HR menus ends *******************************************-->
        <li class="nav-item">
          <a href="{{route('logout')}}" class="nav-link">
            <i class="fa fa-power-off nav-icon text-danger"></i>
            <p>Logout</p>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>