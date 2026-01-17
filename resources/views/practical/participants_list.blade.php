      
@extends('layouts.practical.app')
@section('content')    
    <div class="page-container">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">                              
                    <div class="card-body">
                        <h2>Participant List</h2> 
                        <p>{{isset($eventDetail) ? $eventDetail->event_title : ''}}</p>  
                        @if (session('error'))
                            <div id="flash-error" class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        <form action="{{ route('bookParticipant', $participants[0]->event_id) }}" method="post">
                            @csrf
                            <div class="card">  
                                {{---@foreach ($participants as $arrayData )
                                    <div class="form-check form-checkbox-danger border-list pb-1">
                                        <input type="checkbox" name="participant[]" value="{{$arrayData->participant_id}}" class="form-check-input" id="participant{{$arrayData->participant_id}}" {{($arrayData->trainer_id != null && $arrayData->trainer_id != Auth::user()->id ) ? 'disabled' : '' }}  {{ ($arrayData->trainer_id == Auth::user()->id)?'checked':''}} {{ ($arrayData->image != NULL) ? 'disabled' : '' }} {{($arrayData->participant_reason != NULL) ? 'disabled' : ''}}>
                                        <span>{{$arrayData['participant_name']}}</span>                                        
                                        <span class="float-end participant-status" style="display: none;">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="participant_status[{{ $arrayData->participant_id }}]" id="participant_status_present{{ $arrayData->participant_id }}" value="present" checked>
                                                <label class="form-check-label" for="participant_status_present{{ $arrayData->participant_id }}">Present</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="participant_status[{{ $arrayData->participant_id }}]" id="participant_status_absent{{ $arrayData->participant_id }}" value="absent">
                                                <label class="form-check-label" for="participant_status_absent{{ $arrayData->participant_id }}">Absent</label>
                                            </div>
                                        </span>
                                        @if ($arrayData->image != NULL)
                                            <span class="float-end text-success"> <i class="ri-checkbox-circle-line"></i></span>
                                        @endif
                                        @if ($arrayData->participant_reason != NULL)
                                            <span class="float-end text-danger">Partially attended</span>
                                        @endif
                                    </div>
                                @endforeach ----}}

                                @foreach ($participants as $arrayData)
                                    <div class="form-check form-checkbox-danger border-list pb-1" id="participant-row-{{ $arrayData->participant_id }}">
                                        <input type="checkbox" name="participant[]" value="{{ $arrayData->participant_id }}"  class="form-check-input participant-checkbox" id="participant{{ $arrayData->participant_id }}" {{($arrayData->trainer_id != null && $arrayData->trainer_id != Auth::user()->id ) ? 'disabled' : '' }}  {{ ($arrayData->trainer_id == Auth::user()->id)?'checked':''}}  {{ ($arrayData->image != NULL) ? 'disabled' : '' }} {{($arrayData->participant_reason != NULL) ? 'disabled' : '' }} {{($arrayData->participant_status === 'absent' || $arrayData->participant_status === 'partially attended') ? 'disabled' : '' }}>
                                        <span>{{ $arrayData['participant_name'] }}</span>
                                        <span class="float-end participant-status" style="display: none;">
                                            @if($arrayData->participant_status != "partially attended" && $arrayData->participant_status != "absent" && $arrayData->image == NULL)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="participant_status[{{ $arrayData->participant_id }}]" id="participant_status_present{{ $arrayData->participant_id }}" value="present" {{($arrayData->participant_status === 'absent') ? 'disabled' : '' }} {{($arrayData->participant_status === 'present') ? 'checked' : '' }} checked>
                                                <label class="form-check-label" for="participant_status_present{{ $arrayData->participant_id }}">Present</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="participant_status[{{ $arrayData->participant_id }}]" id="participant_status_absent{{ $arrayData->participant_id }}" value="absent" {{($arrayData->participant_status === 'absent') ? 'disabled' : '' }} {{($arrayData->participant_status === 'absent') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="participant_status_absent{{ $arrayData->participant_id }}">Absent</label>
                                            </div>
                                            @endif
                                        </span>
                                        @if ($arrayData->participant_status === "absent")
                                            <span class="float-end text-danger">Absent</span>
                                        @endif
                                        @if ($arrayData->image != NULL)
                                            <!-- <span class="float-end text-success"> <i class="ri-checkbox-circle-line"></i></span> -->
                                            <span class="float-end text-success">Completed</span>
                                        @endif
                                        @if($arrayData->participant_reason != NULL && $arrayData->participant_status === "partially attended")
                                            <span class="float-end text-danger">Partially attended</span>
                                        @endif
                                    </div>
                                @endforeach                                                                                                          
                            </div>                                                                 
                            <button type="submit" class="btn btn-danger">Proceed Now</button>
                        </form>                          
                    </div>
                </div>
            </div>                   
        </div>       
    </div>   
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.participant-checkbox');

            checkboxes.forEach(function(checkbox) {
                const participantId = checkbox.value;
                const statusDiv = document.querySelector('#participant-row-' + participantId + ' .participant-status');

                // Initialize display on page load
                if(checkbox.checked) {
                    statusDiv.style.display = 'inline-block';
                }

                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        statusDiv.style.display = 'inline-block';
                    } else {
                        statusDiv.style.display = 'none';
                    }
                });
            });
        });
    </script>
@if (session('error'))
    <script>
        setTimeout(function () {
            const el = document.getElementById('flash-error');
            if (el) {
                el.style.display = 'none';
            }
        }, 3000);
    </script>
@endif
@endsection