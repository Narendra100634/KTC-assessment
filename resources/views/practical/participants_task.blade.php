@extends('layouts.practical.app')
@section('content') 
<style>   
    .offcanvas-width{
        width:85% !important;
    }
    .ptid{
        font-size:10px;
    }

    .btn-loader {
        width: 16px;
        height: 16px;
        border: 2px solid #fff;
        border-top: 2px solid transparent;
        border-radius: 50%;
        display: inline-block;
        animation: spin 0.8s linear infinite;
        vertical-align: middle;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    button:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }


    /* .spinner {
        width: 30px;
        height: 30px;
        border: 4px solid #ddd;
        border-top: 4px solid #f0303d;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: auto;
        margin-top: 10px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    } */
</style>       
    <div class="page-container1">
        <div class="card">                       
            <div class="row">
                <div class="col-xl-12">                                
                    <div class="row mt-3">
                        <div class="col-md-12 col-sm-12"><strong>Course Name: </strong>{{$eventDetail?$eventDetail->event_title:''}}</div>
                    </div> 
                    <div class="mt-3 row tab-section">
                        {{-- show participants functionality --}}
                        <div class="col-md-1 col-sm-12 tab-name">Participants:</div>
                        <div class="{{ ($participantRemanings->count() != 0 && $checkActivitystart == 0) ? 'col-md-10' : 'col-md-11' }} col-sm-12">
                            <div class="d-flex align-items-center position-relative participants">
                                <button class="btn arrow-paticipate left-btn">
                                    <i class="ri-arrow-left-wide-fill"></i>
                                </button>
                                <div class="nav nav-tabs scrollable-tabs flex-nowrap w-100" id="myTab" role="tablist">                                                                                                 
                                    @if(isset($participantdatas))                                                          
                                        @foreach ($participantdatas as $key => $participantdata)                                                      
                                            <button class="nav-link" id="tab{{ $key + 1 }}-btn" data-bs-toggle="tab" data-bs-target="#tab{{ $key + 1 }}" role="tab" >
                                                {{ $participantdata->participant_name }} 
                                                {!! $participantdata->checksum == false ? '<span onclick="removeId(' . $participantdata->participant_id . ')">x</span>' : '<span onclick="exitParticipants(' . $participantdata->participant_id . ', \'' . addslashes($participantdata->participant_name) . '\')">x</span>' !!} 
                                                <div class="ptid">({{ $participantdata->participant_id }})</div>
                                            </button>
                                        @endforeach
                                    @endif                                                                                                      
                                </div>
                                <button class="btn arrow-paticipate right-btn">
                                    <i class="ri-arrow-right-wide-fill"></i>
                                </button>
                            </div>   
                        </div>
                        {{-- add participants functionality --}}
                        @if($participantRemanings->count() != 0 && $checkActivitystart == 0)                        
                        <div class="col-md-1 right-align">
                            <div class="dropdown">
                                <button type="button" class="btn dropdown-toggle drop-arrow-none mt-1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="add-plus">+</span>Add {{ $participantRemanings->count() }}
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    @foreach($participantRemanings as $key => $remaning)                                                    
                                        <a class="dropdown-item" onclick="AddId({{ $remaning->participant_id }})" contenteditable="false" style="cursor: pointer;">{{$remaning->participant_name}}</a>
                                    @endforeach
                                </div>
                            </div>  
                        </div>
                        @endif 
                    </div>      

                    {{-- show participants activityes --}}     
                    <div class="row">                              
                        <div class="col-md-12 tab-section">                                                                               
                            <div class="tab-content">                                            
                                <div class="tab-content mt-3" id="myTabContent">
                                    @if(isset($participantdatas) && count($participantdatas) > 0)   
                                        @foreach ($participantdatas as $key => $participantdata)  
                                            @php
                                                $second = (int) request()->route('second');
                                            @endphp
                                            <div class="tab-pane fade table-responsive-sm {{ $second}}" id="tab{{ $key+1}}" role="tabpanel">
                                                <!-- Show task name once, above the table -->
                                                @if(isset($activityTasks['task']))
                                                    @if(isset($activityTasks['task']))
                                                        <div class="d-flex justify-content-between">
                                                            <div class="w-70">
                                                                <span class="fs-4"><b>Task Name:</b> {{ $activityTasks['task']->name }}</span>
                                                            </div>
                                                            <div class="w-30">                                                                
                                                                 <a href="{{route('participant.assignedTask', [$eventDetail->event_id, $participantdata->id])}}" class="btn btn-dark task-btn go-to-task-btn btn-sm">Back to task</a>
                                                            </div>
                                                        </div>

                                                    @endif
                                                    <table class="tbl-head mt-2 practical-table mb-5">  
                                                        <thead>
                                                            <tr>
                                                                <th class="w-10">Sr. No.</th>
                                                                <th class="w-75">Activities</th>                                                
                                                                <th class="w-15">Action</th>
                                                            </tr>  
                                                        </thead>
                                                        <tbody>                                                                    
                                                            @foreach($activityTasks as $key => $activityTask)
                                                                @if(isset($activityTask->id)) 
                                                                    <tr>
                                                                        @php
                                                                            $attemptData = App\Models\PracticalAssessmentDetail::where('event_id', $eventDetail->event_id)->where('activity_id', $activityTask->id)->where('participant_id', $participantdata->id)->first();
                                                                        @endphp
                                                                        <td class="w-10">
                                                                            {{ $loop->iteration }}.
                                                                            <span class="d-none" id="activity_id">{{ $activityTask->id }}</span>                                                                                   
                                                                            <span class="d-none" id="category_id">{{ $activityTask->category_id }}</span>                                                                                   
                                                                            <span class="d-none" id="task_id">{{ $activityTask->task_id }}</span>
                                                                        </td>                                                                                                                                                                    
                                                                        <td class="w-75">
                                                                            {{$activityTask->name }}
                                                                        </td>
                                                                        <td class="w-15">
                                                                            <div class="action">
                                                                                <div class="form-check form-check-inline form-radio-danger">
                                                                                    <input type="radio" name="activity_status{{ $participantdata->id }}_{{ $activityTask->id }}" id="activity_status{{ $participantdata->id }}{{$activityTask->id}}1" class="form-check-input status_checked_data me-0" value="1" data-task-id="{{ $activityTask->task_id }}" data-activity-id="{{ $activityTask->id }}" {{ ($attemptData->re_status1 !== null && $attemptData->re_status1 == 1) ? 'checked' : '' }} {{ (($attemptData->avidance1 !== null && $attemptData->avidance2 !== null && $attemptData->avidance3 !== null) ||( $attemptData->re_status1 == 1)) ? 'disabled' : '' }}  required>
                                                                                    <label for="activity_status{{ $participantdata->id }}{{$activityTask->id}}1" class="radio-inline form-radio-danger">A</label>
                                                                                </div>
                                                                                <div class="form-check form-check-inline form-radio-danger">
                                                                                    <input type="radio" name="activity_status{{ $participantdata->id }}_{{ $activityTask->id }}" id="activity_status{{ $participantdata->id }}{{$activityTask->id}}0" class="form-check-input status_checked_data me-0" value="0" data-task-id="{{ $activityTask->task_id }}" data-activity-id="{{ $activityTask->id }}"  {{ ($attemptData->re_status1 !== null && $attemptData->re_status1 == 0) ? 'checked' : '' }} {{ (($attemptData->avidance1 !== null && $attemptData->avidance2 !== null && $attemptData->avidance3 !== null) || ($attemptData->re_status1 == 1)) ? 'disabled' : '' }} required>
                                                                                    <label for="activity_status{{ $participantdata->id }}{{$activityTask->id}}0" class="radio-inline form-radio-danger">NYA</label>                                                                                    
                                                                                </div>                                                                                
                                                                                
                                                                                <span class="arrow-paticipate" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight{{ $participantdata->id }}_{{ $activityTask->id }} " aria-controls="offcanvasRight"><i class="ri-arrow-up-circle-line"></i></span>

                                                                                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight{{ $participantdata->id }}_{{ $activityTask->id }}" aria-labelledby="offcanvasRightLabel">
                                                                                    <div class="offcanvas-header">
                                                                                        <h5 id="offcanvasRightLabel">Upload Assessment photo</h5>
                                                                                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                                                                    </div>
                                                                                    <div class="offcanvas-body">
                                                                                        @if(($attemptData->avidance1 == null || $attemptData->avidance2 == null || $attemptData->avidance3 == null) && $attemptData->re_status1 == 0)
                                                                                            <div class="form-group form-check-inline d-none" id="file_name{{ $participantdata->id }}{{$activityTask->id}}">                                                                                    
                                                                                                <label for="files_{{ $participantdata->id }}_{{ $activityTask->id }}" class="form-label">This photo showcases the practical demonstration</label>
                                                                                                <input type="file" class="form-control" id="files_{{ $participantdata->id }}_{{ $activityTask->id }}" name="files" accept=".jfif,.jpg,.jpeg,.png,.gif">
                                                                                                <img id="preview_{{ $participantdata->id }}_{{ $activityTask->id }}" src="#" alt="Image Preview" style="display: none; max-width: 100%; margin-top: 10px;" />
                                                                                            </div> 
                                                                                        @endif       
                                                                                        <div class="zoom-container">                                                                                  
                                                                                            <div class="row zoom-area">                                                                                            
                                                                                                @if($attemptData->avidance1 != null)                                                                                                
                                                                                                    <div class="mt-2 col-md-6"> 
                                                                                                        <span>Attempt 1</span>                                                                                                       
                                                                                                        <img src="{{ asset('uploads/'.$attemptData->avidance1) }}" class="w-100 small" alt="">                                                                                
                                                                                                    </div>
                                                                                                    <div class="col-md-6">
                                                                                                        <div class="zoom-preview"></div>
                                                                                                    </div>                                                                                                
                                                                                                @endif
                                                                                            </div> 
                                                                                            <div class="row zoom-area">    
                                                                                                @if ($attemptData->avidance2 != null)                                                                                               
                                                                                                    <div class="mt-2 col-md-6"> 
                                                                                                        <span>Attempt 2</span>
                                                                                                        <img src="{{ asset('uploads/'.$attemptData->avidance2) }}" class="w-100 small" alt="">                                                                                                         
                                                                                                    </div>
                                                                                                    <div class="col-md-6">
                                                                                                        <div class="zoom-preview"></div>
                                                                                                    </div>                                                                                            
                                                                                                @endif     
                                                                                            </div> 
                                                                                            <div class="row zoom-area">
                                                                                                @if ($attemptData->avidance3 != null)                                                                                               
                                                                                                    <div class="mt-2 col-md-6">
                                                                                                        <span>Attempt 3</span>                                                                                                       
                                                                                                        <img src="{{ asset('uploads/'.$attemptData->avidance3) }}" class="w-100 small" alt="">
                                                                                                    </div>
                                                                                                    <div class="col-md-6">
                                                                                                        <div class="zoom-preview"></div>
                                                                                                    </div>                                                                                                
                                                                                                @endif
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>                                                                               
                                                                    </tr>  
                                                                @endif                                                                      
                                                            @endforeach  
                                                        </tbody>
                                                    </table>
                                                    <!-- botton save, next, previous -->
                                                    <div class="w" style="position:fixed; background:#f7f7f7; bottom:0px; left:0px; width: 100%; padding: 10px 10px 0px 25px;">
                                                        @php $lastTaskId = !empty($taskIds) ? end($taskIds) : null; @endphp
                                                        
                                                        @if($activityTasks['task']->taskid != $lastTaskId)
                                                        <button class="btn btn-danger float-end mr-1 btn-next-task mb-2" onclick="getNextTask({{ $eventDetail->event_id }}, {{ $activityTasks['task']->taskid }}, 'next')">Next</button>
                                                        @endif
                                                        @if(!empty($taskIds) && $activityTasks['task']->taskid != $taskIds[0])
                                                        <button class="btn btn-danger float-start mr-1 btn-prev mb-2" onclick="getNextTask({{ $eventDetail->event_id }}, {{ $activityTasks['task']->taskid }}, 'prev')">Previous</button>
                                                        @endif
                                                        <button class="btn btn-danger saveActivity float-end mr-1 mb-2" id="saveBtn-{{$participantdata->id}}" type="submit" onclick="getSelectedRadioValue({{$participantdata->id}})"><span class="btn-text">Save</span><span class="btn-loader" style="display: none;">⏳</span></button>                                    
                                                    </div>                                                                                                
                                                @else
                                                    
                                                    {{-- <span>Camera Feature:</span> --}}
                                                    @if($participantdata->image != null)
                                                        <div class="text-center">
                                                            <img src="{{ $participantdata->image }}" alt="Participant Photo" style="height:240px; width:320px; border-radius: 10px;"  />
                                                        </div>
                                                    @else  
                                                        <div class="text-center">
                                                            <video id="video_{{ $participantdata->id }}" autoplay class="profile-img" style="height:240px; width:320px;"></video>
                                                            <img id="photo_{{ $participantdata->id }}" alt="Captured Image" style="width: 320px; height: 240px; margin-right:auto !important; margin-left: auto !important; display:none" />
                                                            <input type="hidden" id="photo_data_{{ $participantdata->id }}">
                                                            <canvas id="canvas_{{ $participantdata->id }}" style="display:none;"></canvas>
                                                        </div>
                                                    @endif
                                                    <div class="row text-center">
                                                        <div class="col-md-12">                                                                      
                                                            <button class="btn btn-danger mr-1 {{($participantdata->image != null) ? 'disabled mt-2': ''}}" type="button" onclick="capturePhoto({{ $participantdata->id }})">Capture</button>
                                                            <button class="btn btn-dark mr-1 uplphoto {{($participantdata->image != null) ? 'disabled mt-2': ''}}" type="button" onclick="uploadPhoto({{ $participantdata->id }})">Upload</button>
                                                        </div>
                                                    </div>                                                
                                                @endif
                                            </div>                                                        
                                        @endforeach
                                    @else                                                   
                                        <p class="text-center">No data found.</p>
                                    @endif   
                                </div>                                             
                            </div>        
                        </div>                                        
                    </div>
                </div>   
            </div>                                                  
        </div>       
    </div>            
    <!-- Reason modal -->
    <div id="reasonModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
        background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
        <div style="background:white; padding:20px; width:400px; border-radius:5px; position:relative;">
            <h3>Exit Participant: <span id="participantName"></span></h3>
            <textarea id="reasonText" rows="4" placeholder="Enter reason here..." style="width:100%;"></textarea>
            <!-- <br><br> -->
            <div class="row">
                <div class="col-md-6">
                     <button id="reasonSubmit" onclick="submitReason()">
                        <span class="btn-text">Submit</span>
                        <span class="btn-loader" style="display:none;"></span>
                    </button>
                    <button onclick="closeReasonPopup()">Cancel</button>
                </div>
                <div class="col-md-6">
                    <!-- Loader -->
                    <!-- <span id="loaderPopUp" style="display:none; text-align:center; margin-top:15px;">
                        <div class="spinner"></div>
                    </span> -->
                    <!-- <div id="loaderPopUp" style="display:none; text-align:center; margin-top:15px;">
                        <div class="spinner"></div>
                        <p style="margin-top:5px;">Processing...</p>
                    </div> -->
                </div>
            </div>
           
           
            
        </div>
    </div>
@endsection
   
@section('scripts')
    <script>
        /*Set global toastr options (you can do this once)*/
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-center", 
            "timeOut": "3000", // 3 seconds
        };
        
        /* Retain active tab on page reload */
        $(document).on('shown.bs.tab', '#myTab button[data-bs-toggle="tab"]', function (e) {
            let target = $(e.target).attr('data-bs-target'); // e.g. #tab2
            localStorage.setItem('activeTab', target);
        });

        $(document).ready(function () {
            let activeTab = localStorage.getItem('activeTab');
            let tabTrigger;
            if (activeTab) {
                tabTrigger = document.querySelector(
                    '#myTab button[data-bs-target="' + activeTab + '"]'
                );
            }
            if (!tabTrigger) {
                tabTrigger = document.querySelector('#myTab button:first-child');
            }
            if (tabTrigger) {
                new bootstrap.Tab(tabTrigger).show();
            }
        });

        /* nav bar functionality for add/remove participants with scroll bar*/
        document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelector('.scrollable-tabs');
        const btnLeft = document.querySelector('.left-btn');
        const btnRight = document.querySelector('.right-btn');
        
        // Arrow click scroll
        btnLeft.addEventListener('click', () => {
            tabs.scrollBy({ left: -150, behavior: 'smooth' });
        });

        btnRight.addEventListener('click', () => {
            tabs.scrollBy({ left: 150, behavior: 'smooth' });
        });
        
        // Drag to scroll
        let isDown = false, startX, scrollLeft;
        tabs.addEventListener('mousedown', e => {
            isDown = true;
            startX = e.pageX - tabs.offsetLeft;
            scrollLeft = tabs.scrollLeft;
        });
        tabs.addEventListener('mouseleave', () => isDown = false);
        tabs.addEventListener('mouseup', () => isDown = false);
        tabs.addEventListener('mousemove', e => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - tabs.offsetLeft;
            const walk = (x - startX) * 1.5;
            tabs.scrollLeft = scrollLeft - walk;
        });
        
        /*Auto-scroll active tab into view*/
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('shown.bs.tab', e => {
            const tabRect = e.target.getBoundingClientRect();
            const containerRect = tabs.getBoundingClientRect();
            if (tabRect.left < containerRect.left || tabRect.right > containerRect.right) {
                tabs.scrollBy({
                left: tabRect.left - containerRect.left - 20,
                behavior: 'smooth'
                });
            }
            });
        });
        });

        /* remove participants from scroller nav bar */
        function removeId(id) {
            Swal.fire({
                title: 'Are you sure?',
                // text: 'This item will be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f0303d',
                cancelButtonColor: '#313a46',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {                       
                    $.ajax({
                        url: 'https://trainingassessment.karamportals.com/removeParticipant/'+ id, // Adjust route as needed
                        type: 'GET',
                        data: {
                            _token: '{{ csrf_token() }}' // CSRF token required by Laravel
                        },
                        success: function(response) {
                            if(response.message == 'Deleted'){
                                location.reload();
                            }
                        },
                        // error: function (xhr) {
                        //     Swal.fire(
                        //         'Error!',
                        //         xhr.responseJSON?.message || 'Something went wrong.',
                        //         'error'
                        //     );
                        // }
                    });
                }
            });
        };

        /* add participants from dropdown */
        function AddId(id) {            
            $.ajax({
                url: 'https://trainingassessment.karamportals.com/addParticipant/'+ id, 
                type: 'GET',
                data: {
                    _token: '{{ csrf_token() }}' 
                },
                success: function(response) {
                    if(response.message == 'Added'){                            
                        toastr.success('Participant pulled successfully!'); 
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    }else{
                        toastr.error('Insert failed. Try again.');
                    }
                }
            });
        }            
        
        /* Save Activity Data*/
        /*function getSelectedRadioValue(participantId) {

            const selectedStatuses = [];
            const formData = new FormData();
            $(`input[type=radio][name^=activity_status${participantId}_]:checked`).each(function () {
                const $this = $(this);
                const status = $this.val();

                const activityId = $this.data('activity-id');

                // Get the corresponding file input
                const $fileInput = $(`#files_${participantId}_${activityId}`);

                // Check: if status is 0 AND file is not uploaded
                if (status == 0 && (!$fileInput.length || $fileInput[0].files.length === 0)) {
                    toastr.warning('Please upload a file for activities with status NYA.');
                    return false; // stop the loop
                }


                // const taskId = $this.data('task-id');
                const taskId = $('#task_id').text();               
                selectedStatuses.push({
                    participant_id: participantId,
                    task_id: taskId,
                    activity_id: activityId,
                    status: status
                });
                // const $fileInput = $(`#file_name${participantId}${activityId} input[type="file"]`);
                if ($fileInput.length && $fileInput[0].files.length > 0) {
                    const file = $fileInput[0].files[0]; // Only the first file
                    formData.append(`files[${activityId}]`, file);
                }
            });
            formData.append('activities', JSON.stringify(selectedStatuses));
            const path = window.location.pathname;
            // const event_id = path.split('/').pop();
            let segments = path.split('/');
            let event_id = segments[2]; // index 2 is "14514"

            var $btn = $('#saveBtn-' + participantId);
            var $loader = $btn.find('.btn-loader');
            var $text = $btn.find('.btn-text');
            $btn.prop('disabled', true);
            $loader.show();
            $text.hide();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('storeActivities', '') }}/"+event_id,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('.saveActivity').html('<i class="fa fa-spinner fa-spin me-1"></i>Save');
                },
                success: function (response) {                        
                    if(response.message == 'Activities and files saved successfully.'){                            
                        toastr.success(response.message); 
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    }else{
                        toastr.error('Insert failed. Try again.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error:", error);
                    console.log(xhr.responseText);
                }
            });
        }*/

        function getSelectedRadioValue(participantId) {

            const selectedStatuses = [];
            const formData = new FormData();
            let hasValidationError = false;
            const $enabledRadios = $(
                `input[type=radio][name^=activity_status${participantId}_]:not(:disabled)`
            );
            if ($enabledRadios.length > 0 && $enabledRadios.filter(':checked').length === 0) {
                toastr.warning('Please select a status for all activities.');
                return; 
            }
            $enabledRadios.filter(':checked').each(function () {
                const $this = $(this);
                const status = $this.val();
                const activityId = $this.data('activity-id');
                const $fileInput = $(`#files_${participantId}_${activityId}`);
                if (
                    status == 0 &&
                    $fileInput.length &&
                    !$fileInput.prop('disabled') &&
                    $fileInput[0].files.length === 0
                ) {
                    toastr.warning('Please upload a file for activities with status NYA.');
                    hasValidationError = true;
                    return false; 
                }
                const taskId = $('#task_id').text();
                selectedStatuses.push({
                    participant_id: participantId,
                    task_id: taskId,
                    activity_id: activityId,
                    status: status
                });
                if ($fileInput.length && $fileInput[0].files.length > 0) {
                    formData.append(`files[${activityId}]`, $fileInput[0].files[0]);
                }
            });
            if (hasValidationError) {
                return;
            }
            formData.append('activities', JSON.stringify(selectedStatuses));
            const path = window.location.pathname;
            let segments = path.split('/');
            let event_id = segments[2];
            var $btn = $('#saveBtn-' + participantId);
            var $loader = $btn.find('.btn-loader');
            var $text = $btn.find('.btn-text');
            $btn.prop('disabled', true);
            $loader.show();
            $text.hide();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('storeActivities', '') }}/" + event_id,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('.saveActivity').html('<i class="fa fa-spinner fa-spin me-1"></i>Save');
                },
                success: function (response) {
                    if (response.message === 'Activities and files saved successfully.') {
                        toastr.success(response.message);
                        setTimeout(() => location.reload(), 3000);
                    } else {
                        toastr.error('Insert failed. Try again.');
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                }
            });
        }

        /* hide and show input type file functionality*/
        $(document).ready(function () {
            $('.offcanvas').on('shown.bs.offcanvas', function () {
                const offcanvasId = $(this).attr('id');
                const match = offcanvasId.match(/offcanvasRight(\d+)_([\d]+)/);
                if (match) {
                    const participantId = match[1];
                    const activityTaskId = match[2];                      
                    const fileInputContainerId = `#file_name${participantId}${activityTaskId}`;
                    
                    const fileInputId = `#files_${participantId}_${activityTaskId}`;
                    const previewImgId = `#preview_${participantId}_${activityTaskId}`;
                    $(fileInputContainerId).removeClass('d-none');
                    $(fileInputId).off('change').on('change', function (event) {
                        const file = event.target.files[0];
                        if (file && file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function (e) {
                                $(previewImgId).attr('src', e.target.result).show();
                            };
                            reader.readAsDataURL(file);
                        } else {
                            $(previewImgId).hide();
                        }
                    });
                }
            });
        });

        /* capture image using camra functionality*/            
        function capturePhoto(participantId) {
            const video = document.getElementById(`video_${participantId}`);
            const canvas = document.getElementById(`canvas_${participantId}`);
            const photo = document.getElementById(`photo_${participantId}`);
            const photoData = document.getElementById(`photo_data_${participantId}`);

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);

            const imageData = canvas.toDataURL('image/png');            
            photo.src = imageData;
            photo.style.display = 'block';
            photoData.value = imageData;
            video.style.display = 'none';

        }

        async function startCamera(participantId) {
            const video = document.getElementById(`video_${participantId}`);
            try {
                const constraints = {
                    video: {
                        facingMode: { exact: "environment" } // Request back camera
                    },
                    audio: false
                };
                const stream = await navigator.mediaDevices.getUserMedia(constraints);
                video.srcObject = stream;
            } catch (err) {
                console.warn("Back camera not available or access denied. Trying default camera...", err);
                try {
                    const fallbackStream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                        audio: false
                    });
                    video.srcObject = fallbackStream;
                } catch (fallbackErr) {
                    console.error("Camera access denied or not available.", fallbackErr);
                }
            }
        }

        /* upload participant images using camra*/   
        function uploadPhoto(participantId) {
            const imageData = document.getElementById(`photo_data_${participantId}`).value;
            if (!imageData) {
                alert('Please capture a photo first.');
                return;
            }
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: 'https://trainingassessment.karamportals.com/participants_photo',
                method: 'POST',
                data: {
                    image: imageData,// Base64 string
                    participant_id: participantId
                },
                beforeSend: function() {
                    $('.uplphoto').html('<i class="fa fa-spinner fa-spin me-1"></i>Upload');
                },
                success: function (res) {
                    if (res.status === 200) {
                        toastr.success(res.message);
                        setTimeout(function () {
                            location.reload();
                        }, 2000);
                    } else {
                        toastr.error('Insert failed. Try again.');
                    }
                },
                error: function (err) {
                    alert('Upload failed.');
                    console.error(err);
                }
            });
        }

        /* onload add eventlistner as per participants*/   
        document.addEventListener("DOMContentLoaded", function() {
            @foreach ($participantdatas as $participantdata)
                @if(!isset($activityTasks) || count($activityTasks) == 0)
                    startCamera({{ $participantdata->id }});
                @endif
            @endforeach
        });         

        $(document).ready(function () {
            $(".zoom-area").each(function () {
                var $zoomArea = $(this);
                var $small = $zoomArea.find(".small");
                var $zoomPreview = $zoomArea.find(".zoom-preview");

                let sub_width = 0;
                let sub_height = 0;

                // Set background image for preview
                $zoomPreview.css("background-image", "url('" + $small.attr("src") + "')");

                function zoom(e, isTouch) {
                    var offset = $zoomArea.offset();
                    var x = isTouch ? e.originalEvent.touches[0].pageX : e.pageX;
                    var y = isTouch ? e.originalEvent.touches[0].pageY : e.pageY;

                    var mx = x - offset.left;
                    var my = y - offset.top;

                    if (mx >= 0 && my >= 0 && mx <= $zoomArea.width() && my <= $zoomArea.height()) {
                        $zoomPreview.show();
                    } else {
                        $zoomPreview.hide();
                    }

                    if ($zoomPreview.is(":visible")) {
                        var rx = mx / $small.width();
                        var ry = my / $small.height();

                        var bgX = -1 * Math.round(rx * sub_width - $zoomPreview.width() / 2);
                        var bgY = -1 * Math.round(ry * sub_height - $zoomPreview.height() / 2);

                        $zoomPreview.css("background-position", bgX + "px " + bgY + "px");
                    }
                }

                function initImageSize() {
                    if (!sub_width && !sub_height) {
                        var image = new Image();
                        image.onload = function () {
                            sub_width = this.width;
                            sub_height = this.height;
                            $zoomPreview.css("background-size", sub_width + "px " + sub_height + "px");
                        };
                        image.src = $small.attr("src");
                    }
                }

                // Mouse support
                $zoomArea.on("mouseenter", function () {
                    initImageSize();
                });

                $zoomArea.on("mousemove", function (e) {
                    zoom(e, false);
                });

                $zoomArea.on("mouseleave", function () {
                    $zoomPreview.hide();
                });

                // Touch support
                $zoomArea.on("touchstart", function (e) {
                    initImageSize();
                    zoom(e, true);
                });

                $zoomArea.on("touchmove", function (e) {
                    zoom(e, true);
                    e.preventDefault();
                });

                $zoomArea.on("touchend", function () {
                    $zoomPreview.hide();
                });
            });
        });


        let currentTaskIndex = 0; // index of current task in the activityTasks array (should be dynamically set)
        let participantId = '{{ isset($participantdata) ? $participantdata->id : 'null' }}'; // assuming participant ID is available

        // Event listener for NEXT
        $('.btn-next').on('click', function (e) {
            e.preventDefault();
            currentTaskIndex++;
            fetchTask(currentTaskIndex);
        });

        // Event listener for PREVIOUS
        $('.btn-prev').on('click', function (e) {
            e.preventDefault();
            if (currentTaskIndex > 0) {
                currentTaskIndex--;
                fetchTask(currentTaskIndex);
            }
        });
      
   
        function getNextTask(eventId, taskId,direction) {              
            const baseUrl = "https://trainingassessment.karamportals.com/participants_task";
            const targetUrl = `${baseUrl}/${eventId}/${taskId}/${direction}`;
            window.location.href = targetUrl;         
        }          

        $(document).on('show.bs.offcanvas', function (e) {
            let oc = $(e.target);            
            if (window.innerWidth < 768) {
                oc.addClass('offcanvas-width');  // mobile
            } else {
                oc.addClass('offcanvas-end');     // desktop/right
            }
        }); 
        
        let selectedParticipantId = null;

        function exitParticipants(participantId, participantName) {
            selectedParticipantId = participantId;
            document.getElementById('participantName').innerText = participantName;
            document.getElementById('reasonText').value = '';
            document.getElementById('reasonModal').style.display = 'flex';
        }

        function closeReasonPopup() {
            document.getElementById('reasonModal').style.display = 'none';
        }

        function toggleButtonLoader(show) {
            const btn = document.getElementById('reasonSubmit');
            btn.disabled = show;
            // btn.querySelector('.btn-text').style.display = show ? 'none' : 'inline';
            btn.querySelector('.btn-loader').style.display = show ? 'inline-block' : 'none';
        }

        function submitReason() {
            const reason = document.getElementById('reasonText').value.trim();

            if (!reason) {
                toastr.warning('Please enter a reason');
                return;
            }

            // Show loader and disable submit button
            // document.getElementById('loaderPopUp').style.display = 'block';
            // document.getElementById('reasonSubmit').disabled = true;
             toggleButtonLoader(true);
            
            let url = window.location.href;
            let parts = url.split('/');
            let event_id = parts[4];
            const participantId = selectedParticipantId;

            fetch(`/participant_exit/${event_id}/${participantId}`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')},
                body: JSON.stringify({
                    reason: reason
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    toastr.success(data.message || 'Participant exited successfully');
                    closeReasonPopup();
                    location.reload();
                } else {
                    toastr.error(data.message || 'Action failed');
                }
            })
            .catch(() => {
                toastr.error('Something went wrong. Please try again.');
            })
            .finally(() => {
                toggleButtonLoader(false);
                // // Hide loader and enable submit button
                // document.getElementById('loaderPopUp').style.display = 'none';
                // document.getElementById('submitBtn').disabled = false;
            });
        }       
    </script>
@endsection
