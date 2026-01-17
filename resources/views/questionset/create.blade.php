@extends('layouts.app')
@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row mb-3 mt-2">
                <div class="col-lg-6">
                <h4 class="mb-3 mt-1 header-title">Create Question Bank</h4>
                </div>
                <div class="text-end col-lg-6" style="text-align:right;">
                    <a href="{{route('questionset.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
                </div>         
            </div>  
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('questionset.save')}}" enctype="multipart/form-data" method="POST">
                                @csrf 
                                <div class="row mb-3">                                
                                    <div class="col-md-6">
                                        <label for="language" class="form-label">Language <span class="required_min">*</span></label>                                    
                                        <select name="language_id" id="language_id" class="form-select  @error('language_id') is-invalid @enderror" required>
                                            <option value="{{ old('language_id') }}" selected disabled>Select Language</option>
                                            @foreach ($labels as $data)
                                                <option value="{{$data->id}}">{{$data->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('language_id')
                                            <span class="error invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>                                                                                   
                                <div class="row mb-3 mt-2">                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="question_text_1" class="form-label">Question</label>
                                            <textarea name="question_text" style="height:125px" class="form-control @error('question_text') is-invalid @enderror" value="{{ old('question_text') }}"></textarea>
                                            @error('question_text')
                                                <span class="error invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>                                   
                                    </div>                           
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="question_image_1" class="form-label">Upload Image</label>
                                            <input type="file" name="question_image" class="form-control" data-plugins="dropify" data-max-file-size="1M" />
                                        </div>
                                    </div>                                                                              
                                </div>      
                                <div class="row mb-3 mt-2">
                                    <div class="col-md-6">                         
                                        <div class="form-group">
                                            <label for="option_a_1" class="form-label">Option A</label>
                                            <textarea name="option1_text" style="height:125px" class="form-control"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="option_a_1" class="form-label">Upload Image</label>
                                            <input type="file" name="option1_image" class="form-control" data-plugins="dropify" data-max-file-size="1M" />
                                        </div>
                                    </div>
                                </div>       
                                <div class="row mb-3 mt-2">
                                    <div class="col-md-6">                               
                                        <div class="form-group">
                                            <label for="option_b_1" class="form-label">Option B</label>
                                            <textarea name="option2_text" style="height:125px" class="form-control"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="option_b_2" class="form-label">Upload Image</label>
                                            <input type="file" name="option2_image" class="form-control" data-plugins="dropify" data-max-file-size="1M" />
                                        </div>
                                    </div>                                                                                                                   
                                </div>
                                <div class="row mb-3 mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="option_c_1" class="form-label">Option C</label>
                                            <textarea name="option3_text" style="height:125px" class="form-control"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="option_c_1" class="form-label">Upload Image</label>
                                            <input type="file" name="option3_image" class="form-control" data-plugins="dropify" data-max-file-size="1M" />                                                
                                        </div>
                                    </div>                                                                           
                                </div>
                                <div class="row mb-3 mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="option_d_1" class="form-label">Option D</label>
                                            <textarea name="option4_text" style="height:125px" class="form-control"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="option_d_1" class="form-label">Upload Image</label>
                                            <input type="file" name="option4_image" class="form-control" data-plugins="dropify" data-max-file-size="1M" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3 mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="correct_answer" class="form-label">Answer</label>
                                            <select name="correct_answer" id="correct_answer" class="form-select" required>
                                                <option value="{{ old('correct_answer') }}" selected disabled>Select</option>
                                                <option value="A">Option A</option>
                                                <option value="B">Option B</option>
                                                <option value="C">Option C</option>
                                                <option value="D">Option D</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-secondary">Save</button>
                            </form>                       
                        </div>
                    </div><!-- /.card -->
                </div>
            </div>
        </div>
    </div>
@endsection
