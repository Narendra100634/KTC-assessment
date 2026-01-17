@extends('layouts.app')
@section('content')
  <link href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
  

    <div class="content">
      <div class="container-fluid">
        <div class="row mb-3 mt-2">
          <div class="col-lg-6">
              <h3>Create New Training Module</h3>
          </div><!-- /.col -->
          <div class="text-end col-lg-6">
              <a href="{{route('subcategory.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
          </div>         
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="card card-danger card-outline">
              <div class="card-body">
                <form action="{{ route('subcategory.save')}}" method="POST">
                  @csrf
                  <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="cat_id" class="form-label">Category Name <span class="required_min">*</span></label>
                        <select name="cat_id" id="cat_id" class="form-select  @error('cat_id') is-invalid @enderror" required>
                            <option value="{{ old('cat_id') }}" selected disabled>Select Category Name</option>
                            @foreach ($cats as $data)
                                <option value="{{$data->id}}">{{$data->name}}</option>
                            @endforeach
                        </select>
                        @error('cat_id')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror 
                    </div> 
                    <div class="col-md-6">
                      <label for="" class="form-label">Subcategory Name<span class="required_min">*</span></label>
                      <input type="text" name="name" id="name" value="{{old('name')}}" class="form-control @error('name') is-invalid @enderror" placeholder="Category Name" required>
                      @error('name')
                        <span class="error invalid-feedback">{{ $message }}</span>
                      @enderror
                    </div>                    
                  </div>                    
                  <div class="row vcard">
                    <div class="col">
                      <button class="btn btn-dark">Save</button>                    
                    </div>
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
