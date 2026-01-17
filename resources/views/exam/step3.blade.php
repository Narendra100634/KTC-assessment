@extends('layouts.frontend.app')
@section('content') 
    <div class="page-content">
        <div class="page-container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card mt-3">      
                        <h3 class="mb-2">{!! $contract->contract_name !!}</h3>                                                              
                        <form action="{{ route('storePhoto') }}" method="POST" class="needs-validation" novalidate>
                            @csrf                                        
                            <input type="hidden" name="contract_id" value="{{ $contract->id }}">                                        
                            <div class="cont-scroll">                                                                      
                                <p class="header-title">{!! $contract->contract_text !!}</p>                                                                         
                            </div>   
                            @if($lang1->name == 'English')          
                                <div class=""> 
                                    <div class="form-check form-checkbox-danger mb-2">
                                        <input type="checkbox" class="form-check-input" id="invalidCheck" required="">
                                        <label class="form-label" for="invalidCheck">I declare that the facilitator has explained all parts of contract & I have understood the same</label>
                                        <div class="invalid-feedback"> You must agree before submitting.</div>
                                    </div>                               
                                </div>
                            @else
                                <div class=""> 
                                    <div class="form-check form-checkbox-danger mb-2">
                                        <input type="checkbox" class="form-check-input" id="invalidCheck" required="">
                                        <label class="form-label" for="invalidCheck">मैं घोषणा करता हूँ कि सुविधाकर्ता ने अनुबंध के सभी भागों को स्पष्ट कर दिया है और मैंने उसे समझ लिया है।</label>
                                        <div class="invalid-feedback"> सबमिट करने से पहले आपको सहमत होना होगा.</div>
                                    </div>                               
                                </div>                                            
                            @endif
                            <div class="">                                
                                <button type="submit" class="btn btn-danger">Proceed Now</button>
                            </div>
                            </div>                                     
                        </form>    
                    </div>
                </div>
            </div>                 
        </div>
    </div>
@endsection 

