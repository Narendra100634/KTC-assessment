@extends('layouts.app')
    
@section('content')
<style>
    /* .task-item {
        background: #fff;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ddd;
        margin-bottom: 10px;
    } */

    .drag-handle {
        cursor: all-scroll;
        font-size: 20px;
        color: #6c757d;
    }

    .ui-sortable-placeholder {
        background: #f8f9fa;
        border: 2px dashed #ccc;
        height: 80px;
        visibility: visible !important;
    } 
</style>
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row ">
                <div class="col-lg-6">
                    <h4 class="mb-3 mt-1 header-title">Task & Activities</h4> 
                </div>                           
                <div class="text-end col-lg-6">
                    <a href="{{ route('modulemaster') }}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
                </div>
            </div>  
            <div class="mb-2"><b>Module Name:</b> {{isset($modulename) ? $modulename : ''}}</div>

            @if($tasks->count() > 0)
                <div id="sortable-tasks">
                    @foreach($tasks as $task)
                        <div class="task-item" data-id="{{ $task->id }}">
                            <!-- Task -->
                            <div class="row align-items-center mb-2">
                                <div class="col-md-11">
                                    <strong><span class="col-md-1 drag-handle">☰</span> {{ $loop->iteration }}. {{ $task->name }}</strong>
                                </div>
                            </div>
                            <!-- Activities -->
                            <div class="row ms-3">
                                <div class="col-md-12">
                                    <ul class="list-group sortable-activities" data-task-id="{{ $task->id }}">
                                        @forelse($task->activities as $activity)
                                            <li class="list-group-item activity-item" data-id="{{ $activity->id }}">
                                               <span class="activity-handle me-2">☰</span> {{ $activity->name }}
                                            </li>
                                        @empty
                                            <li class="list-group-item text-muted">
                                                No activities found
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted">
                    No Task & Activity Mapping Found
                </div>
            @endif            
        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>    
        $(function () {
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-center",
                timeOut: 2000
            };  

            $("#sortable-tasks").sortable({
                handle: ".drag-handle",
                placeholder: "ui-sortable-placeholder",
                update: function () {

                    let order = [];

                    $(".task-item").each(function (index) {
                        order.push({
                            id: $(this).data("id"),
                            sequence: index + 1,
                            subcategory_id: "{{ request()->route('id') }}"
                        });
                    });

                    $.ajax({
                        url: "{{ route('tasks.updateOrder') }}",
                        method: "POST",
                        data: {
                            order: order,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            toastr.success('Question order updated successfully!');
                            setTimeout(() => location.reload(), 3000);
                        },
                        error: function () {
                            toastr.error('Failed to update order!');
                        }
                    });
                }
            });

        });

        $(".sortable-activities").sortable({
            handle: ".activity-handle",
            connectWith: ".sortable-activities", // optional: move activities between tasks
            update: function () {

                let taskId = $(this).data("task-id");
                let order = [];

                $(this).find(".activity-item").each(function (index) {
                    order.push({
                        id: $(this).data("id"),
                        task_id: taskId,
                        subcategory_id: "{{ request()->route('id') }}",
                        activity_sequence: index + 1,
                    });
                });

                $.ajax({
                    url: "{{ route('activities.updateOrder') }}",
                    method: "POST",
                    data: {
                        order: order,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function () {
                        toastr.success("Activity order updated successfully!");
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    },
                    error: function () {
                        toastr.error("Failed to update activity order!");
                    }
                });
            }
        });
    </script>
@endsection