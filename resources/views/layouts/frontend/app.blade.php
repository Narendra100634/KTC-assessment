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
        <link href="{{asset('assets1/css/vendor.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets1/css/app.min.css')}}" rel="stylesheet" type="text/css" id="app-style" />
        <link href="{{asset('assets1/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets1/css/custom.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets1/css/customquestion.css')}}" rel="stylesheet" type="text/css" />
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <style>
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
    <body class="hold-transition bg-assesment"  onLoad="{{ isset($questions) ? 'startClock();' : '' }}">
        <div class="wrapper">
            <header class="app-topbar tophead" id="header">
                <div class="page-container1 topbar-menu d-flex align-items-center position-relative">
                    <!-- LEFT SIDE -->
                    <div class="d-flex align-items-center gap2">
                        <a href="#" class="logo d-flex align-items-center">
                            <span class="logo-dark d-none d-md-block">
                                <img src="{{asset('assets/images/KTC-logo-black-and-red.svg')}}" alt="logo" class="main-logo">
                                <!-- <img src="{{asset('assets/images/ktc-logo.jpg')}}" alt="logo" class="main-logo"> -->
                            </span>
                            <span class="logo-dark d-md-none">
                                <img src="{{asset('assets/images/KTC-logo-black-and-red-cropped.svg')}}" alt="logo" class="mobile-logo">
                                <!-- <img src="{{asset('assets/images/ktc-logo-01.jpg')}}" alt="logo" class="mobile-logo"> -->
                            </span>
                        </a>
                    </div>
                    <!-- CENTER TITLE (Perfect Center) -->
                    <div class="position-absolute start-50 translate-middle-x d-none d-md-block">
                        <h3 class="page-title fs-20 fw-semibold mb-0 text-center">                          
                            @isset($module, $assessment_type)
                                {{ ($module->pre == 1 && $assessment_type === 'pree') ? 'Pre' : '' }}
                                {{ ($module->pre == 1 && $assessment_type === 'post') ? 'Post' : '' }}
                           @endisset
                           Online Assessment
                        </h3>
                    </div>
                    <!-- RIGHT SIDE -->
                    <div class="d-flex align-items-center gap2 ms-auto d-none d-md-block">
                        <div class="topbar-item nav-user">
                            @if(isset($image))
                                @if($image != '' || $image != 'null')
                                    <img src="{{ $image }}" width="40" height="40" class="rounded-circle">
                                @endif
                            @endif
                            <h4 class="topbar-link px-2">
                                <span class="d-lg-flex flex-column gap-1">
                                    <h5 class="my-0"><b>Welcome</b> {{ Session::get('participant_data')->trainee_name ?? '' }}</h5>
                                    <h5 class="my-0"><b>ID</b>: {{Session::has('participant_data') ? Session::get('participant_data')->participant_id + 49500 :''}} | <b>Language</b>: {{isset($lang1)? $lang1->name : ''}} </h5>
                                </span>
                            </h4>
                        </div>
                    </div>
                    <button class="topnav-toggle-button px-2" data-bs-toggle="offcanvas" data-bs-target="#{{ isset($assessment_type) ? ($assessment_type == 'pree' ? 'myOffcanvas_pree' : ($assessment_type == 'post' ? 'myOffcanvas_post' : 'myOffcanvas1')) : 'myOffcanvas1' }}" aria-controls="myOffcanvas1">
                        <i class="ri-menu-line fs-24"></i>
                    </button>
                </div>
            </header>
           
            <div id="page-loader">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
           
            @yield('content')               
        </div>
        <!-- Theme Settings -->
        <!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="myOffcanvas1" aria-labelledby="offcanvasRightLabel"> -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="myOffcanvas1" aria-labelledby="offcanvasRightLabel">
            <div class="d-flex align-items-center gap-2 px-3 py-3 offcanvas-header border-bottom border-dashed">
                @if(isset($image))
                    @if($image != '' || $image != 'null')
                        <img src="{{ $image }}" width="40" height="40" class="rounded-circle">
                    @endif
                @endif                                                    
                <span>
                    <h5 class="my-0"><b>Welcome</b> {{ Session::get('participant_data')->trainee_name }}</h5>
                    <h5 class="my-0"><b>ID</b>: {{ Session::get('participant_data')->participant_id }} | <b>Language</b>: {{isset($lang1)? $lang1->name:''}} </h5>
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>        
        </div>        

        <script src="{{asset('assets1/js/vendor.min.js')}}"></script>
        <script src="{{asset('assets1/js/app.js')}}"></script>        
        <script>
            $(window).on('load', function () {
                $('#page-loader').fadeOut(300);
            });

            $(function() {                    
                var checkedValue = $('input[name="language"]:checked').val();
                if(checkedValue =="english" ){
                    $(".englishVersion").show();
                    $(".hindiVersion").hide();
                }
                $("input[name$='language']").click(function() {                   
                    var lang =  $(this).val();
                    if(lang == 'english'){
                        $(".englishVersion").show();
                        $(".hindiVersion").hide();
                    }else if(lang == 'hindi'){
                        $(".englishVersion").hide();
                        $(".hindiVersion").show();
                    }else{
                        $(".englishVersion").show();
                        $(".hindiVersion").hide();
                    }
                });                    
            }); 
            
            // Form validation to ensure photo was captured
            $('#photoForm').submit(function(e) {
                if (!image.value) {
                    alert('Please capture a photo before submitting.');
                    e.preventDefault(); // Prevent form submission
                }
            });
            var loadFile = function (event) {
                var image = document.getElementById("output");
                image.src = URL.createObjectURL(event.target.files[0]);
            };
        </script>    
        @yield('scripts')             
    </body>
</html>