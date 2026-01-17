@extends('layouts.frontend.app')
@section('content') 
    <div class="page-content">
        <div class="page-container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card mt-2">                                                              
                        <div class="card-body">                                                                    
                            <form action="{{ route('storePhoto') }}" method="POST">
                                @csrf                                        
                                <input type="hidden" name="instruction_id" value="{{ $Instruction->id }}">
                                <div class="ins-color">
                                    <p class="ins-module"><b>Training Module:</b>  {{ Session::get('participant_data')->training_module }}</p>
                                    @if($lang1->name == 'English')
                                        <h3 class="mb-2">Assessment Instructions</h3>
                                    @else
                                        <h3 class="mb-2">मूल्यांकन अनुदेश</h3>
                                    @endif
                                    <p class="header-title">{!! $Instruction->instruction_text !!}</p>                                                 
                                </div>                           
                                <div class="">
                                    <button type="submit" class="btn btn-danger">Start Assessment</button>
                                </div>                                   
                            </form>                                    
                        </div>                               
                    </div>
                </div>
            </div>                   
        </div> 
    </div>
@endsection 

