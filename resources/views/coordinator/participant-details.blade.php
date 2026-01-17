@extends('layouts.app')
@section('content')
    <div class="container">
        <style>
            .text-danger {
                color: #e31e24 !important;
            }
            .text-bg-danger{
                background-color: #e31e24 !important;
            } 
            .option-card {
                padding: 5px 8px;
                background-color: #fbfbfb;
                border: 1px solid #e7e5e5;
                height: 100%;
                display: flex;
                align-items: center;
                gap: 10px;
                border-radius:5px;
            }
            .option-card img{width: 100%;}
            .letter-circle {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                border: 2px solid #ccc;
                color: #555;
                background: #fff;
                flex: 0 0 34px;
                font-size: 14px;
            }
            .letter-circle.is-correct {
                border-color: #28a745 !important;
                background-color: #28a745 !important;
                color: #fff !important;
            }
            .letter-circle.is-wrong{
                border-color: #e40c0cff !important;
                background-color: #e40c0cff !important;
                color: #fff !important;
            }
            .scorecard{    background: #ffffff;
                border: 1px dashed #c8c8c8;
                padding: 0px;
                border-radius: 5px;}
            .scorecard h4{padding: 10px;
                margin: 0px;
                background: #ececec;}
            .scorecard p{padding: 10px;
                margin-bottom: 0px;}
            .practical-score{padding: 6px 10px;
                margin-bottom: 0px;
                border-top: 1px dashed #c8c8c8;}
            .scorecard b, .practical-score b{margin-right:5px}
            #detailsTabContent #comment .form-check-input:checked {
                background-color: #17b666;
                border-color: #17b666;
            }
            .feedback-count-emoji{font-weight: 600;
                margin-left: 5px;
                font-size: 15px;}
            #feedback tr td{padding: 5px 15px;height: 44px;}
            .nav-tabs .nav-link.active,.nav-tabs .nav-link{color:#333333}
            .nav-tabs .nav-link.active{background:#f3f3f3}
            .bg-gray-light{background-color:#f5f5f5!important;padding: 10px 15px !important;;}
            .correct-ans {color: #189f5b;font-size: 16px;margin: 10px 0px;display: inline-block;}
            .question-result{font-size:16px;font-weight:500;padding: 5px 0px;}
            #pre .row.mb-2, #post .row.mb-2{border-bottom:1px dashed #dbd7d7}
            .option-text{font-weight:500;}
            /* .content21 { height: auto; }
            .fixme { background: #3d0896; color: white; text-align: center; width: 100%; padding: 10px 0; } */
            /* Sticky header (participant details + tabs) */
            .sticky-header {
                position: sticky;
                top: 0;
                z-index: 1050;
                background: #ffffff;
                border-bottom: 1px solid #ddd;
            }

            /* Fix tabs inside header */
            .sticky-header .nav-tabs {
                background: #f8f9fa;
            }

            /* Scrollable content area */
            .tab-scroll-area {
                height: calc(100vh - 220px); /* adjust if needed */
                overflow-y: auto;
                padding-right: 5px;
            }

            /* Optional: smooth scrolling */
            .tab-scroll-area {
                scroll-behavior: smooth;
                scrollbar-width: thin;
                scrollbar-color: #888 #f1f1f1;
            }
            .tab-pane {
                scroll-margin-top: 160px;
            }
        </style>
        <!-- Participant Details Grid -->
        <div class="row mb-4  align-items-center">
            @if(!empty($userAnswer))
            <div class="row mt-1">
                <div class="col-md-2">
                    <h4 class="mb-2">Participant Details</h4>
                </div>
                <div class="col-md-10 text-end mt-1">
                    <a href="{{ route('participants.show', $userAnswer->event_id) }}" class="btn btn-dark">Back</a>
                </div>
            </div>
            <div class="col-lg-7">   
                <p><strong>Name:</strong> {{ $userAnswer->participant_name ? $userAnswer->participant_name : ''}}</p>
                <p><strong>Module:</strong> {{ $userAnswer->training_module ? $userAnswer->training_module : '' }}</p>
                <p><strong>Language Preference:</strong> {{ $language->name ?? 'N/A' }}</p>
                <p><strong>KOTS ID:</strong> {{ $userAnswer->event_id ? '18' . $userAnswer->event_id : '' }}</p>                 
            </div>
            <div class="col-md-3 scorecard">
                <h4>Score Card</h4>
                <!-- Writen assessment logic (pre) -->
                @php
                    $writen = \App\Models\ParticipantDetail::where('user_participant_id', $p_id)->get();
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
                <p><b>Written Assessment @if($postAssessments->isNotEmpty()) (Pre) @endif :</b> <span class="float-right me-1 badge {{ match($result) { 'Pass' => 'bg-success','Pending' => 'bg-secondary',default => 'bg-danger',} }}">{{$result}}</span> {{ !empty($percentage) ? number_format($percentage) . '%' : '' }}</p>  
                
                <!-- Writen assessment logic (Post) -->
                @if($postAssessments->isNotEmpty())
                    @php
                        $writenPost = \App\Models\PostAssesments::where('user_participant_id', $p_id)->get();
                        $totalQuestionPost = $writenPost->count();  
                        $correctAnswersPost = $writenPost->filter(function ($detail) {
                            return $detail->answer_id == $detail->value;
                        })->count();
                        $percentagePost = $totalQuestionPost > 0 ? ($correctAnswersPost / $totalQuestionPost) * 100 : 0;
                        if($correctAnswers != 0){
                            $resultPost = $percentagePost >= 80 ? 'Pass' : 'Fail';
                        }else{
                            $resultPost = 'Pending';
                        }
                    @endphp
                
                <p><b>Written Assessment(Post):</b> <span class="float-right me-1 badge {{ match($resultPost) { 'Pass' => 'bg-success','Pending' => 'bg-secondary',default => 'bg-danger',} }}">{{$result}}</span> {{ !empty($percentagePost) ? number_format($percentagePost) . '%' : '' }}</p>   
                @endif
                <!-- practical assessment logic -->
                @php

                    $practicalGetData = \App\Models\ParticipantData::where('participant_id', $p_id)->first();
                    if (!$practicalGetData) {
                        // No practical data found → mark as pending
                        $practical_status = 'Pending';
                    }elseif($practicalGetData->participant_status == "partially attended" || $practicalGetData->participant_status == "absent"){
                        $practical_status = ucfirst($practicalGetData->participant_status);
                    }else {
                        $practical = \App\Models\PracticalAssessmentDetail::where('participant_id', $practicalGetData->id)->get();
                        $pendingCountAll = $practical->count();
                        $pendingCount = $practical->where('re_status1', null)->count();
                        $failCount = $practical->where('re_status1', 0)->count();
                        $passCount = $practical->where('re_status1', 1)->count();
                        if ($failCount > 0) {
                            $practical_status = 'Fail';
                        } elseif($pendingCountAll == $passCount && $pendingCountAll != 0) {
                            $practical_status = 'Pass';
                        }
                    }    
                @endphp

                <p class="practical-score"><b>Practical Assessment:</b> <span class="float-right badge {{ match($practical_status) { 'Pass' => 'bg-success','Pending' => 'bg-secondary','Partially attended'=>'bg-warning' ,'Absent'=>'bg-danger' ,default => 'bg-danger', } }}">{{$practical_status}}</span></p>             
            </div>
            <div class="col-lg-2 text-end">
                @if($userAnswer->image)
                    <img src="{{ $userAnswer->image }}" alt="Participant Photo" class="img-thumbnail" style="width:120px; height:120px; object-fit:cover;">
                @endif
            </div>
            @endif
        </div>
        @php
            $role = Auth::user()->getRoleNames()[0] ?? '';
        @endphp
        <!-- Tabs -->
        <div class="sticky-header" >
            <div class="dfdt" >
                <ul class="nav nav-tabs" id="detailsTab" role="tablist">                    
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="health-tab" data-bs-toggle="tab" data-bs-target="#health" type="button">Health Declaration</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="contract-tab" data-bs-toggle="tab" data-bs-target="#contract" type="button">Assessment Contract</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="practical-tab" data-bs-toggle="tab" data-bs-target="#practical" type="button">Practical Assessment</button>
                    </li>
                
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pre-tab" data-bs-toggle="tab" data-bs-target="#pre" type="button">Written Assessment @if($postAssessments->isNotEmpty()) (Pre) @endif</button>
                    </li>
                    @if($postAssessments->isNotEmpty())
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="post-tab" data-bs-toggle="tab" data-bs-target="#post" type="button">Written Assessment (Post)</button>
                    </li>
                    @endif                    
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="feedback-tab" data-bs-toggle="tab" data-bs-target="#feedback" type="button">Feedback</button>
                    </li>
                    <li class="nav-item" role="comment">
                        <button class="nav-link" id="comment-tab" data-bs-toggle="tab" data-bs-target="#comment" type="button">Check List & Comment</button>
                    </li>
                </ul>
            </div>
            <div class="tab-scroll-area">
                <div class="tab-content nav1 mt-0 " id="detailsTabContent">       
                    <!-- Health Declaration Table -->
                    <div class="tab-pane fade show active" id="health" role="tabpanel">
                        @if($healthDeclarations->isEmpty())
                            <p class="text-center">No health declarations found.</p>
                        @else
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Question</th>
                                        <th>Answer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($healthDeclarations as $health)
                                        @php
                                            // Dynamically get all q columns in this row
                                            $columns = collect($health)->except(['id', 'created_at', 'updated_at']); // exclude meta columns
                                        @endphp

                                        @foreach($columns as $key => $question)
                                            @if(str_starts_with($key, 'q') && !empty($question))
                                                @php
                                                // Map q1 -> health_declaration_answer1, q2 -> health_declaration_answer2
                                                    $answerKey = 'health_declaration_answer'.ltrim($key, 'q');
                                                    $answerValue = $userAnswer->$answerKey;
                                                @endphp
                                                <tr>
                                                    <td>{{ $question }}</td>
                                                    <td>
                                                        <span class="{{($answerValue == 1) ? 'badge bg-success' : 'badge bg-danger' }}">{{($answerValue == 1) ? 'Yes' : 'No' }} </span>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                    <!-- Contract / Assessment -->
                    <div class="tab-pane fade" id="contract" role="tabpanel">
                        @if($contracts != null)
                        <span class="p-1 my-1 d-block">{!!$contracts->contract_text!!}</span>                
                        @else
                            <p class="text-center">No assessments contracts found.</p>
                        @endif
                    </div>
                    <!-- Practical Tasks -->
                    <div class="tab-pane fade" id="practical" role="tabpanel">  
                        @if ($activitiesPracticals->isNotEmpty())
                            <table class="table table-bordered">                    
                                <thead class="table-dark">
                                    <tr>
                                        <th>Task & Activity</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activitiesPracticals as $taskName => $activities)
                                        <tr>
                                            <td colspan="2" class="bg-gray-light"><span class="task-name"><b>Task: </b>{{ $taskName }}</span></td>
                                        </tr>
                                        @foreach ($activities as $activityName => $details)
                                            <tr>
                                                <td>{{ $activityName }}</td>                                    
                                                <td> 
                                                    <span class="{{ ($details[0]->re_status1 == 1) ? 'badge bg-success' : 'badge bg-danger' }}"> {{ ($details[0]->re_status1 == 1) ? 'Achieved' : 'NYA' }}</span>     
                                                    @if($details[0]->avidance1 != null || $details[0]->avidance1 != "")
                                                        <a class="" data-bs-toggle="modal" data-bs-target="#view_evidence1" data-participant-id=""><i class="mdi mdi-eye-outline"></i></a>
                                                        <!-- Modal -->
                                                        <div class="modal fade" id="view_evidence1" tabindex="-1" aria-labelledby="view_evidence1" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="view_evidence">Evidence</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">                                                                  
                                                                        <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
                                                                            <div class="carousel-indicators">
                                                                                @if($details[0]->avidance1 != null || $details[0]->avidance1 != "")
                                                                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                                                                @endif
                                                                                @if($details[0]->avidance2 != null || $details[0]->avidance2 != "")
                                                                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                                                                @endif
                                                                                @if($details[0]->avidance3 != null || $details[0]->avidance3 != "")
                                                                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                                                                @endif
                                                                            </div>
                                                                            <div class="carousel-inner">
                                                                                @if($details[0]->avidance1 != null || $details[0]->avidance1 != "")
                                                                                    <div class="carousel-item active" data-bs-interval="10000">
                                                                                        <img src="{{ asset('uploads/' . $details[0]->avidance1) }}" class="d-block w-100" alt="...">      
                                                                                    </div>
                                                                                @endif
                                                                                @if($details[0]->avidance2 != null || $details[0]->avidance2 != "")
                                                                                    <div class="carousel-item" data-bs-interval="2000">
                                                                                        <img src="{{ asset('uploads/' . $details[0]->avidance2) }}" class="d-block w-100" alt="...">     
                                                                                    </div>
                                                                                @endif
                                                                                @if($details[0]->avidance3 != null || $details[0]->avidance3 != "")
                                                                                    <div class="carousel-item">
                                                                                        <img src="{{ asset('uploads/' . $details[0]->avidance3) }}" class="d-block w-100" alt="...">      
                                                                                    </div>
                                                                                @endif
                                                                            </div>

                                                                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                                                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                                <span class="visually-hidden">Previous</span>
                                                                            </button>
                                                                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                                                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                                                <span class="visually-hidden">Next</span>
                                                                            </button>
                                                                        </div>

                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif                                    
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>           
                        @else
                            <div class="text-center">No Data</div>
                        @endif
                    </div>    
                    <!-- pre-assessment Tab -->
                    <div class="tab-pane fade" id="pre" role="tabpanel">
                        @if(isset($preAssessments))
                            @if(!empty($preAssessments) && count($preAssessments) > 0)
                                @foreach($preAssessments as $preAssessment)
                                    <div class="row mb-1">
                                        <div class="col-md-8">
                                            <div class="question-result">Q{{$loop->iteration}}.  {{$preAssessment->questionset->question_text}}</div>
                                            @if($preAssessment->questionset->question_image != null || $preAssessment->questionset->question_image != "")
                                                <img src="{{ asset('questionImage/' . $preAssessment->questionset->question_image) }}" class="img-fluid mb-3 ms-3" style="max-height: 150px;">
                                            @endif
                                        </div>                        
                                    </div>
                                    <div class="row mb-2">
                                        @for ($i = 1; $i <= 4; $i++)
                                            @php
                                                $optionLabel = chr(64 + $i);
                                                $optionText  = data_get($preAssessment->questionset, "option{$i}_text");
                                                $optionImage = data_get($preAssessment->questionset, "option{$i}_image");
                                                $selectedClass = ($preAssessment->answer_id == $optionLabel) ? (($preAssessment->value == $optionLabel) ? 'is-correct' : 'is-wrong'): '';
                                            @endphp

                                            <div class="col-sm-3 {{ $i <= 2 ? '' : '' }}">
                                                <div class="option-card">
                                                    <div class="letter-circle {{ $selectedClass }}">{{ $optionLabel }}</div>
                                                    <div class="option-text">
                                                        @if($optionText) 
                                                            {{ $optionText }} 
                                                        @endif

                                                        @if($optionImage)
                                                            <div>
                                                                <img src="{{ asset('optionImage/' . $optionImage) }}" alt="Option {{ $optionLabel }}">
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endfor
                                        <div><b class="correct-ans">Correct Answer :</b> {{$preAssessment->value ? $preAssessment->value : ''}}</div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center text-muted">No Data</div>
                            @endif
                        @else
                            <div class="text-center">No Data</div>
                        @endif
                    </div>        
                    <!-- Post-assessment Tab -->
                    @if($postAssessments->isNotEmpty())
                        <div class="tab-pane fade" id="post" role="tabpanel">
                            @if(isset($postAssessments))
                                @foreach($postAssessments as $postAssessment)
                                    <div class="row mb-1">
                                        <div class="col-md-8">
                                            <div class="question-result">Q{{$loop->iteration}}.  {{$postAssessment->questionset->question_text}}</div>
                                            @if($postAssessment->questionset->question_image != null || $postAssessment->questionset->question_image != "")
                                                <img src="{{ asset('questionImage/' . $postAssessment->questionset->question_image) }}" class="img-fluid mb-3 ms-3" style="max-height: 150px;">
                                            @endif
                                        </div>                        
                                    </div>
                                    <div class="row mb-2">
                                        @for ($i = 1; $i <= 4; $i++)
                                            @php 
                                                $optionText  = $postAssessment->questionset->{'option'.$i.'_text'} ?? null;
                                                $optionImage = $postAssessment->questionset->{'option'.$i.'_image'} ?? null;                                
                                                $optionLabel = chr(64 + $i); // A, B, C, D

                                                $selectedClass = '';
                                                if ($postAssessment->answer_id == $optionLabel) {
                                                    $selectedClass = ($postAssessment->value == $optionLabel) ? 'is-correct' : 'is-wrong';
                                                }
                                                $columnClass = ($i <= 2) ? '' : '';
                                            @endphp
                                            <div class="col-sm-3 {{ $columnClass }}">
                                                <div class="option-card">
                                                    <div class="letter-circle {{ $selectedClass }}">
                                                        {{ $optionLabel }}
                                                    </div>
                                                    <div class="option-text">
                                                        @if($optionText)
                                                            {{ $optionText }} 
                                                        @endif

                                                        @if($optionImage)
                                                            <div>
                                                                <img src="{{ asset('optionImage/' . $optionImage) }}" alt="Option {{ $optionLabel }}">
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endfor
                                        <div><b class="correct-ans">Correct Answer :</b> {{$postAssessment->value ? $postAssessment->value : ''}}</div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center">No Data</div>
                            @endif
                        </div>
                    @endif
                    <!-- Feedback Tab -->
                    <div class="tab-pane fade" id="feedback" role="tabpanel">
                        @if(isset($feedback))
                            @php
                                /* Rating labels based on language */
                                $ratingLabels = [
                                    'english' => [
                                        1 => 'Poor',
                                        2 => 'Average',
                                        3 => 'Good',
                                        4 => 'Very Good',
                                        5 => 'Excellent',
                                    ],
                                    'hindi' => [
                                        1 => 'खराब',
                                        2 => 'सामान्य',
                                        3 => 'अच्छा',
                                        4 => 'उत्तम',
                                        5 => 'अति उत्तम',
                                    ],
                                ];

                                /* Badge color by rating */
                                $ratingColors = [
                                    1 => 'danger',
                                    2 => 'warning',
                                    3 => 'info',
                                    4 => 'primary',
                                    5 => 'success',
                                ];
                                $lang = $feedback->language;
                            @endphp
                            <div class="mb-2 text-start">
                                <b>Language Preference:</b> {{ ucfirst($lang) }}
                            </div>
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Feedback Question</th>
                                        <th>Rating</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Training Content -->
                                    <tr>
                                        <td>
                                            {{ $lang === 'english'
                                                ? 'The training content & material was adequate & relevant'
                                                : 'प्रशिक्षण सामग्री और विषयवस्तु पर्याप्त और प्रासंगिक थी।' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $ratingColors[$feedback->training_content] }}">
                                                {{ $ratingLabels[$lang][$feedback->training_content] }}
                                            </span>
                                            ({{ $feedback->training_content }}/5)
                                        </td>
                                    </tr>
                                    <!-- Content Organized -->
                                    <tr>
                                        <td>
                                            {{ $lang === 'english'
                                                ? 'The content was organized and easy to follow'
                                                : 'विषयवस्तु व्यवस्थित और समझने में सरल थी।' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $ratingColors[$feedback->content_was_organized] }}">
                                                {{ $ratingLabels[$lang][$feedback->content_was_organized] }}
                                            </span>
                                            ({{ $feedback->content_was_organized }}/5)
                                        </td>
                                    </tr>
                                    <!-- Duration -->
                                    <tr>
                                        <td>
                                            {{ $lang === 'english'
                                                ? 'Duration of the training was appropriate'
                                                : 'प्रशिक्षण की अवधि उपयुक्त थी।' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $ratingColors[$feedback->duration] }}">
                                                {{ $ratingLabels[$lang][$feedback->duration] }}
                                            </span>
                                            ({{ $feedback->duration }}/5)
                                        </td>
                                    </tr>                                    
                                    <!-- Knowledge -->
                                    <tr>
                                        <td>
                                            {{ $lang === 'english'
                                                ? 'The trainer had knowledge of the subject'
                                                : 'प्रशिक्षक के पास विषय का ज्ञान था।' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $ratingColors[$feedback->knowledge] }}">
                                                {{ $ratingLabels[$lang][$feedback->knowledge] }}
                                            </span>
                                            ({{ $feedback->knowledge }}/5)
                                        </td>
                                    </tr>
                                    <!-- Concepts -->
                                    <tr>
                                        <td>
                                            {{ $lang === 'english'
                                                ? 'Concepts were clearly explained'
                                                : 'अवधारणाओं को स्पष्ट रूप से समझाया गया।' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $ratingColors[$feedback->concepts] }}">
                                                {{ $ratingLabels[$lang][$feedback->concepts] }}
                                            </span>
                                            ({{ $feedback->concepts }}/5)
                                        </td>
                                    </tr>
                                    <!-- Satisfaction -->
                                    <tr>
                                        <td>
                                            {{ $lang === 'english'
                                                ? 'My questions were answered to my satisfaction'
                                                : 'मेरे प्रश्नों का संतोषजनक उत्तर दिया गया।' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $ratingColors[$feedback->satisfaction] }}">
                                                {{ $ratingLabels[$lang][$feedback->satisfaction] }}
                                            </span>
                                            ({{ $feedback->satisfaction }}/5)
                                        </td>
                                    </tr>
                                    <!-- Safety -->
                                    <tr>
                                        <td>
                                            {{ $lang === 'english'
                                                ? 'Trainer ensured safety of all participants'
                                                : 'प्रशिक्षक ने सभी प्रतिभागियों की सुरक्षा सुनिश्चित की।' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $ratingColors[$feedback->participants] }}">
                                                {{ $ratingLabels[$lang][$feedback->participants] }}
                                            </span>
                                            ({{ $feedback->participants }}/5)
                                        </td>
                                    </tr>
                                    <!-- ================= TEXT FEEDBACK ================= -->
                                    <tr>
                                        <td colspan="2" class="bg-light fw-bold">
                                            {{ $lang === 'english'
                                                ? 'Did this training meet your expectations?'
                                                : 'क्या यह प्रशिक्षण आपकी अपेक्षाओं पर खरा उतरा?' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">{{ $feedback->training_meet_your_expectations }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="bg-light fw-bold">
                                            {{ $lang === 'english'
                                                ? 'How confident do you feel to perform your duties with greater safety after attending this course?'
                                                : 'इस कोर्स में भाग लेने के बाद, क्या आप अपने कर्तव्यों को अधिक सुरक्षा के साथ निभाने में कितना आत्मविश्वास महसूस करते हैं?' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">{{ $feedback->perform_your_duties }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="bg-light fw-bold">
                                            {{ $lang === 'english'
                                                ? 'Suggestions for Improvement'
                                                : 'सुधार के सुझाव' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">{{ $feedback->suggestion }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        @else
                            <div class="text-center">No Data</div>
                        @endif
                    </div>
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
                                            <td><label for="moderatior_omment">Moderator Comment</label></td>
                                            <td colspan="2">                 
                                                @if(!empty($moderationReport))                       
                                                    <span class="text-success">{!! ($moderationReport->moderatior_omment != null) ? $moderationReport->moderatior_omment : '' !!}</span>                                        
                                                @else                                      
                                                    @if($eventDetail->assign_moderator === Auth::user()->email)                                       
                                                        <div id="snow_editor_moderation" style="height: 150px;"></div>
                                                        <input type="hidden" id="quill_html_moderatior_omment" name="moderatior_omment"></input>                                        
                                                    @endif

                                                @endif
                                            </td>   
                                        </tr>                       
                                        @if(!empty($moderationReport) && ($moderationReport->moderatior_omment != null || $moderationReport->moderatior_omment != "") ) 
                                            <tr>
                                                <td><label for="assessor_omment">Assessor Comment</label></td>                                
                                                <td colspan="2">                                     
                                                    @if($moderationReport->assessor_omment == null && $eventDetail->trainer_id === Auth::user()->id)
                                                        <div id="snow_editor_assessor" style="height: 150px;"></div>
                                                        <input type="hidden" id="quill_html_assessor_comment" name="assessor_omment"></input>   
                                                    @else
                                                        <span class="text-danger">{!! ($moderationReport->assessor_omment != null) ? $moderationReport->assessor_omment : '' !!}</span>                                      
                                                    @endif
                                                </td>  
                                            </tr>
                                        @endif          
                                        
                                        @if(empty($moderationReport) || $moderationReport->moderatior_omment != null)  
                                            @if($eventDetail->assign_moderator === Auth::user()->email || ($eventDetail->trainer_id === Auth::user()->id && (!empty($moderationReport)) ))
                                                <tr>
                                                    <td colspan="3">
                                                        @if(!empty($moderationReport) && $moderationReport->assessor_omment != null)
                                                            <button class="btn btn-danger" disabled>Submit</button>
                                                        @else
                                                            <button type="submit" class="btn btn-danger">Submit</button>
                                                        @endif
                                                    </td>   
                                                </tr>
                                            @endif      
                                        @endif   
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
@if(empty($moderationReport))
    <script>
        var quill = new Quill("#snow_editor_moderation", {
            theme: "snow",
            modules: {
                toolbar: [
                    [{
                        font: []
                    }, {
                        size: []
                    }],
                    ["bold", "italic", "underline", "strike"],
                    [{
                        color: []
                    }, {
                        background: []
                    }],
                    [{
                        header: [!1, 1, 2, 3, 4, 5, 6]
                    }, "blockquote"],
                    [{
                        list: "ordered"
                    }, {
                        list: "bullet"
                    }]
                ]
            }
        }); 
        
        quill.on('text-change', function(delta, oldDelta, source) {
            document.getElementById("quill_html_moderatior_omment").value = quill.root.innerHTML;
        });  
    </script>
@endif

@if(!empty($moderationReport) && $moderationReport->assessor_omment == null)
    <script>
        var quill_assessor = new Quill("#snow_editor_assessor", {
            theme: "snow",
            modules: {
                toolbar: [
                    [{
                        font: []
                    }, {
                        size: []
                    }],
                    ["bold", "italic", "underline", "strike"],
                    [{
                        color: []
                    }, {
                        background: []
                    }],
                    [{
                        header: [!1, 1, 2, 3, 4, 5, 6]
                    }, "blockquote"],
                    [{
                        list: "ordered"
                    }, {
                        list: "bullet"
                    }]
                ]
            }
        });  
        quill_assessor.on('text-change', function(delta, oldDelta, source) {
            document.getElementById("quill_html_assessor_comment").value = quill_assessor.root.innerHTML;
        });
    </script>
@endif
@endsection

