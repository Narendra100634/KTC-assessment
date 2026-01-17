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
              <h4 class="mb-3 mt-1 header-title">Manage Assessment Contract</h4>
              </div><!-- /.col -->
              <div class="text-end col-lg-6">
                <a href="{{route('contract.create')}}" class="float-sm-right"><button  class="btn btn-dark">Add New</button></a>
              </div>
            </div><!-- /.row -->
            <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive nowrap">
                    <thead>
                      <tr>
                        <th>Language Name</th>
                        <th>Contract Name</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($datas as $data)
                        <tr>
                          <td>{{$data->language_name}}</td>
                          <td>{{$data->contract_name}}</td>
                          @if($data->status == '1')
                            <td><span class="badge me-1 bg-success">{{ $data->status ? 'Active' : 'Active' }}</span></td>
                            @else
                            <td><span class="badge me-1 bg-danger">{{ $data->status ? 'InActive' : 'InActive' }}</span></td>
                          @endif
                          <td style="white-space: inherit;"> 
                            <a href="#" data-bs-toggle="modal"  data-bs-target="#scrollable-modal-{{ $data->id }}">
                              <i class="fas fa-eye" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('contract.edit',$data->id) }}" style="margin-left:10px;" title="Edit"> 
                              <i class="fas fa-edit"></i>
                            </a>
                            
                            <!-- Standard  modal -->
                            <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#standard-modal">Standard Modal</button> -->
                            <!-- Long Content Scroll Modal -->
                            <div class="modal fade" id="scrollable-modal-{{ $data->id }}" tabindex="-1" role="dialog" aria-labelledby="scrollableModalTitle" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                      <h5 class="modal-title" id="scrollableModalTitle">{{$data->contract_name}}</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body nowrap">
                                    <span>{!! $data->contract_text !!}</span>
                                  </div>
                                </div><!-- /.modal-content -->
                              </div><!-- /.modal-dialog -->
                            </div><!-- /.modal -->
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