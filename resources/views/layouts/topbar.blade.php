<!-- Topbar Start -->
    <div class="navbar-custom">
        <div class="container-fluid ps-0">
            <ul class="list-unstyled topnav-menu float-end mb-0">
                <li class="dropdown notification-list topbar-dropdown">
                    <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown"
                        href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <!-- <img src="{{asset('assets/images/users/user-1.jpg')}}" alt="user-image" class="rounded-circle"> -->
                        <i class="fas fa-user fa-2x rounded-circle"></i>
                        <span class="pro-user-name ms-1">
                            {{ Auth::User()->name }}
                            <i class="mdi mdi-chevron-down"></i>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end profile-dropdown ">                         
                    <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    </div>
                </li>                
            </ul>
            <!-- LOGO -->
            <div class="logo-box">
                
                <a href="{{route('home')}}" class="logo logo-dark text-center">
                    <span class="logo-sm">
                        <img src="{{asset('assets/images/logo-small.png')}}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{asset('assets/images/logo-dark.png')}}" alt="" height="16" style="width:180px; height:auto;">
                    </span>
                </a>
            </div>
            <ul class="list-unstyled topnav-menu topnav-menu-left mb-0">
                <li class="">
                    <button class="button-menu-mobile waves-effect" role="button">
                        <i class="fe-menu"></i>
                    </button>
                </li>
                <li class="d-none d-lg-flex">
                    <h4 class="page-title-main" style="color:#fff;">Dashboard</h4>
                </li>
            </ul>
            <div class="clearfix"></div>
        </div>
    </div>
<!-- end Topbar -->