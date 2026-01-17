<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Assessment</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{asset('assets/images/favicon-karam.ico')}}">
		<!-- App css -->
		<link href="{{asset('assets/css/app.min.css')}}" rel="stylesheet" type="text/css" id="app-style" />
		<!-- icons -->
		<link href="{{asset('assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets1/css/custom.css')}}" rel="stylesheet" type="text/css" />
    </head>
    <body class="loading  authentication-bg-pattern bg-assesment-login">
        <div class="account-pages my-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-4">
                        <div class="text-center mb-3">   
                            <a href="#">
                                <img src="{{asset('assets/images/ktc-logo.jpg')}}" alt="logo"  class="mx-auto">
                            </a>                       
                        </div>
                        <div class="card">
                            <div class="card-body p-4">                                
                            <div class="text-center mb-3">
                                    <h3 class="mt-0 Narendra">Assessment System</h3>
                                    <p class="text-muted mt-2 mb-3">Just one more step to join your first assessment</p>
                                </div>
                                <form method="POST" action="{{ route('login') }}">
                                    {{--@if ($errors->any())
                                        <div class="alert alert-danger text-center">
                                            {{ $errors->first() }}
                                        </div>
                                    @endif --}}
                                    @if ($errors->any())
                                        <div id="loginError" class="alert alert-danger text-center">
                                            {{ $errors->first() }}
                                        </div>

                                        <script>
                                            setTimeout(() => {
                                                const el = document.getElementById('loginError');
                                                if (el) {
                                                    el.style.transition = 'opacity 0.5s';
                                                    el.style.opacity = '0';
                                                    setTimeout(() => el.remove(), 500);
                                                }
                                            }, 15000);
                                        </script>
                                    @endif
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email address</label>
                                        <input id="email" type="email" class="form-control " name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                        {{-- @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror --}}
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
                                        {{-- @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror --}}
                                    </div>                                  
                                    <div class="mb-3 d-grid text-center">
                                        <button class="btn btn-danger" type="submit"> {{ __('Login') }} </button>
                                    </div>
                                </form>
                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end page -->
        <!-- Vendor -->
        <script src="{{asset('assets/libs/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('assets/libs/simplebar/simplebar.min.js')}}"></script>
        <script src="{{asset('assets/libs/node-waves/waves.min.js')}}"></script>
        <script src="{{asset('assets/libs/waypoints/lib/jquery.waypoints.min.js')}}"></script>
        <script src="{{asset('assets/libs/jquery.counterup/jquery.counterup.min.js')}}"></script>
        <script src="{{asset('assets/libs/feather-icons/feather.min.js')}}"></script>
        <!-- App js -->
        <script src="{{asset('assets/js/app.js')}}"></script>        
    </body>
</html>