<!DOCTYPE html>
<html lang="en" data-layout="topnav">
    <head>
        <meta charset="utf-8" />
        <title>Parctical Assessment</title>
        <meta name="robots" content="noindex, nofollow, noarchive">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="{{asset('assets1/images/favicon.ico')}}">
        <link href="{{asset('assets1/vendor/jsvectormap/jsvectormap.min.css')}}" rel="stylesheet" type="text/css">
        <script src="{{asset('assets1/js/config.js')}}"></script>
        <link href="{{asset('assets1/css/vendor.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets1/css/app.min.css')}}" rel="stylesheet" type="text/css" id="app-style" />
        <link href="{{asset('assets1/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets1/css/custom.css')}}" rel="stylesheet" type="text/css" />
         <!-- Toastr CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <!-- Select2 CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">       
        <style>
            /* Logo sizes */
            .main-logo {
                height: 55px;
            }
            .mobile-logo {
                height: 40px;
            }
            @media (max-width: 768px) {
                .topbar-link1 h5 {
                    font-size: 13px;
                    white-space: nowrap;
                }
            }
            @media (max-width: 768px) {
                .fs-4 {
                    font-size: 1.0rem!important;
                }
            } 
            #page-loader {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
            }           
        </style>
    </head>    
    <body class="bg-assesment">
        <div class="wrapper">
            <header class="app-topbar" id="header" style="background-color:#fff; box-shadow: 0px 0px 15px #ccc;">
                <div class="page-container topbar-menu mw-100"> 
                    <div class="d-flex align-items-center gap-1">
                        <a href="#" class="logo d-flex align-items-center">
                            <!-- Desktop Logo -->
                            <span class="d-none d-md-block">
                                <img src="{{asset('assets/images/ktc-logo.jpg')}}" alt="logo" class="main-logo">
                            </span>

                            <!-- Mobile Logo -->
                            <span class="d-md-none">
                                <img src="{{asset('assets/images/ktc-logo-01.jpg')}}" alt="logo" class="mobile-logo">
                            </span>
                        </a>
                    </div>   

                    <div class="d-flex align-items-center gap-1">
                        <div class="topbar-item nav-user">
                            <div class="">
                                <a href="{{ route('coordinator.index') }}" class="topbar-link dropdown-toggle drop-arrow-none"><u>Dashboard</u></a>                                
                            </div>
                            <div class="dropdown">
                                <a class="topbar-link1 dropdown-toggle1 drop-arrow-none px-1" data-bs-toggle="dropdown" data-bs-offset="0,25" type="button" aria-haspopup="false" aria-expanded="false">
                                    <span class="d-none d-md-block">
                                        @auth
                                            <h5 class="my-0">Welcome {{Auth::user()->name}}</h5>
                                        @endauth
                                        @if(isset($$eventDetail))
                                            <h5 class="my-0">ID: {{$eventDetail ?  $eventDetail->event_id :''}}</h5>  
                                        @endif                                     
                                    </span>
                                    <span class="d-md-none">
                                        @php
                                            $name = trim(preg_replace('/^[^\w]+/', '', Auth::user()->name));
                                            $names = explode(' ', $name);
                                            $firstNameInitial = strtoupper(substr($names[2], 0, 1)); 
                                            $lastNameInitial = strtoupper(substr($names[3], 0, 1));                                          
                                            $fName = $names[2]; //"Harpreet" 
                                        @endphp
                                        <h5 class="my-0">Welcome {{ $fName }}</h5>
                                    </span>
                                </a>                                
                            </div>                                                           
                        </div>
                        <div>
                            <a href="#" class="text-danger btn-sm" title="Logout"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();" >
                                 <i class="ri-logout-circle-r-line fs-3"></i>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>                    
                </div>
            </header>        
            <div id="page-loader">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>    

            <div class="page-content">
                @yield('content')
            </div>   
        </div>           
        <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="{{asset('assets1/js/vendor.min.js')}}"></script>
        <script src="{{asset('assets1/js/app.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Toastr JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <!-- Select2 JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
        <script>
            $(window).on('load', function () {
                $('#page-loader').fadeOut(300);
            });
        </script>
        @yield('scripts')
       
    </body>
</html>