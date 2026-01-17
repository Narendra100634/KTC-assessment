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
              <h4 class="mb-3 mt-1 header-title">Manage Practical Assessment Module Mapping</h4>
              </div><!-- /.col -->
            </div><!-- /.row -->
              <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive wrap">
                <thead>
                  <tr>
                    <th>Category Name</th>
                    <th>Training Module Name</th>
                    <th>Practical Assessment Maped Count</th>
                  </tr>
                </thead>
                <tbody>
                   @foreach($categories as $category)
                    @php 
                    $rowspan = count($category['modules']); 
                     $category_name = $category['category_name'];
                    @endphp
                    @foreach($category['modules'] as $index => $module)
                      <tr>                        
                        <td>{{ $category_name }}</td>                       
                        <td>{{ $module['title'] }}</td>
                          @php                          
                            $countQuestion =  App\Models\Activitymodule::where('subcategory_id', $module['id'])->get();
                            $total = count($countQuestion);                            
                          @endphp
                        <td> 
                          <a class="link-info text-decoration-underline link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="{{ route('activitymodulemap', $module['id']) }}" class="text-decoration-none">{{ $total }}</a>
                        </td>
                      </tr>
                    @endforeach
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