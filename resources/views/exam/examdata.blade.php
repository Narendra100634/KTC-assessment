<!DOCTYPE html>
<html lang="en" data-layout="topnav">
    <head>
        <meta charset="utf-8" />
        <title>Online Assessment</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <link rel="shortcut icon" href="{{asset('assets1/images/favicon.ico')}}">
        <link href="{{asset('assets1/vendor/jsvectormap/jsvectormap.min.css')}}" rel="stylesheet" type="text/css">
        <script src="{{asset('assets1/js/config.js')}}"></script>
        <link href="{{asset('assets1/css/vendor.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets1/css/app.min.css')}}" rel="stylesheet" type="text/css" id="app-style" />
        <link href="{{asset('assets1/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    </head>
    <style>
        h2{
	        padding: 20px 0;
        }
        .container{
            width: min(100%,1200px);
            border: 2px solid #fff;
            display: flex;
            flex-wrap: wrap;
            min-height: 400px;
        }
        .container > *{
            flex: 1 1 0;
        }
        .leftPanel{
            padding: 10px;
        }
        video{
            height: 100%;
            width: 100%;
            background: #ccc;
            padding: 10px;
        }
        canvas{
            height: 100%;
            width: 100%;
            background: #dce;
            border: 10px double #222;
        }
        @media screen and (max-width: 670px){
            .container{
                flex-flow: column;
                min-height: auto;
            }
        }
    </style>
    <body>
        <div class="wrapper">
            <header class="app-topbar" id="header" style="background-color:#fff; box-shadow: 0px 0px 15px #ccc;">
                <div class="page-container topbar-menu">
                    <div class="d-flex align-items-center gap-2">
                        <a href="#" class="logo">                            
                            <span class="logo-dark">
                                <span class=""><img src="{{asset('assets1/images/logo-dark.png')}}" alt="dark logo"></span>
                            </span>
                        </a>
                        <button class="topnav-toggle-button px-2" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                            <i class="ri-menu-5-line fs-24"></i>
                        </button>
                        <div class="topbar-item d-none d-md-flex px-2">                            
                            <div>
                                <h4 class="page-title fs-20 fw-semibold mb-0">Online Assessment</h4>
                            </div>                  
                        </div>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <div class="d-flex align-items-center gap-2">
                        <div class="topbar-item nav-user">
                            <div class="dropdown">
                                <a class="topbar-link dropdown-toggle drop-arrow-none px-2" data-bs-toggle="dropdown"
                                    data-bs-offset="0,25" type="button" aria-haspopup="false" aria-expanded="false">
                                    <span class="d-lg-flex flex-column gap-1 d-none">
                                        <h5 class="my-0">Welcome {{$data->trainee_name}}</h5>
                                        <h5 class="my-0">ID: {{$data->participant_id}} | Language: {{$lang1->name}}</h5>
                                    </span>
                                    <i class="ri-arrow-down-s-line d-none d-lg-block align-middle ms-1"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">                                    
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-item active fw-semibold text-danger">
                                     {{ __('Logout') }} <i class="ri-logout-box-line me-1 fs-16 align-middle"></i>                                        
                                    </a> 
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <div class="content-page">
                @yield('content')
        
            </div>
        </div>
        <script src="{{asset('assets1/js/vendor.min.js')}}"></script>
        <script src="{{asset('assets1/js/app.js')}}"></script>
        <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
        <!-- <script src="{{ asset('js/form.js') }}"></script> -->
        <!-- <script src="{{asset('assets1/vendor/apexcharts/apexcharts.min.js')}}"></script> -->
        <!-- <script src="{{asset('assets1/js/pages/dashboard.js')}}"></script> -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
       
    </body>
</html>