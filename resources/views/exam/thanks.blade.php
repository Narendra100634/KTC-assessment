@extends('layouts.frontend.app')
@section('content') 
    <div class="page-content">
        <div class="page-container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">                                                              
                        <div class="card-body">        
                            <div class="card-header">                       
                                <div class="form-submission">
                                    <i class="fa fa-check main-content__checkmark" id="checkmark"></i>
                                    <h1>Thank You!</h1>             
                                    <div class="main-content">		
                                        <p data-lead-id="main-content-body" class="thanks">
                                            @if(!empty($checkPost) || $training_type_status == 0 )
                                                Thank you for taking the time to share your experience and provide your valuable feedback.
                                            @elseif($training_type_status == '1')
                                                This is to confirm that your assessment has been successfully submitted for evaluation.
                                            @endif
                                        </p>  
                                        @if((!empty($checkPost) && $training_type_status == 1))
                                            <a href="{{ route('exam.checkanswer') }}" target="_blank" class="btn btn-danger mt-2 mb-3">
                                                View Assessment Results
                                            </a>
                                        @endif
                                    </div>                
                                </div>
                            </div>                                                              
                        </div>
                    </div>
                </div>
            </div>                   
        </div> 
    </div>
    
@endsection   
@section('scripts')
<!-- <script>
    $(document).ready(function(){
        setTimeout(function() {
        window.location.href = "https://www.karam.in/"
        }, 4000);
    });
</script> -->
@endsection   

    

