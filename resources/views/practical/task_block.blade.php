@if(isset($activityTasks['task']))
    <span class="fs-4"><b>Task Name:</b> {{ $activityTasks['task']->name }}</span>

    <table class="tbl-head mt-2 practical-table">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th>Activity</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activityTasks as $key => $activityTask)
                @if(isset($activityTask->id))
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $activityTask->name }}</td>
                        <td>
                            <div class="action">
                                <div class="form-check form-check-inline form-radio-danger">
                                    <input type="radio" name="activity_status{{ $participantdata->id }}_{{ $activityTasks['task']->taskid }}" id="activity_status{{ $participantdata->id }}{{$activityTasks['task']->taskid}}1" class="form-check-input status_checked_data me-0" value="1" data-task-id="{{ $activityTasks['task']->taskid }}" data-activity-id="{{ $activityTasks['task']->taskid }}"    required>
                                    <label for="activity_status{{ $participantdata->id }}{{$activityTasks['task']->taskid}}1" class="radio-inline form-radio-danger">A</label>
                                </div>
                                <div class="form-check form-check-inline form-radio-danger">
                                    <input type="radio" name="activity_status{{ $participantdata->id }}_{{ $activityTasks['task']->taskid }}" id="activity_status{{ $participantdata->id }}{{$activityTasks['task']->taskid}}0" class="form-check-input status_checked_data me-0" value="0" data-task-id="{{ $activityTasks['task']->taskid }}" data-activity-id="{{ $activityTasks['task']->taskid }}" required>
                                    <label for="activity_status{{ $participantdata->id }}{{$activityTasks['task']->taskid}}0" class="radio-inline form-radio-danger">NYA</label>                                                                                    
                                </div>
                            </div>
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
    
@else
    <p>No more tasks available.</p>
@endif
<button type="button" class="btn btn-danger float-end mr-1 btn-next-task" data-participant-id="{{ $participantdata->id }}" data-current-task-id="{{ $activityTasks['task']->taskid }}">Next</button>
<!-- <button type="button" class="btn btn-danger float-start mr-1 btn-prev" data-prev="{{ $activityTasks['task']->taskid }}">Previous</button> -->
<button type="button" class="btn btn-danger float-start mr-1 btn-prev" data-participant-id="{{ $participantdata->id }}" data-prev="{{ $activityTasks['task']->taskid }}" >Previousgh\]</button>
