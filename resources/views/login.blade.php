<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>{{ config('app.name') }}</title>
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
    </head>
    <body class="loading  authentication-bg-pattern">
        <div class="account-pages my-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-4">
                        <div class="text-center mb-2">   
                            <a href="#">
                                <img src="{{asset('assets/images/logo-dark.png')}}" alt="logo"  class="mx-auto">
                            </a>
                            
                        </div>
                        <div class="card">
                            <div class="card-body">                                
                                <div class="mb-2 text-center">
                                    <h4 class="text-uppercase mt-0">Practical Assessment System</h4>
                                    <p>Just one more step to join your first assessment</p>
                                </div>
                                @if (session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('user.login.submit') }}">
                                    @csrf
                                    <div class="mb-2">
                                        <label for="participate_id" class="form-label">Participate ID</label>
                                        <input id="participate_id" type="text" value="115823" class="form-control @error('participate_id') is-invalid @enderror" name="participate_id" value="{{ old('participate_id') }}" required autofocus placeholder="Enter Your Participate ID">
                                        @error('participate_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="language" class="form-label">Language Preference</label>
                                        <select name="language_id" id="language_id" class="form-select  @error('language_id') is-invalid @enderror" required>
                                            <option value="{{ old('language_id') }}" selected disabled>Select</option>
                                            @foreach ($labels as $data)
                                                <option value="{{$data->id}}">{{$data->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('language_id')
                                            <span class="error invalid-feedback">{{ $message }}</span>
                                        @enderror 
                                    </div>
                                    
                                    <div class="mb-1 d-grid text-center">
                                        <button class="btn btn-danger" type="submit"> {{ __('Participate Now') }} </button>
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