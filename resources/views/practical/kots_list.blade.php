@extends('layouts.practical.app')
@section('content')   
    <div class="page-container my-5">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-6 col-xl-4">
                <div class="card mt-3 shadow-lg">                              
                    <div class="card-body">
                        <h2>Practical Assessment</h2>                                        
                        <p>Just one more step to join your first assessment</p>
                        {{-- @if ($errors->any())
                            <div class="alert alert-danger" id="error-alert">
                                {{ $errors->first() }}
                            </div>
                        @endif --}}
                        <form method="POST" action="{{ route('participants_list') }}">
                            @csrf
                            <div class="mb-2">
                                <label for="event_id" class="form-label">KOTS ID</label>                                
                                <input id="event_id" type="text" name="event_id" value="{{ old('event_id') }}" class="form-control @error('event_id') is-invalid @enderror"  required autofocus placeholder="Enter your KOTS ID"> 
                                {{-- <select name="event_id" id="event_id" class="form-control @error('event_id') is-invalid @enderror" required autofocus>
                                    <option value="" selected disabled>Select</option>
                                    @foreach($datas as $data)
                                        <option value="{{$data->id}}">{{$data->id}}</option>
                                    @endforeach
                                </select>--}}
                                @error('event_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror    
                            </div>
                            <div class="mb-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="assessor" value="{{Auth::user()->id}}" checked>
                                    <label class="form-check-label" for="assessor">Assessor</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="facilitator" value="{{Auth::user()->id}}">
                                    <label class="form-check-label" for="facilitator">Facilitator</label>
                                </div>
                            </div>
                            <div class="mb-1 d-grid text-center">
                                <button class="btn btn-danger" type="submit"> {{ __('Continue') }} </button>
                            </div>
                        </form>   
                    </div>
                </div>
            </div>                   
        </div>
        
    </div>
@endsection
@section('scripts')
    {{-- @if ($errors->any())
        <script>
            setTimeout(function() {
                const alert = document.getElementById('error-alert'); 
                if (alert) {
                    alert.style.display = 'none';
                }
            }, 4000); // 4000 ms = 4 seconds
        </script>
    @endif --}}
    <script>
        $(document).ready(function () {
            $('#event_id').on('keypress', function (e) {
                const charCode = e.which ? e.which : e.keyCode;
                // Allow only digits (0–9)
                if (charCode < 48 || charCode > 57) {
                    e.preventDefault();
                    return;
                }
                // Prevent typing more than 10 digits
                if ($(this).val().length >= 10) {
                    e.preventDefault();
                }
            });
            // Optional: Prevent pasting non-numeric or more than 10 characters
            $('#event_id').on('paste', function (e) {
                const pastedData = e.originalEvent.clipboardData.getData('text');
                // If non-digit characters or length > 10, block paste
                if (!/^\d+$/.test(pastedData) || (pastedData.length + $(this).val().length > 10)) {
                    e.preventDefault();
                }
            });

            $('#event_id').select2({ 
                width: '100%'  
                // height: '10px'  
            });
        });


    </script>
@endsection