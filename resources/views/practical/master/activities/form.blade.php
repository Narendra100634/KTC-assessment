@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0"> {{$activity->exists ? 'Edit' : 'Create' }}</h5>
                    <a href="{{route('activity.index')}}" class="btn btn-dark">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ $activity->exists ? route('activity.update', $activity->id) : route('activity.store') }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        @if($activity->exists)
                            @method('PUT')
                        @endif
                        {{-- <div class="row mb-3">
                            <label for="event_id" class="col-md-4 col-form-label text-md-end">Event</label>
                            <div class="col-md-6">
                                    @php
                                        $getEventId = explode(',',  $activity->event_id); 
                                    @endphp  
                                <select name="event_id[]" id="event_id" class="form-select js-states form-control" required autocomplete="event_id" multiple="multiple">
                                    @foreach($events as $key => $event)
                                        <option value="{{$event->id}}" {{ in_array($event->id, old('event_id', $getEventId ?? [])) ? 'selected' : '' }} >{{$event->title}}</option>                                        
                                    @endforeach
                                </select>
                                @error('event_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> --}}
                        <div class="row mb-3">
                            <label for="task_id" class="col-md-4 col-form-label text-md-end">Category</label>
                            <div class="col-md-6">
                                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required autocomplete="category_id">
                                    <option value="" disabled selected>Select</option>
                                    @foreach($categorys as $key => $category)
                                        <option value="{{$category->id}}" {{ old('category_id', $activity->category_id) == $category->id ? 'selected' : '' }}>{{$category->name}}</option>                                        
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="task_id" class="col-md-4 col-form-label text-md-end">Task</label>
                            <div class="col-md-6">
                                <select name="task_id" id="task_id" class="form-select @error('task_id') is-invalid @enderror" required autocomplete="task_id">
                                    <option value="" disabled selected>Select</option>
                                    @foreach($tasks as $key => $task)
                                        <option value="{{$task->id}}" {{ old('task_id', $activity->task_id) == $task->id ? 'selected' : '' }}>{{$task->name}}</option>                                        
                                    @endforeach
                                </select>
                                @error('task_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">Name</label>
                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $activity->name) }}" required autocomplete="title" autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>                       
                        @if($activity->exists)
                            <div class="row mb-3">
                                <label for="description" class="col-md-4 col-form-label text-md-end">Status</label>
                                <div class="col-md-6">                               
                                    <label class="mt-2"><input type="radio" class="form-checked" name="status" value="1" {{ old('status', $activity->status) === 1 ? 'checked' : '' }}>Active</label>
                                    <label class="mt-2"><input type="radio" class="form-checked" name="status" value="0" {{ old('status', $activity->status) === 0 ? 'checked' : '' }}>Inactive</label>
                                    @error('status')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror                               
                                
                                </div>                            
                            </div>
                        @endif
                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button class="btn btn-dark waves-effect waves-light" type="submit">{{ $activity->exists ? 'Update' : 'Create' }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
