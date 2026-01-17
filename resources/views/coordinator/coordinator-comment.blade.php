@extends('layouts.app')
@section('content')
    <div class="container">
        <!-- Tabs -->
        <div class="sticky-header" >
            <div class="tab-scroll-area">
                <div class="tab-content nav1 mt-0 " id="detailsTabContent">       
                    <!-- Comment Tab -->
                    <div class="tab-pane fade" id="comment" role="tabpanel">         
                        
                        <!-- modration -->
                        @if ((Auth::user()->getRoleNames()[0] === 'Training Coordiantor' && !empty($moderationReport)) || (Auth::user()->getRoleNames()[0] !== 'Training Coordiantor' && !empty($practicals) && !empty($preAssessments)))
                            <table class="table table-bordered align-middle"> 
                                <thead class="table-dark">
                                    <th colspan="2">Moderation Report</th>
                                    <th>Checklist</th>
                                </thead>   
                                <tbody>    
                                    @if(empty($moderationReport) || $moderationReport->moderatior_omment != null)  
                    
                                    <form action="{{ ($eventDetail->assign_moderator === Auth::user()->email || $eventDetail->trainer_id === Auth::user()->id) ? route('participant.moderationReport', ['event_id' => $userAnswer->event_id, 'participant_id' => $p_id]) : '' }}"  method="POST">
                                        @csrf   
                                    @endif
                                        @if($moderationReport && $moderationReport->created_at)
                                            <tr >                                                                                     
                                                <td colspan="2"><label>Moderation Date</label></td>
                                                <td><b>
                                                    {{ $moderationReport && $moderationReport->created_at 
                                                        ? $moderationReport->created_at->format('d-m-Y') 
                                                        : '' }}
                                                    </b>
                                                </td>   
                                            </tr>
                                        @endif
                                        <tr>                                                                                     
                                            <td colspan="2"><label for="">Learner ID No. (Completely Filled)</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">                                    
                                                    <input type="radio" id="learner_id_number_1" name="learner_id_number" value="1" class="form-check-input" {{ old('learner_id_number', $moderationReport->learner_id_number ?? '') == 1 ? 'checked' : '' }} {{ !empty($moderationReport) && $moderationReport->learner_id_number == 1 ?'checked':'' }} {{(!empty($moderationReport) && $moderationReport->learner_id_number == 0)  ? 'disabled': '' }} >

                                                    <label for="learner_id_number_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="learner_id_number_0" name="learner_id_number" value="0" class="form-check-input" {{ old('learner_id_number', $moderationReport->learner_id_number ?? '') == 0 ? 'checked' : '' }} {{ !empty($moderationReport) && $moderationReport->learner_id_number == 0 ? 'checked' : '' }} {{!empty($moderationReport) && $moderationReport->learner_id_number == 1 ? 'disabled': '' }} >
                                                    <label for="learner_id_number_0" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('learner_id_number')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr >                                                                                     
                                            <td colspan="2"><label for="">Declaration of Authenticity</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="declaration_authenticity_1" name="declaration_authenticity" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->declaration_authenticity == 1 ? 'checked' : '' }} {{ old('declaration_authenticity', $moderationReport->declaration_authenticity ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->declaration_authenticity == 0)  ? 'disabled': '' }}>
                                                    <label for="declaration_authenticity_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="declaration_authenticity_0" name="declaration_authenticity" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->declaration_authenticity === 0 ? 'checked' : '' }} {{ old('declaration_authenticity', $moderationReport->declaration_authenticity ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->declaration_authenticity == 1)  ? 'disabled': '' }}>
                                                    <label for="declaration_authenticity_0" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('declaration_authenticity')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr >                                                                                     
                                            <td colspan="2"><label for="">Medical Self Declaration</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="medical_self_declaration_1" name="medical_self_declaration" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->medical_self_declaration === 1 ? 'checked' : '' }} {{ old('medical_self_declaration', $moderationReport->medical_self_declaration ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->medical_self_declaration == 0)  ? 'disabled': '' }}>
                                                    <label for="medical_self_declaration_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="medical_self_declaration_0" name="medical_self_declaration" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->medical_self_declaration === 0 ? 'checked' : '' }} {{ old('medical_self_declaration', $moderationReport->medical_self_declaration ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->medical_self_declaration == 1)  ? 'disabled': '' }}>
                                                    <label for="medical_self_declaration_0" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('medical_self_declaration')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr>                                                                                     
                                            <td colspan="2"><label for="">Assessment Contract</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="assessment_contract_1" name="assessment_contract" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->assessment_contract === 1 ? 'checked' : '' }} {{ old('assessment_contract', $moderationReport->assessment_contract ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->assessment_contract == 0)  ? 'disabled': '' }}>
                                                    <label for="assessment_contract_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="assessment_contract_0" name="assessment_contract" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->assessment_contract === 0 ? 'checked' : '' }} {{ old('assessment_contract', $moderationReport->assessment_contract ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->assessment_contract == 1)  ? 'disabled': '' }}>
                                                    <label for="assessment_contract_0" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('assessment_contract')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr>   
                                            <td rowspan="2"><b>Theoretical Assessment</b></td>                                                                                  
                                            <td><label for="">Theoretical Assessment (test has been marked correctly)</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="test_marked_correctly_1" name="test_marked_correctly" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->test_marked_correctly === 1 ? 'checked' : '' }} {{ old('test_marked_correctly', $moderationReport->test_marked_correctly ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->test_marked_correctly == 0)  ? 'disabled': '' }}>
                                                    <label for="test_marked_correctly_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="test_marked_correctly_0" name="test_marked_correctly" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->test_marked_correctly === 0 ? 'checked' : '' }} {{ old('test_marked_correctly', $moderationReport->test_marked_correctly ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->test_marked_correctly == 1)  ? 'disabled': '' }}>
                                                    <label for="test_marked_correctly_1" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('test_marked_correctly')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr>                                                                                    
                                            <td><label for="">Theoretical Assessment (Total marks have been counted correctly)</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="total_marks_counted_correctly_1" name="total_marks_counted_correctly" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->total_marks_counted_correctly === 1 ? 'checked' : '' }} {{ old('total_marks_counted_correctly', $moderationReport->total_marks_counted_correctly ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->total_marks_counted_correctly == 0)  ? 'disabled': '' }}>
                                                    <label for="total_marks_counted_correctly_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="total_marks_counted_correctly_0" name="total_marks_counted_correctly" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->total_marks_counted_correctly === 0 ? 'checked' : '' }} {{ old('total_marks_counted_correctly', $moderationReport->total_marks_counted_correctly ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->total_marks_counted_correctly == 1)  ? 'disabled': '' }}>
                                                    <label for="total_marks_counted_correctly_0" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('total_marks_counted_correctly')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr>                                                                                     
                                            <td colspan="2"><label for="">Practical Assessment (Test has been marked correctly)</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="practical_assessment_test_marked_correctly_1" name="practical_assessment_test_marked_correctly" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->practical_assessment_test_marked_correctly === 1 ? 'checked' : '' }} {{ old('practical_assessment_test_marked_correctly', $moderationReport->practical_assessment_test_marked_correctly ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->practical_assessment_test_marked_correctly == 0)  ? 'disabled': '' }}>
                                                    <label for="practical_assessment_test_marked_correctly_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="practical_assessment_test_marked_correctly_0" name="practical_assessment_test_marked_correctly" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->practical_assessment_test_marked_correctly === 0 ? 'checked' : '' }} {{ old('practical_assessment_test_marked_correctly', $moderationReport->practical_assessment_test_marked_correctly ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->practical_assessment_test_marked_correctly == 1)  ? 'disabled': '' }}>
                                                    <label for="practical_assessment_test_marked_correctly_0" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('practical_assessment_test_marked_correctly')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr >                                                                                      
                                            <td colspan="2"><label for="">Feedback of Assessment (Completed by Learner)</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="feedback_assessment_completed_by_learner_1" name="feedback_assessment_completed_by_learner" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->feedback_assessment_completed_by_learner === 1 ? 'checked' : '' }} {{ old('feedback_assessment_completed_by_learner', $moderationReport->feedback_assessment_completed_by_learner ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->feedback_assessment_completed_by_learner == 0)  ? 'disabled': '' }}>
                                                    <label for="feedback_assessment_completed_by_learner_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="feedback_assessment_completed_by_learner_0" name="feedback_assessment_completed_by_learner" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->feedback_assessment_completed_by_learner === 0 ? 'checked' : '' }} {{ old('feedback_assessment_completed_by_learner', $moderationReport->feedback_assessment_completed_by_learner ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->feedback_assessment_completed_by_learner == 1)  ? 'disabled': '' }}>
                                                    <label for="feedback_assessment_completed_by_learner_0" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('feedback_assessment_completed_by_learner')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr >                                                                                     
                                            <td colspan="2"><label for="">Learner & Assessor have signed whereever required</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="learner_assessor_signed_1" name="learner_assessor_signed" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->learner_assessor_signed === 1 ? 'checked' : '' }} {{ old('learner_assessor_signed', $moderationReport->learner_assessor_signed ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->learner_assessor_signed == 0)  ? 'disabled': '' }}>
                                                    <label for="learner_assessor_signed_1" class="radio-inline form-radio-danger">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="learner_assessor_signed_0" name="learner_assessor_signed" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->learner_assessor_signed === 0 ? 'checked' : '' }} {{ old('learner_assessor_signed', $moderationReport->learner_assessor_signed ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->learner_assessor_signed == 1)  ? 'disabled': '' }}>
                                                    <label for="learner_assessor_signed_0" class="radio-inline form-radio-danger">No</label>
                                                </div>
                                                @error('learner_assessor_signed')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr>                                                                                     
                                            <td rowspan="2"><label for="">Pass / Fail Status of Learner</label></td>
                                            <td><label for="">(Before)</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="pass_fail_status_of_learner_before_1" name="pass_fail_status_of_learner_before" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->pass_fail_status_of_learner_before === 1 ? 'checked' : '' }} {{ old('pass_fail_status_of_learner_before', $moderationReport->pass_fail_status_of_learner_before ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->pass_fail_status_of_learner_before == 0)  ? 'disabled': '' }}>
                                                    <label for="pass_fail_status_of_learner_before_1" class="radio-inline form-radio-danger">Pass</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" yes="pass_fail_status_of_learner_before_0" name="pass_fail_status_of_learner_before" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->pass_fail_status_of_learner_before === 0 ? 'checked' : '' }} {{ old('pass_fail_status_of_learner_before', $moderationReport->pass_fail_status_of_learner_before ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->pass_fail_status_of_learner_before == 1)  ? 'disabled': '' }}>
                                                    <label for="pass_fail_status_of_learner_before_0" class="radio-inline form-radio-danger">Fail</label>
                                                </div>
                                                @error('pass_fail_status_of_learner_before')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr>
                                            <td><label for="">(After)</label></td>
                                            <td>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="pass_fail_status_of_learner_after_1" name="pass_fail_status_of_learner_after" class="form-check-input" value="1" required {{ !empty($moderationReport) && $moderationReport->pass_fail_status_of_learner_after === 1 ? 'checked' : '' }} {{ old('pass_fail_status_of_learner_after', $moderationReport->pass_fail_status_of_learner_after ?? '') == 1 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->pass_fail_status_of_learner_after == 0)  ? 'disabled': '' }}>
                                                    <label for="pass_fail_status_of_learner_after_1" class="radio-inline form-radio-danger">Pass</label>
                                                </div>
                                                <div class="form-check form-check-inline form-radio-danger">
                                                    <input type="radio" id="pass_fail_status_of_learner_after_0" name="pass_fail_status_of_learner_after" value="0" class="form-check-input" required {{ !empty($moderationReport) && $moderationReport->pass_fail_status_of_learner_after === 0 ? 'checked' : '' }} {{ old('pass_fail_status_of_learner_after', $moderationReport->pass_fail_status_of_learner_after ?? '') == 0 ? 'checked' : '' }} {{(!empty($moderationReport) && $moderationReport->pass_fail_status_of_learner_after == 1)  ? 'disabled': '' }}>
                                                    <label for="pass_fail_status_of_learner_after_0" class="radio-inline form-radio-danger">Fail</label>
                                                </div>
                                                @error('pass_fail_status_of_learner_after')
                                                    <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </td>   
                                        </tr>
                                        <tr>
                                            <td><b>Training Coordinator Comment</b></td>
                                            <td colspan="2">

                                                {{-- SHOW COMMENT --}}
                                                @if(!empty($moderationReport->training_coordinator_comment))
                                                    <div class="text-primary">
                                                        {!! $moderationReport->training_coordinator_comment !!}
                                                    </div>

                                                {{-- EDITOR --}}
                                                @elseif(Auth::user()->hasRole('Training Coordiantor'))
                                                    <form method="POST"
                                                        action="{{ route('coordinator.comment', ['event_id' => $userAnswer->event_id]) }}">
                                                        @csrf

                                                        <div id="coordinator_editor" style="height:150px;"></div>

                                                        <input type="hidden"
                                                            name="training_coordinator_comment"
                                                            id="coordinator_comment">

                                                        <button type="submit" class="btn btn-danger mt-2">
                                                            Submit
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">Pending</span>
                                                @endif

                                            </td>
                                        </tr>

                                        <tr>
                                            <td><b>Records Comment</b></td>
                                            <td colspan="2">

                                                {{-- SHOW COMMENT --}}
                                                @if(!empty($moderationReport->record_comment))
                                                    <div class="text-success">
                                                        {!! $moderationReport->record_comment !!}
                                                    </div>

                                                {{-- EDITOR --}}
                                                @elseif(
                                                    Auth::user()->hasRole('Records') &&
                                                    !empty($moderationReport->training_coordinator_comment)
                                                )
                                                    <form method="POST"
                                                        action="{{ route('coordinator.comment', ['event_id' => $userAnswer->event_id]) }}">
                                                        @csrf

                                                        <div id="record_editor" style="height:150px;"></div>

                                                        <input type="hidden"
                                                            name="record_comment"
                                                            id="record_comment">

                                                        <button type="submit" class="btn btn-danger mt-2">
                                                            Submit
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">Pending</span>
                                                @endif

                                            </td>
                                        </tr>


                                    @if($eventDetail->assign_moderator === Auth::user()->email || $eventDetail->trainer_id === Auth::user()->id)
                                    </form>
                                    @endif
                                </tbody>
                            </table>
                        @else
                            <div class="text-center">No Data</div>
                        @endif
                    </div>                              
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@if(Auth::user()->hasRole('Training Coordiantor') && empty($moderationReport->training_coordinator_comment))
<script>
    const qc = new Quill('#coordinator_editor', { theme: 'snow' });
    qc.on('text-change', () => {
        document.getElementById('coordinator_comment').value = qc.root.innerHTML;
    });
</script>
@endif

@if(Auth::user()->hasRole('Records') && empty($moderationReport->record_comment) && $moderationReport->training_coordinator_comment)
<script>
    const qr = new Quill('#record_editor', { theme: 'snow' });
    qr.on('text-change', () => {
        document.getElementById('record_comment').value = qr.root.innerHTML;
    });
</script>
@endif

@endsection

