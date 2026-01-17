@extends('layouts.app')
@section('content')
  <div class="content">
    <div class="container-fluid">
      <div class="row mb-3 mt-2">
        <div class="col-lg-6">
        <h4 class="mb-3 mt-1 header-title">Edit Health Declaration</h3>
        </div><!-- /.col -->
        <div class="text-end col-lg-6">
            <a href="{{route('health.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
        </div>         
      </div>   
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <form action="{{route('health.update',$data->id)}}" method="POST">
                @csrf

                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="" class="form-label">Health Declaration Name<span class="required_min">*</span></label>
                      <input type="text" name="name" id="name" value="{{$data->name}}" class="form-control @error('name') is-invalid @enderror" required>
                      @error('name')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror
                    </div>                    
                  </div> 
                  <div class="col-md-6">
                    <label for="language_id" class="form-label">Language Name<span class="required_min">*</span></label>
                    <select name="language_id" id="language_id" class="form-select @error('language_id') is-invalid @enderror" required>
                      @foreach($labels as $cat)
                        <option value="{{ $cat->id }}" {{ $cat->id == $data->language_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                      @endforeach
                    </select>
                    @error('language_id')
                      <span class="error invalid-feedback">{{ $message }}</span>
                    @enderror
                  </div> 
                                     
                </div> 
                <div class="row mb-3">
                <div class="col-md-12">
                  <label for="" class="form-label">Declaration Text<span class="required_min">*</span></label>                      
                  <div id="snow-editor-edit" style="height: 300px;">{!! $data->declaration_text !!}</div>
                    <input type="hidden" id="quill_html_edit" name="declaration_text" value="{{$data->declaration_text}}" ></input>                       
                  </div>                  
                </div> 
                 
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q1" class="form-label">Q1</label>
                    <input type="text" name="q1" value="{{$data->q1}}" class="form-control @error('q1') is-invalid @enderror" required>
                      @error('q1')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>                 
                  <div class="col-md-6">
                    <label for="q2" class="form-label">Q2</label>
                    <input type="text" name="q2" value="{{$data->q2}}" class="form-control @error('q2') is-invalid @enderror" required>
                    @error('q2')
                      <span class="error invalid-feedback">{{ $message }}</span>
                    @enderror           
                  </div>                             
                </div>                     
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q3" class="form-label">Q3</label>
                    <input type="text" name="q3" value="{{$data->q3}}" class="form-control @error('q3') is-invalid @enderror" required>
                      @error('q3')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror           
                  </div>
                  <div class="col-md-6">
                    <label for="q4" class="form-label">Q4</label>
                    <input type="text" name="q4" value="{{$data->q4}}" class="form-control @error('q4') is-invalid @enderror" required>
                      @error('q4')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>                            
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q5" class="form-label">Q5</label>
                    <input type="text" name="q5" value="{{$data->q5}}" class="form-control @error('q5') is-invalid @enderror" required>
                      @error('q5')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                  <div class="col-md-6">
                    <label for="q6" class="form-label">Q6</label>
                    <input type="text" name="q6" value="{{$data->q6}}" class="form-control @error('q6') is-invalid @enderror" required>
                      @error('q6')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>                          
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q7" class="form-label">Q7</label>
                    <input type="text" name="q7" value="{{$data->q7}}" class="form-control @error('q7') is-invalid @enderror" required>
                      @error('q7')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                  <div class="col-md-6">
                    <label for="q8" class="form-label">Q8</label>
                    <input type="text" name="q8" value="{{$data->q8}}" class="form-control @error('q8') is-invalid @enderror" required>
                      @error('q8')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>                                
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q9" class="form-label">Q9</label>
                    <input type="text" name="q9" value="{{$data->q9}}" class="form-control @error('q9') is-invalid @enderror" required>
                      @error('q9')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror           
                  </div>
                  <div class="col-md-6">
                    <label for="q10" class="form-label">Q10</label>
                    <input type="text" name="q10" value="{{$data->q10}}" class="form-control @error('q10') is-invalid @enderror" required>
                      @error('q10')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                </div>
                <div class="row mb-3">               
                  <div class="col-md-6">
                    <label for="q11" class="form-label">Q11</label>
                    <input type="text" name="q11" value="{{$data->q11}}" class="form-control @error('q11') is-invalid @enderror" required>
                      @error('q11')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                  <div class="col-md-6">
                    <label for="q12" class="form-label">Q12</label>
                    <input type="text" name="q12" value="{{$data->q12}}" class="form-control @error('q12') is-invalid @enderror" required>
                      @error('q12')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>                               
                </div>
                <div class="row mb-3">                  
                  <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <div class="form-group mb-0  @error('status') is-invalid @enderror ">
                      <div class="icheck-danger d-inline">
                        <input type="radio" name="status" required {{ ($data->status == "1") ? 'checked' : ''}} id="" value="1" >
                        <label for="status">Active</label>
                      </div>
                      <div class="icheck-danger d-inline">
                        <input type="radio" name="status" required {{ ($data->status == '0') ? 'checked' : ''}} value="0">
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
            </div>
          </div><!-- /.card -->
        </div>
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
@endsection
@section('scripts')
 <script>
    function fireSweetAlert() {
      Swal.fire(          
        'Category!',
        'Update Successfully!',
        'success'
      )
    }

    // Initialize Quill editor
    var quill = new Quill("#snow-editor-edit", {
      theme: "snow",
      modules: {
        toolbar: [
            [{
                font: []
            }, {
                size: []
            }],
            ["bold", "italic", "underline", "strike"],
            [{
                color: []
            }, {
                background: []
            }],
            [{
                script: "super"
            }, {
                script: "sub"
            }],
            [{
                header: [!1, 1, 2, 3, 4, 5, 6]
            }, "blockquote", "code-block"],
            [{
                list: "ordered"
            }, {
                list: "bullet"
            }, {
                indent: "-1"
            }, {
                indent: "+1"
            }],
            ["direction", {
                align: []
            }],
            ["link", "image", "video"],
            ["clean"]
        ]
      }
    });
    quill.on('text-change', function(delta, oldDelta, source) {
        document.getElementById("quill_html_edit").value = quill.root.innerHTML;
    });  
 </script>
@endsection