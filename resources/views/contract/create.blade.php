@extends('layouts.app')
@section('content')
  <link href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
  
    <div class="content">
      <div class="container-fluid">
        <div class="row mb-3 mt-2">
          <div class="col-lg-6">
          <h4 class="mb-3 mt-1 header-title">Create New Contract</h4>
          </div><!-- /.col -->
          <div class="text-end col-lg-6">
            <a href="{{route('contract.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
          </div>         
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <form action="{{ route('contract.save')}}" method="POST">
                  @csrf
                  <div class="row mb-3">
                    <div class="col-md-6">
                      <label for="contract_name" class="form-label">Contract Name<span class="required_min">*</span></label>
                      <input type="text" name="contract_name" id="contract_name" value="{{old('contract_name')}}" class="form-control @error('contract_name') is-invalid @enderror" required>
                      @error('contract_name')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror
                    </div>                    
                      <div class="col-md-6">
                        <label for="language_id" class="form-label">Language Name <span class="required_min">*</span></label>
                        <select name="language_id" id="language_id" class="form-select  @error('language_id') is-invalid @enderror" required>
                          <option value="{{ old('language_id') }}" selected disabled>Select Language Name</option>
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
                        <label for="" class="form-label">Contract Text<span class="required_min">*</span></label>                      
                        <div id="snow-editor-create" style="height: 300px;"></div>
                        <input type="hidden" id="quill_html_create" name="contract_text"></input>             
                      </div>                  
                    </div>                  
                    <div class="text-start">                  
                      <button type="submit" class="btn btn-dark waves-effect waves-light">Submit</button>                    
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