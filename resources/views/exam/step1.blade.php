@extends('layouts.frontend.app')
@section('content')           
    <div class="page-content">
        <div class="page-container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card mt-4">                                                        
                        <div class="">        
                            @php
                                $show_session = Session::get('participant_data');
                            @endphp                                   
                            <!-- Capture Photo -->                                
                            <form enctype="multipart/form-data" action="{{ route('storePhoto') }}" id="photoForm" method="post">
                                @csrf                                        
                                <input type="hidden" name="participant_id" value="{{$data->participant_id}}">
                                <input type="hidden" name="kots_id" value="{{$data->event_id}}">
                                <input type="hidden" name="module_id" value="{{$data->id}}">
                                <input type="hidden" name="participant_name" value="{{$data->trainee_name}}">
                                <input type="hidden" name="language_id" value="{{$lang1->id}}">
                                <input type="hidden" name="training_module" value="{{$data->training_module}}">                                        
                                <input type="hidden" name="image" required id="image" class="image-tag @error('image') is-invalid @enderror">                                 
                                <div class="text-center">
                                    <div id="results"></div>                                       
                                    <span id="my_camera"></span>                                 
                                    <div class="col-md-12">
                                        <span class="camera-control btn btn-danger" style="margin-top:7px;" onClick="take_snapshot()" required><i class="fa fa-camera"  style="margin:3px;" aria-hidden="true"></i> Take a Photo</span>
                                        <button  type="submit" id="submit" class="btn btn-danger" disabled="disabled">Next</button>
                                    </div>
                                    @error('image')
                                        <span class="error invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>                                
                            </form> 
                        </div>
                    </div>
                </div>                   
            </div>
        </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
@endsection 
@section('scripts')
<script>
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
    Webcam.set({
        width: 320,
        height: 240,
        image_format: 'jpeg',
        jpeg_quality: 5500,
    });
    Webcam.attach('#my_camera');
    function take_snapshot() {
        Webcam.snap( function(data_uri) {
            $(".image-tag").val(data_uri);               
            $('#submit').removeAttr('disabled');
            document.getElementById('results').innerHTML = '<img id="captured" class="profile-img" src="'+data_uri+'"/>';
        } );
    }
    function camraOff(){
        Webcam.reset();
    }
</script>
@endsection
    