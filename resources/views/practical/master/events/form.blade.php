@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0"> {{$event->exists ? 'Edit' : 'Create' }}</h5>
                    <a href="{{route('event.index')}}" class="btn btn-primary btn-sm">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ $event->exists ? route('event.update', $event->id) : route('event.store') }}" method="POST">
                        @csrf
                        @if($event->exists)
                            @method('PUT')
                        @endif
                        <div class="row mb-3">
                            <label for="title" class="col-md-4 col-form-label text-md-end">Title</label>
                            <div class="col-md-6">
                                <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $event->title) }}" required autocomplete="title" autofocus>
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="description" class="col-md-4 col-form-label text-md-end">Description</label>
                            <div class="col-md-6">
                                <input id="description" type="text" class="form-control @error('description') is-invalid @enderror" name="description" value="{{ old('description', $event->description) }}" required>

                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        @if($event->exists)
                            <div class="row mb-3">
                                <label for="description" class="col-md-4 col-form-label text-md-end">Status</label>
                                <div class="col-md-6">                               
                                    <label class="mt-2"><input type="radio" class="form-checked" name="status" value="1" {{ old('status', $event->status) === 1 ? 'checked' : '' }}>Active</label>
                                    <label class="mt-2"><input type="radio" class="form-checked" name="status" value="0" {{ old('status', $event->status) === 0 ? 'checked' : '' }}>Inactive</label>
                                    @error('status')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror                               
                                
                                </div>                            
                            </div>
                        @endif
                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button class="btn btn-primary" type="submit">{{ $event->exists ? 'Update' : 'Create' }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
