@extends('layouts.app')
@section('content')
    <div class="content">
      <div class="container-fluid">
        <div class="row mb-3 mt-2">
            <div class="col-lg-6">
                <h4 class="mb-3 mt-1 header-title">Edit Question Set</h4>
            </div><!-- /.col -->
            <div class="text-end col-lg-6">
                <a href="{{route('questionset.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
            </div>         
        </div>  
        <div class="row">
           <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('questionset.update',$dataId)}}" enctype="multipart/form-data" method="POST">
                            @csrf
                            <div class="row mb-3">           
                                <div class="col-md-6">                        
                                    <label for="language_id" class="form-label">Language <span class="required_min">*</span> </label>		
                                    <select name="language_id" id="language_id" value="{{ old('language_id') }}" class="form-select @error('location_id') is-invalid @enderror" style="width:100%;" required>                                                    
                                        @foreach($labels as $label)
                                            <option value="{{ $label->id }}" {{ $label->id == $datas->language_id ? 'selected' : '' }}>{{ $label->name }}</option>
                                        @endforeach
                                    </select> 
                                    @error('name')
                                    <span class="error invalid-feedback">{{ $message }}</span>
                                    @enderror														 
                                </div>                             
                            </div>  
                            <!-- Question Text -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="question_text_1" class="form-label">Question</label>
                                        <textarea name="question_text" id="question_text" class="form-control @error('question_text') is-invalid @enderror" style="height:125px" placeholder="Enter the question">{{ old('question_text', $datas->question_text) }}</textarea>
                                        @error('question_text')
                                            <span class="error invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>  
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="question_image_1" class="form-label">Upload Image</label>
                                        <input type="file" name="question_image" id="question_image" class="form-control dpData" data-plugins="dropify" data-max-file-size="1M" />
                                    </div>
                                </div>  
                                <div class="col-md-3">
                                    @if($datas->question_image)
                                        <div class="form-group mt-3">
                                            <!-- <label>Current Question Image:</label>-->
                                            <img class="" src="{{ asset('questionImage/'.$datas->question_image) }}" width="120px" height="120px" alt="">
                                        </div>
                                    @endif
                                </div>
                                 
                            </div> 
                            <!-- <div class="row mb-3 mt-2"></div>  -->
                            <div class="row mb-3 mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="option1_text" class="form-label">Option A</label>
                                        <input type="text" class="form-control" style="height:125px" name="option1_text" id="option1_text" value="{{ old('option1_text', $datas->option1_text) }}">
                                    </div>
                                </div> 
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="option1_image" class="form-label">Upload Image</label>
                                        <input type="file" name="option1_image" data-plugins="dropify" data-max-file-size="1M">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <!-- Option Image -->
                                    @if($datas->option1_image)
                                        <div class="form-group mt-3">
                                            <img src="{{ asset('optionImage/'.$datas->option1_image) }}"   width="120px" height="120px" alt="Option Image">
                                        </div>
                                    @endif
                                </div>       
                                                                                         
                                                                                              
                            </div>  
                            <div class="row mb-3 mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="option2_text" class="form-label">Option B</label>
                                        <input type="text" class="form-control" style="height:125px" name="option2_text" id="option1_text" value="{{ old('option2_text', $datas->option2_text) }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="option2_image" class="form-label">Upload Image</label>
                                        <input type="file" name="option2_image" data-plugins="dropify" data-max-file-size="1M">
                                    </div>
                                </div>                              
                                <div class="col-md-3">
                                    <!-- Option Image -->
                                    @if($datas->option2_image)
                                        <div class="form-group mt-3">
                                            
                                            <img src="{{ asset('optionImage/'.$datas->option2_image) }}"   width="120px" height="120px" alt="Option Image">
                                        </div>
                                    @endif
                                </div>
                                                                
                            </div>      
                            <div class="row mb-3 mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="option3_text" class="form-label">Option C</label>
                                        <input type="text" class="form-control" style="height:125px" name="option3_text" value="{{ old('option3_text', $datas->option3_text) }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="option1_image" class="form-label">Upload Image</label>
                                        <input type="file" name="option3_image" data-plugins="dropify" data-max-file-size="1M">
                                    </div>
                                </div>                              
                                <div class="col-md-3">
                                    <!-- Option Image -->
                                    @if($datas->option3_image)
                                        <div class="form-group mt-3">
                                            
                                            <img src="{{ asset('optionImage/'.$datas->option3_image) }}"   width="120px" height="120px" alt="Option Image">
                                        </div>
                                    @endif
                                </div>
                                                                
                            </div>    
                            <div class="row mb-3 mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="option4_text" class="form-label">Option D</label>
                                        <input type="text" class="form-control" style="height:125px" name="option4_text" value="{{ old('option4_text', $datas->option4_text) }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="option1_image" class="form-label">Upload Image</label>
                                        <input type="file" name="option4_image" data-plugins="dropify" data-max-file-size="1M">
                                    </div>
                                </div>                           
                                <div class="col-md-3">
                                    <!-- Option Image -->
                                    @if($datas->option4_image)
                                        <div class="form-group mt-3">                                            
                                            <img src="{{ asset('optionImage/'.$datas->option4_image) }}"   width="120px" height="120px" alt="Option Image">
                                        </div>
                                    @endif
                                </div>
                                                                
                            </div>                                   
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="answer" class="form-label">Answer <span class="required_min">*</span></label>                                    
                                    <select name="correct_answer" class="form-select" required>
                                        <option value="" selected disabled>Select</option>   
                                        <option value="A"<?php if($datas['correct_answer'] == 'A') { ?> selected="selected"<?php } ?>>A</option>
                                        <option value="B"<?php if($datas['correct_answer'] == 'B') { ?> selected="selected"<?php } ?>>B</option>
                                        <option value="C"<?php if($datas['correct_answer'] == 'C') { ?> selected="selected"<?php } ?>>C</option>
                                        <option value="D"<?php if($datas['correct_answer'] == 'D') { ?> selected="selected"<?php } ?>>D</option>
                                    </select>
                                    @error('correct_answer')
                                        <span class="error invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <div class="form-group mb-0  @error('status') is-invalid @enderror ">
                                        <div class="icheck-danger d-inline">
                                            <input type="radio" name="status" required {{ ($datas->status == "1") ? 'checked' : ''}} id="" value="1" >
                                            <label for="status">Active</label>
                                        </div>
                                        <div class="icheck-danger d-inline">
                                            <input type="radio" name="status" required {{ ($datas->status == '0') ? 'checked' : ''}} value="0">
                                            <label for="status">Inactive</label>
                                        </div>                          
                                    </div>
                                    @error('status')
                                    <span class="error invalid-feedback mb-4">{{ $message }}</span>
                                    @enderror
                                </div>    
                            </div>                         
                            <div class="text-start">                  
                                <button type="submit" class="btn btn-dark waves-effect waves-light">Save</button>                    
                            </div>         
                        </form>                   
                    </div><!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
@endsection
