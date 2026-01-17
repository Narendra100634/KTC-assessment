@extends('layouts.practical.app')
@section('content')      
    <div class="page-container1">
        <div class="card">                       
            <div class="row">
                <div class="col-xl-12">   
                    <div class="row mt-3">
                        <div class="col-md-9">
                            <span><b>Module Name:</b> {{isset($eventDetail) ? $eventDetail->event_title : ''}}</span>   
                        </div>
                        <div class="col-md-3">
                            <span><b>Participant Name:</b> {{isset($participantData) ? $participantData->participant_name : ''}}</span>   
                        </div>
                    </div>                             
                                                         
                    <div class="row mt-3">     
                        <table class="tbl-head mt-2 practical-table">  
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Task Name</th>     
                                    <th>Status</th>     
                                    <th>Action</th>
                                </tr>  
                            </thead>
                            <tbody>                                                                   
                                @foreach($tasks as $task)  
                                    <tr>                                           
                                        <td>{{ $loop->iteration }}</td>                                                                                                                                                                    
                                        <td>
                                            {{$task->name ? $task->name : '' }}
                                        </td>     
                                        <td> <span class="badge {{ match($task->status) { 'done' => 'bg-success','Not Started' => 'bg-secondary','pending' => 'bg-danger',default => 'bg-secondary' } }}">{{$task->status ? ucfirst($task->status) :''}} </span></td>
                                        <td>
                                            <a href="{{ route('participants_task', [$event_id, $task->id]) }}" class="text-dark"><i class="fs-3 ri-arrow-right-circle-line"></i></a>                                           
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
@endsection