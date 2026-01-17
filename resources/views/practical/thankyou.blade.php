
@extends('layouts.practical.app')
@section('content')  
    <div class="page-container1">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">                                                              
                    <div class="card-body">        
                        <div class="card-header">                       
                            <div class="form-submission">
                                <i class="fa fa-check main-content__checkmark" id="checkmark"></i>
                                <h1>Thank<span class="red">You!</span></h1>             
                                <div class="main-content">		
                                    <p data-lead-id="main-content-body" class="thanks">Your practical assessment records have been successfully submitted for review.</p>                                            
                                </div>                
                            </div>
                            <div class="">
                                <div class="text-center">
                                    <button id="loadBtn" class="btn btn-danger">Load Assessments</button>  
                                </div>
                                <div id="assessmentTable" class="mt-2"></div>                                                    
                            </div> 
                        </div>                                                                                    
                    </div>
                </div>
            </div>
        </div>                   
    </div> 
@endsection
@section('scripts')                    
    <script>
        // $(document).ready(function(){
        //     setTimeout(function() {
        //     window.location.href = "https://www.karam.in/"
        //     }, 7000);
        // });

        $('#loadBtn').on('click', function () {
            var id = "{{ request()->route('id') }}";
            var $btn = $(this);
            $.ajax({
                url: 'https://trainingassessment.karamportals.com/show_result/'+ id,
                type: "GET",
                beforeSend: function () {
                    $('#loadBtn').html('<i class="fa fa-spinner fa-spin me-1"></i>Loading...');
                },
                success: function (data) {
                    $('#loadBtn').html('Load Assessments');
                    $('#assessmentTable').html(data);
                    $('#loadBtn').hide();
                },
                error: function () {
                    $('#assessmentTable').html('Failed to load data.');
                }
            });
        });
    </script>   
@endsection

           

