@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">                    
                    <h5 class="mb-0">Manage Activity</h5>
                    <a href="{{route('activity.create')}}" class="btn btn-dark">Add</a>
                </div>
                <div class="card-body">
                    <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive wrap" >
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Category</th>
                                <th>Task Name</th>
                                <th>Activity Name</th>
                                <th>Module Count</th>     
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($activities))  
                                @foreach ($activities as $activity)   
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{$activity->category_name ? $activity->category_name :''}}</td>
                                        <td>{{$activity->task ? $activity->task->name :''}}</td>
                                        <td>{{$activity->name ? $activity->name :''}}</td>
                                        @php                    
                                            $count = \DB::table('activitymodules')->where('activity_id', $activity->id)->count();                      
                                        @endphp  
                                        <td>
                                            @if ($count > 0)    
                                                ({{ $count ? $count  : '' }}) <a class="link-info text-decoration-underline link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="{{ route('moduleMapingEdit',$activity->id) }}" title="Edit">
                                                Edit
                                                </a>              
                                            @else
                                                (0) <a class="link-info text-decoration-underline link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="{{ route('modulemaping',$activity->id) }}" title="Add Module mapping">
                                                Add
                                                </a>
                                            @endif
                                        </td>
                            
                                        <td><span class="badge me-1 {{($activity->status== 1)? 'bg-success' : 'bg-danger' }} ">{{($activity->status== 1)? 'Active' : 'InActive' }}</span></td>                        
                                        <td><a href="{{route('activity.edit',$activity->id)}}" class=""><i class='fas fa-edit'></i></a></td>
                                    </tr>
                                @endforeach 
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
