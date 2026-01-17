@extends('layouts.app')
@section('content')
  <link href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>  
    <div class="content">
      <div class="container-fluid">
        <div class="row mb-2 mt-2">
          <div class="col-lg-6">
            <h4 class="mb-3 mt-1 header-title">Create New Language</h4>
          </div><!-- /.col -->
          <div class="text-end col-lg-6">
            <a href="{{route('label.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
          </div>         
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <form action="{{ route('label.save')}}" method="POST">
                  @csrf
                  <div class="row mb-3">
                    <div class="col-md-6">
                      <label for="" class="form-label">Language Name<span class="required_min">*</span></label>
                      <input type="text" name="name" id="name" value="{{old('name')}}" class="form-control @error('name') is-invalid @enderror" placeholder="Language Name" required>
                      @error('name')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror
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
   
  <script>
    function fireSweetAlert() {
      Swal.fire(          
        'Category!',
        'Update Successfully!',
        'success'
      )
    }
 </script>
@endsection
