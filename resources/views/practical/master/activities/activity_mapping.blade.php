@extends('layouts.app')
@section('content')
    <div class="content">
        <div class="container-fluid">  
                    
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body table-responsive">
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <h4 class="mb-3 mt-1 header-title">Module Mapping</h4>
                                </div><!-- /.col -->
                                <div class="text-end col-lg-6">
                                    <a href="{{route('activity.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
                                </div>
                            </div><!-- /.row -->
                            <form  method="POST" action="{{route('activity.moduleMapingSave', $activity->id)}}">
                                @csrf
                                <div class="row mb-3">                                                               
                                    @if (isset($activity))   
                                        <div class="col-md-12">                        
                                            <span><b>Activity:</b> <span class="mms-2">{{$activity->name}}</span></span>								 
                                        </div>                                       
                                    @endif
                                </div>
                                <div class="accordion accordion-bordered" id="BorderedaccordionExample">
                                    <div class="row mb-3">
                                        @foreach($categories as $category)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="{{ $category['cat_id'] }}">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#category-{{ $category['cat_id'] }}" aria-expanded="true" aria-controls="category-{{ $category['cat_id'] }}">
                                                        {{ $category['category_name'] }}
                                                    </button>                                                   
                                                </h2>
                                                <div id="category-{{ $category['cat_id'] }}" class="accordion-collapse collapse {{ ($loop->index == 0) ? 'show' : '' }} " aria-labelledby="{{ $category['cat_id'] }}" data-bs-parent="#BorderedaccordionExample">
                                                    <div class="accordion-body">                                                      
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" name="category" value="{{$category['cat_id']}}" class="form-check-input"  id="select-all{{$category['cat_id']}}">
                                                            <label class="form-check-label" for="select-all{{$category['cat_id']}}">
                                                                Check All
                                                            </label>
                                                        </div>
                                                        @foreach($category['modules'] as $subcategory)
                                                            <div class="form-check mb-2">
                                                                <input type="checkbox"  name="subcategories[]" value="{{ $subcategory['id'] }}" id="select-allNa{{$subcategory['id']}}" class="form-check-input subcategory-checkbox check-all{{$category['cat_id']}} mr-2"  data-category-id="{{ $category['cat_id'] }}">
                                                                <span class="form-check-label">{{ $subcategory['title'] ? $subcategory['title'] : '' }}</span>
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
        $('#select-all4').click(function() {
            $('.check-all4').prop('checked', this.checked);
        })
    </script>
@endsection
