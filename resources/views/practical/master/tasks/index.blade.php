@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">                    
                    <h5 class="mb-0">Manage Tasks</h5>
                    <a href="{{route('task.create')}}" class="btn btn-dark">Add</a>
                </div>
                <div class="card-body">
                    <table id="responsive-datatable" class="table table-bordered table-bordered dt-responsive wrap">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Activity Count</th>                                
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($tasks))  
                                @foreach ($tasks as $task)   
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{$task->name ? $task->name :''}}</td>                                        
                                        <td>
                                            <a href="{{route('activity.filter',$task->id)}}" class="link-info text-decoration-underline link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
                                                {{$task->activities ? count($task->activities) :''}}
                                            </a>
                                        </td>                                        
                                        <td><span class="badge me-1 {{($task->status== 1)? 'bg-success' : 'bg-danger' }} ">{{($task->status== 1)? 'Active' : 'InActive' }}</span></td>                        
                                        <td><a href="{{route('task.edit',$task->id)}}" class=""><i class='fas fa-edit'></i></a></td>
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
