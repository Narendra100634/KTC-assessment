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
                                    <h4 class="mb-3 mt-1 header-title">Edit Module Mapping</h4>
                                </div><!-- /.col -->
                                <div class="text-end col-lg-6">
                                    <a href="{{route('activity.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
                                </div>
                            </div><!-- /.row -->
                            <form action="{{route('activity.moduleMapingSave', $activity->id)}}" method="POST">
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
                                        <!-- @foreach($categories as $category)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="{{ $category['cat_id'] }}">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#category-{{ $category['cat_id'] }}" aria-expanded="true" aria-controls="category-{{$category['cat_id'] }}">
                                                        {{ $category['category_name'] }}
                                                    </button>                                                  
                                                </h2>          
                                                <div id="category-{{ $category['cat_id'] }}" class="accordion-collapse collapse {{ (!empty($mdata) && in_array($category['cat_id'], $mdata)) || (empty($mdata) && $loop->index == 0) ? 'show' : '' }}" aria-labelledby="{{ $category['cat_id'] }}" data-bs-parent="#BorderedaccordionExample" style="">
                                                    <div class="accordion-body"> 
                                                    
                                                        <input type="hidden" name="category" value="{{$category['cat_id']}}" class="form-check-input"  id="select-all{{$category['cat_id']}}">
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" name="category1" value="{{$category['cat_id']}}" class="form-check-input"  id="select-all{{$category['cat_id']}}">
                                                            <label class="form-check-label" for="select-all{{$category['cat_id']}}">
                                                                Check All
                                                            </label>
                                                        </div>
 
                                                        @foreach($category['modules'] as $subcategory)
                                                            <div class="form-check mb-2">
                                                                
                                                                <input type="checkbox"  name="subcategories[]" value="{{ $subcategory['id'] }}" id="sub-check{{$category['cat_id']}}" class="form-check-input subcategory-checkbox check-all{{$category['cat_id']}} mr-2"  data-category-id="{{ $category['cat_id'] }}"  @if(in_array($subcategory['id'], $selectedSubcategories)) checked @endif>
                                                                <label class="form-check-label" for="sub-check{{$category['cat_id']}}">
                                                                    {{ $subcategory['title'] ? $subcategory['title'] : '' }}
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach -->


                                        @foreach($categories as $category)
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="{{ $category['cat_id'] }}">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#category-{{ $category['cat_id'] }}" aria-expanded="true" aria-controls="category-{{$category['cat_id'] }}">
                                                        {{ $category['category_name'] }}
                                                    </button>                                                  
                                                </h2>          
                                                <div id="category-{{ $category['cat_id'] }}" class="accordion-collapse collapse {{ (!empty($mdata) && in_array($category['cat_id'], $mdata)) || (empty($mdata) && $loop->index == 0) ? 'show' : '' }}" aria-labelledby="{{ $category['cat_id'] }}">
                                                    <div class="accordion-body"> 

                                                        {{-- Placeholder for dynamically added hidden input --}}
                                                        <div id="category-hidden-{{ $category['cat_id'] }}"></div>

                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input select-all" data-category-id="{{ $category['cat_id'] }}" id="select-all{{ $category['cat_id'] }}">
                                                            <label class="form-check-label" for="select-all{{ $category['cat_id'] }}">Check All</label>
                                                        </div>

                                                        @foreach($category['modules'] as $subcategory)
                                                            <div class="form-check mb-2">
                                                                <input type="checkbox" name="subcategories[]" value="{{ $subcategory['id'] }}" id="sub-check-{{ $subcategory['id'] }}" class="form-check-input subcategory-checkbox" data-category-id="{{ $category['cat_id'] }}" @if(in_array($subcategory['id'], $selectedSubcategories)) checked @endif>
                                                                <label class="form-check-label" for="sub-check-{{ $subcategory['id'] }}">
                                                                    {{ $subcategory['title'] ?? '' }}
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

        $('#select-all4').click(function() {
            $('.check-all4').prop('checked', this.checked);
        })

        document.addEventListener('DOMContentLoaded', function () {
            const subcategoryCheckboxes = document.querySelectorAll('.subcategory-checkbox');

            function updateCategoryHiddenInputs() {
                const categoryMap = {};

                // Track which categories have at least one subcategory checked
                subcategoryCheckboxes.forEach(checkbox => {
                    const categoryId = checkbox.dataset.categoryId;
                    if (!categoryMap[categoryId]) categoryMap[categoryId] = false;
                    if (checkbox.checked) categoryMap[categoryId] = true;
                });

                // Add or remove hidden input for each category
                Object.keys(categoryMap).forEach(categoryId => {
                    const container = document.getElementById(`category-hidden-${categoryId}`);
                    container.innerHTML = ''; // Clear it first

                    if (categoryMap[categoryId]) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'category[]';
                        input.value = categoryId;
                        container.appendChild(input);
                    }
                });
            }

            // Initial run (if any checkboxes pre-checked)
            updateCategoryHiddenInputs();

            // Attach event listener
            subcategoryCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateCategoryHiddenInputs);
            });
        });
    </script>
@endsection