<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>{{ config('app.name') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                            <div class="card-body">                                
                                <div class="text-center mb-3">
                                    <h3 class="mt-0">Online Assessment System</h3>
                                    <p class="text-muted mt-2 mb-3">Just one more step to join your first assessment</p>
                                </div>
                                @if (session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('user.login.submit') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="participate_id" class="form-label">Participate ID</label>
                                        <input type="text" id="participate_id" name="participate_id"  class="form-control @error('participate_id') is-invalid @enderror"  value="{{ old('participate_id') }}" required autofocus placeholder="Enter Your Participate ID">
                                        @error('participate_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    

                                    <div class="mb-3">
                                        <label for="language_id" class="form-label">Language Preference</label>
                                        <select name="language_id" id="language_id" class="form-select" required>
                                            <option value="" selected disabled>Select Language</option>
                                        </select>                                          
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

        <script>      
            /*language option set value dynamicly as per training module*/      
            $(document).ready(function () {
                $('#participate_id').on('change', function () {
                    let p_id = $(this).val();
                    if (p_id.length > 0) {
                        $.ajax({
                            url: "{{ route('user.searchLanguage') }}",
                            type: "GET",
                            data: { p_id: p_id },
                            success: function (data) {
                                $('#language_id').empty(); 
                                $('#language_id').append(
                                    '<option value="" selected disabled>Select Language</option>'
                                );
                                $.each(data, function (index, language) {
                                    $('#language_id').append(
                                        '<option value="' + language.id + '">' + language.name + '</option>'
                                    );
                                });
                            }
                        });
                    } else {
                        $('#language_id').empty();
                        $('#language_id').append('<option value="" selected disabled>Select Language</option>');
                    }
                });
            });
        </script>
    </body>
</html>