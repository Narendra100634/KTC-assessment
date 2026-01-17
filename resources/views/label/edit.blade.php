@extends('layouts.app')
@section('content')
   
      <div class="content">
        <div class="container-fluid">
          <div class="row mb-3 mt-2">
            <div class="col-lg-6">
            <h4 class="mb-3 mt-1 header-title">Edit Language</h4>
            </div><!-- /.col -->
            <div class="text-end col-lg-6">
              <a href="{{route('label.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
            </div>         
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <form action="{{route('label.update',$data->id)}}" method="POST">
                    @csrf
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label for="" class="form-label">Language Name<span class="required_min">*</span></label>
                        <input type="text" name="name" id="name" value="{{$data->name}}" class="form-control @error('name') is-invalid @enderror" placeholder="Category Name" required>
                        @error('name')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="row mb-2">
                      <div class="col-md-4">
                        <div class="col-md-2">
                          <label for="status"  class="form-label">Status</label>
                        </div>
                        <div class="col-md-4">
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