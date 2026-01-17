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
              <h4 class="mb-3 mt-1 header-title">Manage Health Declaration</h4>
              </div><!-- /.col -->
              <div class="text-end col-lg-6">
                <a href="{{route('health.create')}}" class="float-sm-right"><button  class="btn btn-dark">Add New</button></a>
              </div>
            </div><!-- /.row -->
            <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive wrap">
              <thead>
                <tr>
                  <th>Language Name</th>
                  <th>Health Declaration Name</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($datas as $data)
                  <tr>                       
                    <td>{{$data->language_name}}</td>
                    <td>{{$data->name}}</td>
                    @if($data->status == '1')
                      <td><span class="badge me-1 bg-success">{{ $data->status ? 'Active' : 'Active' }}</span></td>
                      @else
                      <td><span class="badge me-1 bg-danger">{{ $data->status ? 'InActive' : 'InActive' }}</span></td>
                    @endif
                    <td> 
                      <a href="#" data-bs-toggle="modal"  data-bs-target="#scrollable-modal-{{ $data->id }}">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                      </a>
                      <a href="{{ route('health.edit',$data->id) }}" style="margin-left:10px;"> 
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
                              <span>{!! $data->declaration_text !!}</span>
                              <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive wrap">
                                <thead>
                                  <tr>
                                    <th>The following condition could pose a risk when you actively participate in training</th>                                    
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr>
                                    <td>1. {{$data->q1}}</td>
                                  </tr>
                                  <tr>
                                    <td>2. {{$data->q2}}</td>
                                  </tr>
                                  <tr>
                                    <td>3. {{$data->q3}}</td>                                
                                  </tr>
                                  <tr>
                                    <td>4. {{$data->q4}}</td>                                
                                  </tr>
                                  <tr>
                                    <td>5. {{$data->q5}}</td>
                                  </tr>
                                  <tr>
                                    <td>6. {{$data->q6}}</td>
                                  </tr>
                                  <tr>
                                    <td>7. {{$data->q7}}</td>
                                  </tr>
                                  <tr>
                                    <td>8. {{$data->q8}}</td>
                                  </tr>
                                  <tr>
                                    <td>9. {{$data->q9}}</td>
                                  </tr>
                                  <tr>
                                    <td>10. {{$data->q10}}</td>
                                  </tr>
                                  <tr>
                                    <td>11. {{$data->q11}}</td>
                                  </tr>
                                  <tr>
                                    <td>12. {{$data->q12}}</td>
                                  </tr>
                                </tbody>
                              </table>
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
        </div>
      </div>
    </div> <!-- end row -->
  </div> <!-- container-fluid -->
</div> 
@endsection
