@extends('layouts.app')
@section('content')   
  <div class="content">
    <div class="container-fluid">
      <div class="row mb-3 mt-2">
        <div class="col-lg-6">
        <h4 class="mb-3 mt-1 header-title">Edit Time</h4>
        </div><!-- /.col -->
        <div class="text-end col-lg-6">
          <a href="{{route('times.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
        </div>         
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <form action="{{route('times.update',$data->id)}}" id="timerForm" method="POST">
                @csrf
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="" class="form-label">Times In Minutes<span class="required_min">*</span></label>
                    <input type="text" name="minutes" id="minutes" value="{{$data->minutes}}" class="form-control @error('minutes') is-invalid @enderror" maxlength="3" required>
                    @error('minutes')
                      <span class="error invalid-feedback">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="row mb-2">
                  <div class="col-md-4">
                    <div class="col-md-2">
                      <label for="status"  class="form-label">Status</label>
                    </div>
                    <div class="col">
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
    $('#minutes').on('input', function () {
      this.value = this.value.replace(/[^0-9]/g, ''); // removes non-digits
    });
</script>
@endsection