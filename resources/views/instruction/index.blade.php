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
              <h4 class="mb-3 mt-1 header-title">Manage Instruction</h4>
              </div><!-- /.col -->
              <div class="text-end col-lg-6">
                <a href="{{route('instruction.create')}}" class="float-sm-right"><button  class="btn btn-dark">Add New</button></a>
              </div>
            </div><!-- /.row -->
            <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive wrap">
                    <thead>
                      <tr>
                        <th>Language Name</th>
                        <th>Instruction Text</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($datas as $data)
                        <tr>                          
                          <td>{{$data->language_name}}</td>                 
                          <td><span>{!! $data->instruction_text !!}</span></td>
                          @if($data->status == '1')
                            <td><span class="badge me-1 bg-success">{{ $data->status ? 'Active' : 'Active' }}</span></td>
                            @else
                            <td><span class="badge me-1 bg-danger">{{ $data->status ? 'InActive' : 'InActive' }}</span></td>
                          @endif
                          <td> 
                            <a href="{{ route('instruction.edit',$data->id) }}"> 
                              <i class="fas fa-edit"></i>
                            </a>
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div><!-- /.card -->
            </div>
          </div>
          <!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
    
@endsection