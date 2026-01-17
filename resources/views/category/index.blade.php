@extends('layouts.app')
@section('content')
<div class="content">
  <!-- Start Content-->
  <div class="container-fluid">                  
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body table-responsive">
            <div class="row mb-2">
              <div class="col-lg-6">
              <h4 class="mb-3 mt-1 header-title">Manage Category</h4>
              </div><!-- /.col -->
              <div class="text-xxl-end col-lg-6">
                <a href="{{route('category.create')}}" class="float-sm-right"><button  class="btn btn-dark">Add New</button></a>
              </div>
            </div><!-- /.row -->
            <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive nowrap">
              <thead>
                <tr>
                  <th>Category Name</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($datas as $data)
                  <tr>                       
                    <td>{{$data->name}}</td>
                    <td>
                      <span class="badge me-1 bg-success {{($data->status == 1)?'bg-success':'bg-danger'}}">{{ ($data->status == 1) ? 'Active' : 'InActive' }}</span>
                    </td>
                    <td> 
                      <a href="{{ route('category.edit',$data->id) }}"> 
                        <i class="fas fa-edit"></i>
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div> <!-- end row -->
  </div> <!-- container-fluid -->
</div> 
@endsection
