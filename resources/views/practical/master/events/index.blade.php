@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">                    
                    <h5 class="mb-0">Index</h5>
                    <a href="{{route('event.create')}}" class="btn btn-primary btn-sm">Add</a>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($events))  
                                @foreach ($events as $event)   
                                    <tr>
                                        <td>{{$event->title ? $event->title :''}}</td>
                                        <td>{{$event->description ? $event->description :''}}</td>
                                        <td>{{($event->status== 1) ? 'Active' : 'Inactive'}}</td>
                                        <td><a href="{{route('event.edit',$event->id)}}" class="btn btn-primary btn-sm"><i class='fas fa-pen'></i></a></td>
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
