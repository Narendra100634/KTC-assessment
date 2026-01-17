@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0"> {{$task->exists ? 'Edit' : 'Create' }}</h5>
                    <a href="{{route('task.index')}}" class="btn btn-dark">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ $task->exists ? route('task.update', $task->id) : route('task.store') }}" method="POST">
                        @csrf
                        @if($task->exists)
                            @method('PUT')
                        @endif
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">Name</label>
                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $task->name) }}" required autocomplete="title" autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        @if($task->exists)
                            <div class="row mb-3">
                                <label for="description" class="col-md-4 col-form-label text-md-end">Status</label>
                                <div class="col-md-6">                               
                                    <label class="mt-2"><input type="radio" class="form-checked" name="status" value="1" {{ old('status', $task->status) === 1 ? 'checked' : '' }}>Active</label>
                                    <label class="mt-2"><input type="radio" class="form-checked" name="status" value="0" {{ old('status', $task->status) === 0 ? 'checked' : '' }}>Inactive</label>
                                    @error('status')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror                               
                                
                                </div>                            
                            </div>
                        @endif
                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button class="btn btn-dark waves-effect waves-light" type="submit">{{ $task->exists ? 'Update' : 'Create' }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
