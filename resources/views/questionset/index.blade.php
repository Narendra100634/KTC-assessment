@extends('layouts.app')
@section('content')
<style>
  .letter-circle {
    width: 25px;
    height: 25px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    border: 2px solid #ccc;
    color: #555;
    background: #fff;
    flex: 0 0 34px;
    font-size: 14px;
  }
  .letter-circle.is-correct {
    border-color: #28a745 !important;
    background-color: #28a745 !important;
    color: #fff !important;
  }
</style>
<div class="content">
  <div class="container-fluid">                 
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body table-responsive">
            <div class="row mb-2">
              <div class="col-lg-6">
                <h4 class="mb-3 mt-1 header-title">Manage Question Bank</h4>
              </div>
              <div class="text-end col-lg-6">
                <a href="{{route('questionset.create')}}" class="float-sm-right"><button  class="btn btn-dark">Add New</button></a>
              </div>
            </div>
            <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive wrap">
              <thead>
                <tr>
                  <th>Question</th>                                            
                  <th>Language</th>
                  <th>Module Count</th>      
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>  
              <tbody>
                @foreach($datas as $data)
                  <tr>
                    <td>{{$data->question_text}}<br>
                      @if($data->question_image != null || $data->question_image != "")
                        <img class="img" src="{{ asset('questionImage/'.$data->question_image) }}" width="50px" height="50px" alt=""/>                            
                      @endif
                    </td>  
                    <td>{{$data->language_name}}</td>        
                      @php                     
                        $count = \DB::table('questionmodules')->where('questionset_id', $data->id)->count();                      
                      @endphp  
                    <td>
                      @if ($count > 0)    
                        ({{ $count ? $count  : '' }}) <a class="link-info text-decoration-underline link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="{{ route('questionset.managequestioncreate',$data->id) }}" title="Edit"> 
                          Edit
                        </a>              
                      @else
                        (0) <a class="link-info text-decoration-underline link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="{{ route('questionset.managequestion',$data->id) }}" title="Add Module mapping"> 
                        Add
                        </a>
                      @endif
                    </td> 
                    <td><span class="badge me-1 bg-success {{($data->status == 1)?'bg-success':'bg-danger'}}">{{ ($data->status == 1) ? 'Active' : 'InActive' }}</span></td>            
                    <td> 
                      <a href="#exampleModal{{$data->id}}" data-bs-toggle="modal" data-bs-target="#exampleModal{{$data->id}}">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a href="{{ route('questionset.edit',$data->id) }}" style="margin-left:10px;" title="Edit"> 
                        <i class="fas fa-edit"></i>
                      </a>
                      <div class="modal fade" id="exampleModal{{$data->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel">Question Review</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">   
                                {{--<div class="row odd even">
                                  <label for="market_segment" class="form-label-question"><span>Q.1</span>{{$data->question_text}}<br>
                                      @if($data->question_image != null || $data->question_image != "")
                                      <img class="img" style="margin-left: 29px;" src="{{ asset('questionImage/'.$data->question_image) }}" width="150px" height="150px" alt=""/>                            
                                      @endif
                                  </label>
                                  <div style="display:flex;"> 
                                      <div class="form-check form-check-inline">
                                      <label class="form-check-label">
                                          @if($data->option1_image != null || $data->option1_image != "")
                                          <img class="img" src="{{ asset('optionImage/'.$data->option1_image) }}" width="150px" height="150px" alt=""/>                            
                                          @endif
                                          <input type="radio" class="form-check-input" type="radio"  {{ $data->correct_answer == "A" ? "checked" : "" }}  disabled > 
                                          
                                          {{$data->option1_text}}
                                      </label>
                                      
                                      </div>
                                      <div class="form-check form-check-inline" style="margin-left: 9rem;">
                                      <label class="form-check-label">
                                          @if($data->option2_image != null || $data->option2_image != "")
                                          <img class="img" src="{{ asset('optionImage/'.$data->option2_image) }}" width="150px" height="150px" alt=""/>                            
                                          @endif
                                          <input type="radio" class="form-check-input"  {{ $data->correct_answer == "B" ? "checked" : "" }} disabled > 
                                          {{$data->option2_text}}
                                      </label>
                                      </div> 
                                  </div> 
                                  <div style="display:flex;">
                                      <div class="form-check form-check-inline">
                                      <label class="form-check-label">
                                          @if($data->option3_image != null || $data->option3_image != "")
                                          <img class="img" src="{{ asset('optionImage/'.$data->option3_image) }}" width="150px" height="150px" alt=""/>                            
                                          @endif
                                          <input type="radio" class="form-check-input"  {{ $data->correct_answer=="C" ? "checked" : "" }}  disabled > 
                                                                          
                                          {{$data->option3_text}}
                                      </label>
                                      </div>
                                      <div class="form-check form-check-inline" style="margin-left: 9rem;">
                                      <label class="form-check-label">
                                          @if($data->option4_image != null || $data->option4_image != "")
                                          <img class="img" src="{{ asset('optionImage/'.$data->option4_image) }}" width="150px" height="150px" alt=""/>                            
                                          @endif
                                          <input type="radio" class="form-check-input"  {{ $data->correct_answer=="D" ? "checked" : "" }} disabled> 
                                                                      
                                          {{$data->option4_text}}
                                      </label>
                                      </div>    
                                  </div>                               
                              </div> --}}
                            

                              <div class="row mb-1">
                                <div class="col-md-8">
                                  <div><strong>Q{{$loop->iteration}}.{{$data->question_text}}</strong></div>
                                </div> 
                                @if($data->question_image != null || $data->question_image != "")
                                  <div class="col-md-4">                                  
                                    <img class="img" style="margin-left: 29px;" src="{{ asset('questionImage/'.$data->question_image) }}" width="150px" height="150px" alt=""/>                            
                                  </div>                       
                                @endif
                              </div>
                              <div class="row mb-2">   
                                <div class="col-sm-6 mb-1 border p-1">
                                  <div class="option-card">
                                    <div class="letter-circle float-start {{($data->correct_answer == 'A')? 'is-correct' : ''}}">A</div>
                                    <div class="option-text float-start ms-1 mt-1">{{$data->option1_text}}
                                      @if($data->option1_image != null || $data->option1_image != "")
                                        <div>
                                          <img src="{{ asset('optionImage/'.$data->option1_image) }}" alt="Option A">
                                        </div>
                                      @endif                                    
                                    </div>
                                  </div>
                                </div>                                                                              
                                <div class="col-sm-6 mb-1 border p-1">
                                  <div class="option-card">
                                    <div class="letter-circle float-start {{($data->correct_answer == 'B')? 'is-correct' : ''}}">B</div>
                                    <div class="option-text float-start ms-1 mt-1">{{$data->option2_text}}
                                      @if($data->option2_image != null || $data->option2_image != "")
                                        <div>
                                          <img src="{{ asset('optionImage/'.$data->option2_image) }}" alt="Option A">
                                        </div>
                                      @endif
                                    </div>
                                  </div>
                                </div>                                                                              
                                <div class="col-sm-6 border p-1">
                                  <div class="option-card">
                                    <div class="letter-circle float-start {{($data->correct_answer == 'C')? 'is-correct' : ''}}">C</div>
                                    <div class="option-text float-start ms-1 mt-1">{{$data->option3_text}}
                                      @if($data->option3_image != null || $data->option3_image != "")
                                        <div>
                                          <img src="{{ asset('optionImage/'.$data->option3_image) }}" alt="Option C">
                                        </div>
                                      @endif
                                    </div>
                                  </div>
                                </div>                                                                              
                                <div class="col-sm-6 border p-1">
                                  <div class="option-card">
                                    <div class="letter-circle float-start {{($data->correct_answer == 'D')? 'is-correct' : ''}}">D</div>
                                    <div class="option-text float-start ms-1 mt-1">{{$data->option4_text}}
                                      @if($data->option4_image != null || $data->option4_image != "")
                                        <div>
                                          <img src="{{ asset('optionImage/'.$data->option4_image) }}" alt="Option D">
                                        </div>
                                      @endif
                                    </div>
                                  </div>
                                </div>   
                              </div>

                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>                  
            </table>
          </div>
        </div>
      </div>
    </div>    
  </div>
</div>
@endsection