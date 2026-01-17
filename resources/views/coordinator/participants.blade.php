@extends('layouts.app')
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <div class="row mb-3 mt-2">
                            <div class="col-lg-6">
                                <h4 class="mb-3 mt-1">Participants List for KOTS ID: {{ $kots_id ? '18' . $kots_id: '' }}</h4>
                            </div>
                            <div class="text-xxl-end col-lg-6">
                                <a href="{{route('coordinator.index')}}" class="float-sm-right"><button  class="btn btn-dark">Back</button></a>
                            </div>  
                        </div>  
                        <table id="responsive-datatable" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Participant ID</th>
                                    <th>Participant Name</th>
                                    <th>Trainer Name</th>
                                    <th>Health Declaration</th>
                                    <th>Practical Assessment</th>                                    
                                    <th>Written Assessment</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($participants as $participant)
                                    <tr>
                                        <td>{{ $participant->participant_id + 49500 }}</td>
                                        <td>{{ $participant->participant_name }}</td>   
                                        <td>{{$participant->trainer_name}}</td>  
                                        <td>
                                            @php
                                                [$healthStatus, $badgeClass, $iconClass, $textClass] = match ($participant->health_flag) {
                                                    1 => ['Yes', 'bg-danger', '', 'text-danger'],   
                                                    0 => ['No', 'bg-success', '', 'text-success'], 
                                                    default => ['Pending', 'bg-secondary', '', 'text-secondary'],
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">
                                                <i class="{{ $iconClass }}"></i>
                                                {{ $healthStatus }}
                                            </span>
                                        </td>                               
                                        <td> 
                                            <!-- Practical assessment logic -->
                                            @php                                                  
                                                $practicalGetData = \App\Models\ParticipantData::where('participant_id', $participant->participant_id)->first();
                                                $practical_status = 'Pending';
                                                if ($participant->participant_status === 'partially attended' || $participant->participant_status === 'absent') {
                                                    $practical_status = ucfirst($participant->participant_status);
                                                } else {
                                                    $practicalGetData = \App\Models\ParticipantData::where('participant_id',$participant->participant_id)->first();

                                                    if (!$practicalGetData) {
                                                        $practical_status = 'Pending';
                                                    } else {
                                                        $practical = \App\Models\PracticalAssessmentDetail::where('participant_id',$practicalGetData->id)->get();
                                                        $pendingCountAll = $practical->count();
                                                        $pendingCount    = $practical->where('re_status1', null)->count();
                                                        $failCount       = $practical->where('re_status1', 0)->count();
                                                        $passCount       = $practical->where('re_status1', 1)->count();

                                                        if ($pendingCountAll == $pendingCount) {
                                                            $practical_status = 'Pending';
                                                        } elseif ($failCount > 0) {
                                                            $practical_status = 'Fail';
                                                        } elseif ($pendingCountAll == $passCount && $pendingCountAll != 0) {
                                                            $practical_status = 'Pass';
                                                        }
                                                    }
                                                }                                                                                        
                                            @endphp   
                                            <span class="badge {{ match($practical_status) {'Pass' => 'bg-success', 'Pending' => 'bg-secondary', 'Partially attended' => 'bg-warning','Absent' => 'bg-danger', default => 'bg-danger',} }}">
                                                {{ $practical_status }}
                                            </span>

                                        </td>                                        
                                        <td>    
                                            <!-- Writen assessment logic -->
                                            @php
                                                $writen = \App\Models\ParticipantDetail::where('user_participant_id', $participant->participant_id)->get();
                                                $totalQuestion = $writen->count();   
                                                $correctAnswers = $writen->filter(function ($detail) {
                                                    return $detail->answer_id == $detail->value;
                                                })->count();
                                                $percentage = $totalQuestion > 0 ? ($correctAnswers / $totalQuestion) * 100 : 0;
                                                if($correctAnswers != 0){
                                                    $result = $percentage >= 80 ? 'Pass' : 'Fail';
                                                }else{
                                                    $result = 'Pending';
                                                }
                                            @endphp
                                            <span class="badge {{ match($result) { 'Pass' => 'bg-success','Pending' => 'bg-secondary',default => 'bg-danger',} }}">
                                                {{$result}}   
                                            </span>                         
                                            {{(number_format($percentage) != 0) ? number_format($percentage): ''}}{{(number_format($percentage) != 0) ?'%' : ''}}                                                
                                        </td>
                                        <td>
                                            @if($result != 'Pending' || $practical_status != 'Pending')
                                                <a href="{{ route('participant.details', $participant->participant_id) }}"><i class="fas fa-eye" aria-hidden="true"></i></a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">No participants found for this KOTS ID.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
