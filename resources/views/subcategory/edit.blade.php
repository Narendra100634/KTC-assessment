@extends('layouts.app')
@section('content')
     
      <div class="content">
        <div class="container-fluid">
          <div class="row mb-3 mt-2">
            <div class="col-md-6">
              <h3 class="m-0">Edit Training Module</h3>
            </div><!-- /.col -->
            <div class="text-end col-sm-6">
              <a href="{{route('subcategory.subcategory_module')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>            
            </div>
          
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="card card-danger card-outline">
                <div class="card-body">
                  <form action="{{route('subcategory.update',$data->id)}}" method="POST">
                    @csrf
                    <div class="row mb-3">
                      <div class="col-md-4">
                        <label for="cat_id" class="form-label">Category Name<span class="required_min">*</span></label>
                        <select name="cat_id" id="cat_id" class="form-select @error('cat_id') is-invalid @enderror" required>
                          @foreach($cats as $cat)
                            <option value="{{ $cat->id }}" {{ $cat->id == $data->cat_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                          @endforeach
                        </select>
                        @error('cat_id')
                          <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
                      </div>
                      <div class="col-md-4">
                        <label for="" class="form-label">Subcategory Name<span class="required_min">*</span></label>
                        <input type="text" name="name" id="name" value="{{$data->name}}" class="form-control @error('name') is-invalid @enderror" placeholder="Category Name" required>
                        @error('name')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
                      </div>
                      <div class="col-md-4">
                        <label class="form-label d-block">Module Type</label>
                        <div class="form-check">
                          <input type="checkbox" name="pre" class="form-check-input" value="1" {{ in_array($data->pre, [0,1], true) ? 'checked' : '' }} >
                          <label class="form-check-label">Pre</label>
                        </div>
                        <div class="form-check">
                          <input type="checkbox" name="post" class="form-check-input" value="1" {{ $data->pre == 1 ? 'checked' : '' }}>
                          <label class="form-check-label">Post</label>
                        </div>
                      </div>
                      <div class="col-md-4">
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
      <script>
        document.querySelector('input[name="post"]').addEventListener('change', function () {
    if (this.checked) {
        document.querySelector('input[name="pre"]').checked = true;
    }
});
</script>
      </script>
@endsection