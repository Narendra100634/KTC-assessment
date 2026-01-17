@extends('layouts.app')
@section('content')
    <div class="content">
        <div class="container-fluid">  
            @if(session('success'))
                <p>{{ session('success') }}</p>
            @endif        
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body table-responsive">
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <h4 class="mb-3 mt-1 header-title">Module Mapping</h4>
                                </div><!-- /.col -->
                                <div class="text-end col-lg-6">
                                    <a href="{{route('questionset.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
                                </div>
                            </div><!-- /.row -->
                            <form action="{{ route('questionset.moduleupdate',$userId) }}" method="POST">
                                @csrf
                                <div class="row mb-3"> 
                                    @if (isset($questions))   
                                        <div class="col-md-12">                        
                                            <label for="employee_name"><b>Question:</b>
                                                <span style="padding-left: 5px;">{{$questions->question_text}}</span>
                                                <span style="padding-left: 5px;">
                                                    @if($questions->question_image != null || $questions->question_image != "")
                                                        <img class="img" src="{{ asset('questionImage/'.$questions->question_image) }}" width="50px" height="50px" alt=""/>                            
                                                    @endif
                                                </span>
                                            </label>																 
                                        </div>                                       
                                    @endif
                                </div>
                                <div class="accordion accordion-bordered" id="BorderedaccordionExample">
                                    <div class="row mb-3">
                                        @foreach($categories as $category)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="{{ $category->id }}">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#category-{{ $category->id }}" aria-expanded="true" aria-controls="category-{{$category->id }}">
                                                        {{-- <input type="checkbox" class="select-all" data-category-id="{{ $category->id }}" @if(count(array_intersect($category->subcategories->pluck('id')->toArray(), $selectedSubcategories)) == $category->subcategories->count()) checked @endif> &nbsp;&nbsp;&nbsp; --}}
                                                        {{ $category->name }}
                                                    </button>                                                   
                                                </h2>
                                                <div id="category-{{ $category->id }}" class="accordion-collapse collapse {{ (!empty($mdata) && in_array($category->id, $mdata)) || (empty($mdata) && $loop->index == 0) ? 'show' : '' }} " aria-labelledby="{{ $category->id }}" data-bs-parent="#BorderedaccordionExample" style="">
                                                    <div class="accordion-body">
                                                        {{-- <div class="mb-2 form-check">
                                                            <input type="checkbox" id="select-all{{$category->id}}" class="form-check-input">
                                                            <label class="form-check-input">
                                                                 <span class="ms-1 ">
                                                                    Check All
                                                                </span> 
                                                            </label>
                                                        </div> --}}

                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" name="category_id" class="form-check-input"  id="select-all{{$category->id}}">
                                                            <label class="form-check-label" for="select-all{{$category->id}}">
                                                                Check All
                                                            </label>
                                                        </div>

                                                        @foreach($category->subcategories as $subcategory)
                                                            <div class="form-check mb-2">
                                                                <input type="checkbox"  name="subcategories[]" value="{{ $subcategory->id }}" id="sub-check{{$category->id}}" class="form-check-input subcategory-checkbox check-all{{$category->id}} mr-2"  data-category-id="{{ $category->id }}" @if(in_array($subcategory->id, $selectedSubcategories)) checked @endif>
                                                                <label class="form-check-label" for="sub-check{{$category->id}}">
                                                                    {{ $subcategory->name }}
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>                                                      
                                <div class="row mb-3">
                                    <div class="col">
                                        <button class="btn btn-dark">Assign</button>                    
                                    </div>
                                </div>
                            </form>
                        </div><!-- /.card -->
                    </div>
                </div>                           
            </div><!-- /.container-fluid -->
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        $('#select-all1').click(function() {
            $('.check-all1').prop('checked', this.checked);
        });

        $('#select-all2').click(function() {
            $('.check-all2').prop('checked', this.checked);
        });

        $('#select-all3').click(function() {
            $('.check-all3').prop('checked', this.checked);
        })
    </script>
@endsection
