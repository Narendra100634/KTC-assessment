@extends('layouts.app')
@section('content')
   
      <div class="content">
        <div class="container-fluid">
          <div class="row mb-3 mt-2">
            <div class="col-lg-6">
            <h4 class="mb-3 mt-1 header-title">Edit Contract</h4>
            </div><!-- /.col -->
            <div class="text-end col-lg-6">
                <a href="{{route('contract.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
            </div>         
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <form action="{{route('contract.update',$data->id)}}" method="POST">
                    @csrf
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label for="" class="form-label">Contract Name<span class="required_min">*</span></label>
                        <input type="text" name="contract_name" id="contract_name" value="{{$data->contract_name}}" class="form-control @error('contract_name') is-invalid @enderror" required>
                        @error('contract_name')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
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
                        <label for="" class="form-label">Contract Text<span class="required_min">*</span></label>                      
                        <div id="snow-editor-edit" style="height: 300px;">{!! $data->contract_text !!}</div>
                        <input type="hidden" id="quill_html_edit" name="contract_text" value="{{$data->contract_text}}" ></input>                       
                      </div>                  
                    </div> 
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label for="status"  class="form-label">Status</label>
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