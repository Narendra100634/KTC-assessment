@extends('layouts.app')
@section('content')
  <link href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
  <div class="content">
    <div class="container-fluid">
      <div class="row mb-3 mt-2">
        <div class="col-lg-6">
        <h4 class="mb-3 mt-1 header-title">Create Health Declaration</h4>
        </div><!-- /.col -->
        <div class="text-end col-lg-6">
            <a href="{{route('health.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
        </div>         
      </div>                 
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <form action="{{ route('health.save')}}" method="POST">
                @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="" class="form-label">Health Declaration Name<span class="required_min">*</span></label>
                      <input type="text" name="name" id="name" value="{{old('name')}}" class="form-control @error('name') is-invalid @enderror" required>
                      @error('name')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror
                    </div>                    
                  </div>   
                  <div class="col-md-6">
                    <label for="language_id" class="form-label">Language Name <span class="required_min">*</span></label>
                    <select name="language_id" id="language_id" class="form-select  @error('language_id') is-invalid @enderror" required>
                        <option value="{{ old('language_id') }}" selected disabled>Select</option>
                        @foreach ($labels as $data)
                            <option value="{{$data->id}}">{{$data->name}}</option>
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
                    <div id="snow-editor-create" style="height: 300px;"></div>
                      <input type="hidden" id="quill_html_create" name="declaration_text"></input>                       
                  </div>                  
                </div>               
                <div class="row mb-3">
                  <div class="col-md-6">
                      <label for="q1" class="form-label">Q1 <span class="required_min">*</span></label>
                      <input type="text" name="q1" value="{{old('q1')}}" class="form-control @error('q1') is-invalid @enderror" required>
                      @error('q1')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror
                  </div>
                  <div class="col-md-6">
                    <label for="q2" class="form-label">Q2 <span class="required_min">*</span></label>
                    <input type="text" name="q2"  value="{{old('q2')}}" class="form-control @error('q2') is-invalid @enderror" required>
                      @error('q2')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>           
                </div>
                <div class="row mb-3">
                   <div class="col-md-6">
                    <label for="q3" class="form-label">Q3 <span class="required_min">*</span></label>
                    <input type="text" name="q3"  value="{{old('q3')}}" class="form-control @error('q3') is-invalid @enderror" required>
                      @error('q3')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror          
                  </div>
                  <div class="col-md-6">
                    <label for="q4" class="form-label">Q4 <span class="required_min">*</span></label>
                    <input type="text" name="q4"  value="{{old('q4')}}" class="form-control @error('q4') is-invalid @enderror" required>
                      @error('q4')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>            
                </div>                
                
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q5" class="form-label">Q5 <span class="required_min">*</span></label>
                    <input type="text" name="q5"  value="{{old('q5')}}" class="form-control @error('q5') is-invalid @enderror" required>
                      @error('q5')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                  <div class="col-md-6">
                    <label for="q6" class="form-label">Q6 <span class="required_min">*</span></label>
                    <input type="text" name="q6"  value="{{old('q6')}}" class="form-control @error('q6') is-invalid @enderror" required>
                      @error('q6')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                             
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q7" class="form-label">Q7 <span class="required_min">*</span></label>
                    <input type="text" name="q7"  value="{{old('q7')}}" class="form-control @error('q7') is-invalid @enderror" required>
                      @error('q7')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                  <div class="col-md-6">
                    <label for="q8" class="form-label">Q8 <span class="required_min">*</span></label>
                    <input type="text" name="q8"  value="{{old('q8')}}" class="form-control @error('q8') is-invalid @enderror" required>
                      @error('q8')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                              
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q9" class="form-label">Q9 <span class="required_min">*</span></label>
                    <input type="text" name="q9"  value="{{old('q9')}}" class="form-control @error('q9') is-invalid @enderror" required>
                      @error('q9')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                  <div class="col-md-6">
                    <label for="q10" class="form-label">Q10 <span class="required_min">*</span></label>
                    <input type="text" name="q10"  value="{{old('q10')}}" class="form-control @error('q10') is-invalid @enderror" required>
                      @error('q10')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>                              
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="q11" class="form-label">Q11 <span class="required_min">*</span></label>
                    <input type="text" name="q11"  value="{{old('q11')}}" class="form-control @error('q11') is-invalid @enderror" required>
                      @error('q11')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                  <div class="col-md-6">
                    <label for="q12" class="form-label">Q12 <span class="required_min">*</span></label>
                    <input type="text" name="q12"  value="{{old('q12')}}" class="form-control @error('q12') is-invalid @enderror" required>
                      @error('q12')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror            
                  </div>
                           
                </div>
                <div class="text-start">                  
                  <button type="submit" class="btn btn-dark waves-effect waves-light">Submit</button>                    
                </div>
              </form>
            </div>
          </div> <!-- end card -->
        </div>
      </div> <!-- end row -->                   
    </div> <!-- container-fluid -->
  </div> <!-- content -->
  <!-- /.content -->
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
    var quill = new Quill("#snow-editor-create", {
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
        document.getElementById("quill_html_create").value = quill.root.innerHTML;
    });  
 </script>
@endsection