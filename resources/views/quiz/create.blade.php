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
        <link href="{{asset('assets1/css/custom.css')}}" rel="stylesheet" type="text/css" />
    </head>    
    <body class="bg-assesment">
        <div class="wrapper">
            <header class="app-topbar" id="header" style="background-color:#fff; box-shadow: 0px 0px 15px #ccc;">
                <div class="page-container topbar-menu"> 
                    <div class="d-flex align-items-center gap-2">
                        <a href="#" class="logo">                            
                            <span class="logo-dark">
                                <span class=""><img src="{{asset('assets1/images/logo.svg')}}" alt="dark logo"></span>
                            </span>
                        </a>
                        <!-- Sidebar Menu Toggle Button -->
                        <!-- <button class="sidenav-toggle-button px-2">
                            <i class="ri-menu-5-line fs-24"></i>
                        </button>
                        <button class="topnav-toggle-button px-2 collapsed" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content" aria-expanded="false">
                            <i class="ri-menu-5-line fs-24"></i>
                        </button> -->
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
                                    @if($data->photograph != '' || $data->photograph != 'null')
                                    <!-- <img src="{{ $data->photograph }}" width="40" height="40" class="rounded-circle me-lg-2 d-flex"> -->
                                    @endif
                                    <span class="d-lg-flex flex-column gap-1 d-none">
                                        <h5 class="my-0">Welcome {{ $data->trainee_name }}</h5>
                                        <h5 class="my-0">ID: {{ $data->participant_id }} | Language: {{$lang1->name}}</h5>
                                    </span>
                                    <!-- <i class="ri-arrow-down-s-line d-none d-lg-block align-middle ms-1"></i> -->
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
            <style>
                
                video {
                    width: 400px;
                    height: 500px;
                    background-color: #000;
                    border-radius: 10px;
                }
                #captured {
                    position: absolute;
                    top: 41px; /* Adjust as needed */
                    left: 473px; /* Adjust as needed */
                    width: 321px; /* Adjust as needed */
                    height: auto;
                    border-radius: 10px;
                    display: block; /* Hide initially */
                    z-index: 1; /* Ensure it’s on top of the video */
                }
                button {
                    margin-top: 20px;
                    padding: 10px;
                    background-color: #333;
                    color: white;
                    border: none;
                    cursor: pointer;
                }

            </style>          
            <div class="page-content">
                <div class="page-container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                                                
                                <div class="card-body">
                                   
                                    <?php 
                                        $show_session = Session::get('participant_data');
                                    ?>                                    
                                    <!-- Capture Photo -->
                                     
                                    <form enctype="multipart/form-data" action="{{ route('storePhoto') }}" id="photoForm" method="post">
                                        @csrf                                        
                                        <input type="hidden" name="participant_id" value="{{$data->participant_id}}">
                                        <input type="hidden" name="kots_id" value="{{$data->event_id}}">
                                        <input type="hidden" name="participant_name" value="{{$data->trainee_name}}">
                                        <input type="hidden" name="language_id" value="{{$lang1->id}}">
                                        <input type="hidden" name="training_module" value="{{$data->training_module}}">                                        
                                        <input type="hidden" name="image" required id="image" class="image-tag @error('image') is-invalid @enderror">                                 
                                        <div class="card-header" style="text-align:center;">
                                            <div id="results"></div>                                       
                                            <span id="my_camera"></span>                                 
                                            <div class="col-md-12">
                                                <span class="camera-control btn btn-danger mt-3" onClick="take_snapshot()" required><i class="fa fa-camera"  aria-hidden="true"></i> Take a Photo</span>
                                                <button  type="submit" class="btn btn-danger">Next</button>
                                            </div>
                                            @error('image')
                                                <span class="error invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                       
                                    </form> 
                                    <!-- <div class="container">
                                            <video id="webcam" autoplay></video>
                                            <img id="captured-photo" src="" alt="Captured Photo">
                                        </div>
                                        <button id="capture">Capture Photo</button>                                                                  
                                    </div> -->
                            </div>
                        </div>
                    </div>                   
                </div>
                <footer class="footer" style="background-color:#fff;">
                    <div class="page-container">
                        <div class="row">
                            <div class="text-center">
                                {{ date('Y') }} © All rights reserved by <span class="fw-bold text-decoration-underline text-uppercase text-reset fs-12">KARAM Safety PVT. LTD.</span>
                            </div>                            
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="{{asset('assets1/js/vendor.min.js')}}"></script>
        <script src="{{asset('assets1/js/app.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
        <script src="{{asset('assets1/js/exam.js')}}"></script>
    </body>
</html>